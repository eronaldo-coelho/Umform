<?php

namespace App\Http\Controllers\Webhook;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\MercadoPagoService;
use App\Models\Pagamento;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class MercadoPagoController extends Controller
{
    public function handle(Request $request)
    {
        // MercadoPago sends data: { type, data: { id } } or may send id at root
        $id = data_get($request->input('data'), 'id') ?: $request->input('id') ?: $request->input('data.id');
        if (!$id) {
            Log::warning('MercadoPago webhook received without id', $request->all());
            return response('OK', 200);
        }

        $mp = new MercadoPagoService();
        $res = $mp->getPayment($id);
        if (isset($res['error'])) {
            Log::error('MercadoPago getPayment failed', ['id' => $id, 'res' => $res]);
            return response('OK', 200);
        }

        // Try to find pagamento by payment_id
        $pag = Pagamento::where('payment_id', $id)->first();
        if (!$pag) {
            // fallback: search external_response JSON containing id
            $pag = Pagamento::where('external_response', 'like', '%"id":'.(int)$id.'%')->first();
        }

        $status = data_get($res, 'status');
        $datePaid = data_get($res, 'date_approved') ?: data_get($res, 'date_created');

        if ($pag) {
            $pag->external_response = json_encode($res);
            $pag->status = $status ?: $pag->status;
            if ($datePaid) $pag->data_pagamento = Carbon::parse($datePaid);
            $pag->save();

            if (strtolower($status) === 'approved' || strtolower($status) === 'paid') {
                // update user_plan
                if ($pag->userPlan) {
                    $up = $pag->userPlan;
                    if ($up->expires_at && Carbon::parse($up->expires_at)->isFuture()) {
                        $up->expires_at = Carbon::parse($up->expires_at)->addDays(30);
                    } else {
                        $up->expires_at = Carbon::now()->addDays(30);
                    }
                    $up->status = 'active';
                    $up->save();
                }
            }
        } else {
            Log::info('Pagamento não encontrado para webhook MercadoPago', ['id' => $id, 'res' => $res]);
        }

        return response('OK', 200);
    }
}
