<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Services\MercadoPagoService;
use App\Models\Pagamento;

class CheckSubscription
{
    public function handle(Request $request, Closure $next)
    {
        $routeName = optional($request->route())->getName();

        $excluded = [
            'faturas.*', 'pagamentos.*', 'plans.*', 'logout', 'webhook.*'
        ];

        foreach ($excluded as $ex) {
            if ($routeName && Str::is($ex, $routeName)) {
                return $next($request);
            }
        }

        $user = $request->user();
        if (!$user) return $next($request);

        // fetch the latest user_plan regardless of status
        $up = \App\Models\UserPlan::where('user_id', $user->id)->with('plan')->orderBy('expires_at','desc')->first();
        if (!$up || !$up->plan) return $next($request);

        $plan = $up->plan;
        if ((float)$plan->price <= 0) return $next($request);

        $now = Carbon::now();
        $expires = $up->expires_at ? Carbon::parse($up->expires_at)->startOfDay() : null;

        // if already expired or expires today
        if (!$expires || $expires->lte($now->startOfDay())) {
            if ($up->status !== 'expired') {
                $up->status = 'expired';
                $up->save();
            }

            // find pending pagamento
            $pag = Pagamento::where('user_plan_id', $up->id)
                ->whereIn('status', ['pending','in_process'])
                ->orderBy('created_at','desc')
                ->first();

            if (!$pag) {
                $mp = new MercadoPagoService();
                $description = "Cobrança plano {$plan->name} (user_plan {$up->id})";
                $res = $mp->createPixPayment((float)$plan->price, $description, $user->email, 'user_plan_'.$up->id, $user->name ?? null);

                $pagData = [
                    'user_id' => $user->id,
                    'user_plan_id' => $up->id,
                    'amount' => $plan->price,
                    'currency' => 'BRL',
                    'status' => is_array($res) && isset($res['status']) ? $res['status'] : 'pending',
                    'data_gerado' => now(),
                    'due_date' => now()->addDays(29),
                    'external_response' => is_array($res) ? json_encode($res) : null,
                ];
                if (is_array($res) && isset($res['id'])) $pagData['payment_id'] = $res['id'];
                // extract PIX payloads when available
                $qr = is_array($res) ? data_get($res, 'point_of_interaction.transaction_data.qr_code') ?? data_get($res, 'qr_code') : null;
                $qr_base64 = is_array($res) ? data_get($res, 'point_of_interaction.transaction_data.qr_code_base64') ?? data_get($res, 'qr_code_base64') : null;
                if ($qr) $pagData['qr_code'] = $qr;
                if ($qr_base64) $pagData['qr_code_base64'] = $qr_base64;

                $pag = Pagamento::create($pagData);
            }

            return redirect()->route('faturas.show', $pag->id);
        }

        return $next($request);
    }
}
