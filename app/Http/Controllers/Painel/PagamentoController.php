<?php

namespace App\Http\Controllers\Painel;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pagamento;
use App\Services\MercadoPagoService;
use Carbon\Carbon;

class PagamentoController extends Controller
{
    public function checkStatus($id)
    {
        $pag = Pagamento::with('userPlan')->findOrFail($id);

        if (!$pag->payment_id) {
            return response()->json([
                'status' => $pag->status,
                'status_label' => $pag->status_label
            ]);
        }

        if (in_array($pag->status, ['approved','paid'])) {
            return response()->json([
                'status' => $pag->status,
                'status_label' => $pag->status_label
            ]);
        }

        $mp = new MercadoPagoService();
        $res = $mp->getPayment($pag->payment_id);

        if (is_array($res) && isset($res['status'])) {
            $pag->status = $res['status'];
            $pag->external_response = json_encode($res);
            $pag->save();

            if ($res['status'] === 'approved' && $pag->userPlan) {
                $up = $pag->userPlan;
                $up->status = 'active';
                $up->expires_at = Carbon::now()->addDays(30);
                $up->save();
            }
        }

        return response()->json([
            'status' => $pag->status,
            'status_label' => $pag->status_label
        ]);
    }

    public function index(Request $request)
    {
        $query = Pagamento::with('user','userPlan')->latest();
        $pagamentos = $query->paginate(20);
        return view('painel.pagamentos.index', compact('pagamentos'));
    }

    public function show($id)
    {
        $pag = Pagamento::with('user','userPlan')->findOrFail($id);
        return view('painel.pagamentos.show', compact('pag'));
    }
}
