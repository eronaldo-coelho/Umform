<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\UserPlan;
use App\Models\Pagamento;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class GenerateMonthlyPayments extends Command
{
    protected $signature = 'payments:generate {--days=7}';
    protected $description = 'Gera pagamentos mensais (PIX) para assinaturas que expiram em breve ou hoje.';

    public function handle()
    {
        $now = Carbon::now();
        $today = $now->copy()->startOfDay();
        $tomorrow = $now->copy()->addDay()->startOfDay();

        $userPlans = UserPlan::whereIn('status', ['active','trial'])
            ->whereNotNull('expires_at')
            ->where('expires_at', '>=', $today)
            ->where('expires_at', '<', $tomorrow)
            ->get();

        foreach ($userPlans as $up) {
            DB::transaction(function () use ($up) {
                $plan = $up->plan;
                if (!$plan) return;
                if ((float)$plan->price <= 0) return;

                $exists = Pagamento::where('user_plan_id', $up->id)
                    ->whereIn('status', ['pending','approved'])
                    ->lockForUpdate()
                    ->exists();

                if ($exists) return;

                $mp = new \App\Services\MercadoPagoService();
                $description = "Cobrança plano {$plan->name} (user_plan {$up->id})";
                $res = $mp->createPixPayment(
                    (float)$plan->price,
                    $description,
                    optional($up->user)->email,
                    'user_plan_'.$up->id,
                    optional($up->user)->name
                );

                $pagamentoData = [
                    'user_id' => $up->user_id,
                    'user_plan_id' => $up->id,
                    'amount' => $plan->price,
                    'currency' => 'BRL',
                    'status' => 'pending',
                    'data_gerado' => now(),
                    'due_date' => now()->addDays(29),
                    'external_response' => is_array($res) ? json_encode($res) : null,
                ];

                if (is_array($res) && isset($res['id'])) {
                    $pagamentoData['payment_id'] = $res['id'];
                    if (isset($res['status'])) $pagamentoData['status'] = $res['status'];
                }

                $qr = is_array($res) ? data_get($res, 'point_of_interaction.transaction_data.qr_code') ?? data_get($res, 'qr_code') : null;
                $qr_base64 = is_array($res) ? data_get($res, 'point_of_interaction.transaction_data.qr_code_base64') ?? data_get($res, 'qr_code_base64') : null;

                if ($qr) $pagamentoData['qr_code'] = $qr;
                if ($qr_base64) $pagamentoData['qr_code_base64'] = $qr_base64;

                Pagamento::create($pagamentoData);
            });
        }

        return 0;
    }
}
