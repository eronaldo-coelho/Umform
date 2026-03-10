<?php

namespace App\Http\Controllers;

use App\Models\Form;
use App\Models\FormResponse;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PublicFormController extends Controller
{
    /**
     * Verifica se o formulário ainda aceita respostas
     */
    private function isFormClosed($form)
    {
        $now = Carbon::now('America/Sao_Paulo');

        // Verifica expiração por data
        if ($form->end_date && $now->greaterThan($form->end_date)) {
            return true;
        }

        // Verifica limite de respostas
        if ($form->max_responses > 0) {
            $count = $form->responses()->count();
            if ($count >= $form->max_responses) {
                return true;
            }
        }

        return false;
    }

    public function show($token)
    {
        $form = Form::where('share_token', $token)->where('status', 'publicado')->firstOrFail();

        // Se o formulário estiver fechado, abre a view de erro/fechado
        if ($this->isFormClosed($form)) {
            return view('form_closed', compact('form'));
        }

        return view('public_form', compact('form'));
    }

    public function submit(Request $request, $token)
    {
        $form = Form::where('share_token', $token)->where('status', 'publicado')->firstOrFail();

        // Validação extra no submit para evitar envios de quem já estava com a página aberta
        if ($this->isFormClosed($form)) {
            return view('form_closed', compact('form'));
        }

        $answers = $request->except(['_token', 'g-recaptcha-response']);
        
        // --- VALIDAÇÃO ---
        foreach ($form->questions as $q) {
            $id = $q['id'];
            $req = isset($q['obrigatorio']) && $q['obrigatorio'] == 1;
            if (!$req) continue;
            $type = $q['type'] ?? '';
            if (in_array($type, ['header_title', 'header_desc', 'captcha'])) continue;
            $val = $answers[$id] ?? null;

            if (in_array($type, ['texto_curto','texto_longo','paragrafo','email','telefone','cpf','url','dropdown','radio','checkbox','avaliacao','assinatura','upload','data','horario','data_hora','periodo', 'escala', 'escala_opiniao'])) {
                if (empty($val)) return back()->withErrors(['msg' => "O campo {$q['label']} é obrigatório."]);
            } elseif ($type === 'matriz') {
                $rows = $q['rows'] ?? [];
                if (!is_array($val)) return back()->withErrors(['msg' => "O campo {$q['label']} é obrigatório."]);
                foreach ($rows as $rIdx => $r) {
                    if (empty($val[$rIdx])) return back()->withErrors(['msg' => "O campo {$q['label']} (linha {$r}) é obrigatório."]);
                }
            } elseif ($type === 'tabela') {
                $cols = $q['columns'] ?? [];
                $rowsInput = $request->input("{$id}.rows");
                if ($rowsInput === null) {
                    if (!is_array($val)) return back()->withErrors(['msg' => "O campo {$q['label']} é obrigatório."]);
                    foreach ($cols as $col) {
                        if (empty($val[$col])) return back()->withErrors(['msg' => "O campo {$q['label']} (coluna {$col}) é obrigatório."]);
                    }
                } else {
                    if (!is_array($rowsInput) || count($rowsInput) === 0) return back()->withErrors(['msg' => "O campo {$q['label']} é obrigatório."]);
                    foreach ($rowsInput as $rIdx => $row) {
                        foreach ($cols as $col) {
                            if (empty($row[$col])) return back()->withErrors(['msg' => "O campo {$q['label']} (linha ".($rIdx+1)." - coluna {$col}) é obrigatório."]);
                        }
                    }
                }
            } elseif ($type === 'ranking') {
                $ranks = $val['ranks'] ?? null;
                if (!is_array($ranks) || count(array_filter($ranks)) === 0) return back()->withErrors(['msg' => "O campo {$q['label']} é obrigatório."]);
            } elseif ($type === 'endereco') {
                if (!is_array($val)) {
                    $street = $request->input("{$id}.street");
                    $number = $request->input("{$id}.number");
                    $city = $request->input("{$id}.city");
                    if (empty($street) || empty($number) || empty($city)) return back()->withErrors(['msg' => "O campo {$q['label']} é obrigatório."]);
                } else {
                    if (empty($val['street']) || empty($val['number']) || empty($val['city'])) return back()->withErrors(['msg' => "O campo {$q['label']} é obrigatório."]);
                }
            }
        }

        date_default_timezone_set('America/Sao_Paulo');

        // --- TRATAMENTO DE UPLOADS E NORMALIZAÇÃO ---
        foreach ($form->questions as $q) {
            $id = $q['id'];
            if (isset($q['type']) && $q['type'] === 'upload') {
                if ($request->hasFile($id)) {
                    $file = $request->file($id);
                    try {
                        $contents = file_get_contents($file->getRealPath());
                        $answers[$id] = 'data:'.$file->getMimeType().';base64,'.base64_encode($contents);
                    } catch (\Throwable $e) {}
                }
            }
            $type = $q['type'] ?? '';
            if ($type === 'matriz' && (!isset($answers[$id]) || !is_array($answers[$id]))) {
                $arr = []; foreach (($q['rows'] ?? []) as $rIdx => $row) { $arr[$rIdx] = $request->input("{$id}.{$rIdx}"); }
                $answers[$id] = $arr;
            }
            if ($type === 'tabela') {
                $rowsI = $request->input("{$id}.rows");
                if (is_array($rowsI)) { $answers[$id] = array_values($rowsI); }
            }
            if ($type === 'ranking') {
                $ranks = $request->input("{$id}.ranks", []);
                if (!empty($ranks)) $answers[$id] = ['ranks' => $ranks];
            }
            if ($type === 'endereco' && (!isset($answers[$id]) || !is_array($answers[$id]))) {
                $answers[$id] = [
                    'street' => $request->input("{$id}.street"), 'number' => $request->input("{$id}.number"),
                    'neighborhood' => $request->input("{$id}.neighborhood"), 'city' => $request->input("{$id}.city"),
                    'state' => $request->input("{$id}.state"), 'zip' => $request->input("{$id}.zip"),
                    'country' => $request->input("{$id}.country"),
                ];
            }
        }

        // 1. SALVAR A RESPOSTA
        FormResponse::create([
            'form_id' => $form->id,
            'answers' => $answers,
            'ip_address' => $request->ip(),
        ]);

        // 2. NOTIFICAÇÃO
        if ($form->notify_each_response) {
            $this->sendNotificationEmail($form);
        }

        if ($form->whatsapp_enabled && $form->whatsapp_number) {

            $message = $this->buildWhatsappMessage($form, $answers);
            $encoded = urlencode($message);
            $phone = preg_replace('/\D+/', '', $form->whatsapp_number);

            return redirect()->away("https://wa.me/{$phone}?text={$encoded}");
        }

        return view('form_success', compact('form'));

    }

    private function sendNotificationEmail($form)
    {
        $owner = User::find($form->user_id);
        if (!$owner) return;

        $apiKey = env('MAILJET_API_KEY');
        $secretKey = env('MAILJET_SECRET_KEY');
        $senderEmail = env('MAILJET_EMAIL');
        $logPath = storage_path('logs/mailjet_debug.log');

        $htmlContent = "
        <div style='font-family:sans-serif; background:#f4f7fa; padding:40px;'>
            <div style='max-width:600px; margin:0 auto; background:#fff; border-radius:12px; border:1px solid #e2e8f0; overflow:hidden;'>
                <div style='background:#4f46e5; padding:30px; text-align:center;'>
                    <h1 style='color:#fff; margin:0; font-size:20px;'>Nova Resposta Recebida!</h1>
                </div>
                <div style='padding:40px; color:#334155; line-height:1.6;'>
                    <p>Olá <strong>{$owner->name}</strong>,</p>
                    <p>O seu formulário <strong>{$form->title}</strong> recebeu uma nova submissão.</p>
                </div>
            </div>
        </div>";

        try {
            $response = Http::withBasicAuth($apiKey, $secretKey)
                ->post('https://api.mailjet.com/v3.1/send', [
                    "Messages" => [[
                        "From" => ["Email" => $senderEmail, "Name" => "Linguai"],
                        "To" => [["Email" => $owner->email, "Name" => $owner->name]],
                        "Subject" => "Nova resposta: " . $form->title,
                        "HTMLPart" => $htmlContent
                    ]]
                ]);
            $logMessage = "[" . date('Y-m-d H:i:s') . "] STATUS: {$response->status()} | EMAIL: {$owner->email}" . PHP_EOL;
            file_put_contents($logPath, $logMessage, FILE_APPEND);
        } catch (\Exception $e) {
            file_put_contents($logPath, "[" . date('Y-m-d H:i:s') . "] EXCEPTION: " . $e->getMessage() . PHP_EOL, FILE_APPEND);
        }
    }

private function buildWhatsappMessage(Form $form, array $answers)
{
    $lines = [];
    $lines[] = "Nova resposta recebida:";
    $lines[] = "Formulário: {$form->title}";
    $lines[] = "Data: " . now('America/Sao_Paulo')->format('d/m/Y H:i');
    $lines[] = "";

    foreach ($form->questions as $q) {
        $id = $q['id'];
        $label = $q['label'] ?? $id;
        if (!isset($answers[$id])) continue;

        $val = $answers[$id];

        if (is_array($val)) {
            $val = json_encode($val, JSON_UNESCAPED_UNICODE);
        }

        $lines[] = "{$label}: {$val}";
    }

    return implode("\n", $lines);
}

}