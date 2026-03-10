<?php

namespace App\Http\Controllers\Painel;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pagamento;
use App\Services\MercadoPagoService;

class FaturaController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $pagamentos = Pagamento::where('user_id', $user->id)->orderBy('created_at','desc')->paginate(10);
        return view('painel.faturas.index', compact('pagamentos'));
    }

    public function show($id)
    {
        $pag = Pagamento::where('id', $id)->where('user_id', auth()->id())->firstOrFail();
        return view('painel.faturas.show', compact('pag'));
    }

    public function refresh($id)
    {
        $pag = Pagamento::where('id', $id)->where('user_id', auth()->id())->firstOrFail();
        if (!$pag->payment_id) return back()->with('error','Pagamento sem payment_id');

        $mp = new MercadoPagoService();
        $res = $mp->getPayment($pag->payment_id);
        if (isset($res['error'])) return back()->with('error','Erro ao consultar MercadoPago');

        $pag->external_response = json_encode($res);
        // update stored qr values if available
        $pag->qr_code = data_get($res, 'point_of_interaction.transaction_data.qr_code') ?? data_get($res, 'qr_code');
        $pag->qr_code_base64 = data_get($res, 'point_of_interaction.transaction_data.qr_code_base64') ?? data_get($res, 'qr_code_base64');
        $pag->status = data_get($res,'status',$pag->status);
        if ($pag->status === 'approved' || $pag->status === 'paid') {
            $pag->data_pagamento = data_get($res,'date_approved', now());
        }
        $pag->save();

        return back()->with('success','Pagamento atualizado');
    }
}
