<?php

namespace App\Http\Controllers\Painel;

use App\Http\Controllers\Controller;
use App\Models\Form;
use App\Models\Plan;
use App\Models\UserPlan;
use Illuminate\Http\Request;

class FormBuilderController extends Controller
{
    public function store(Request $request)
    {
        $userPlan = UserPlan::where('user_id', auth()->id())->where('status', 'active')->first();
        $plan = Plan::find($userPlan->plan_id ?? 1);
        $count = Form::where('user_id', auth()->id())->count();

        if ($count >= $plan->limit_forms) {
            return back()->withErrors(['msg' => 'Você atingiu o limite de formulários do seu plano.']);
        }

        $form = Form::create([
            'user_id' => auth()->id(),
            'title' => 'Novo Formulário ' . now()->format('d/m/Y H:i'),
            'description' => 'Descrição do meu formulário',
            'status' => 'pendente',
            'questions' => [],
            'notify_email' => true,
            'whatsapp_enabled' => false,
            'whatsapp_number' => null,
        ]);

        return redirect()->route('forms.edit', $form->id);
    }

    public function edit($id)
    {
        $form = Form::where('user_id', auth()->id())->findOrFail($id);

        $userPlan = UserPlan::where('user_id', auth()->id())
            ->where('status', 'active')
            ->with('plan')
            ->first();

        $canUseWhatsapp = false;
        $canUseLogo = false;
        $canUseTabela = false;

        if ($userPlan && $userPlan->plan) {
            $features = $userPlan->plan->features ?? [];
            $features = array_change_key_case($features, CASE_LOWER);

            $canUseWhatsapp = !empty($features['receber_respostas_no_whatsapp']);
            $canUseLogo = !empty($features['adicionar_logo_no_formulario']);
            $canUseTabela = !empty($features['adicionar_tabelas_no_formulario']);
        }

        return view('painel.forms.edit', compact(
            'form',
            'canUseWhatsapp',
            'canUseLogo',
            'canUseTabela'
        ));
    }

    public function update(Request $request, $id)
    {
        $form = Form::where('user_id', auth()->id())->findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'questions' => 'nullable|array',
            'settings' => 'nullable|array',
            'notify_email' => 'boolean',
            'notify_each_response' => 'boolean',
            'notify_daily' => 'boolean',
            'notify_weekly' => 'boolean',
            'max_responses' => 'nullable|integer',
            'end_date' => 'nullable|date',
            'closed_message' => 'nullable|string',
            'whatsapp_number' => 'nullable|string|max:20',
            'whatsapp_enabled' => 'boolean',
        ]);

        $form->fill($validated);

        if (array_key_exists('questions', $validated)) $form->questions = $validated['questions'];
        if (array_key_exists('settings', $validated)) $form->settings = $validated['settings'];

        if (!array_key_exists('whatsapp_enabled', $validated)) {
            $form->whatsapp_enabled = false;
        }

        if (!$form->whatsapp_enabled) {
            $form->whatsapp_number = null;
        }

        $form->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Formulário salvo com sucesso!',
            'updated_at' => $form->updated_at->format('H:i:s')
        ]);
    }

    public function updateStatus(Request $request, $id)
    {
        $form = Form::where('user_id', auth()->id())->findOrFail($id);
        $request->validate(['status' => 'required|in:pendente,publicado,cancelado']);

        if ($request->status === 'publicado' && $form->status !== 'publicado') {
            $userPlan = UserPlan::where('user_id', auth()->id())->where('status', 'active')->first();
            $plan = Plan::find($userPlan->plan_id ?? 1);
            $countPublished = Form::where('user_id', auth()->id())->where('status', 'publicado')->count();

            if ($countPublished >= $plan->limit_forms) {
                return response()->json([
                    'success' => false,
                    'message' => 'Limite de formulários publicados atingido para seu plano.'
                ], 403);
            }
        }

        $form->update(['status' => $request->status]);

        return response()->json(['success' => true]);
    }

    public function destroy($id)
    {
        $form = Form::where('user_id', auth()->id())->findOrFail($id);
        $form->delete();
        return back();
    }
}
