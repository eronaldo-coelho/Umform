<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\User; // Importando o Model User

class MailjetController extends Controller
{
    public function sendEmail(Request $request)
    {
        // 1. Validação
        $request->validate([
            'email' => 'required|email',
            'message' => 'required|string',
            'subject' => 'nullable|string'
        ]);

        // 2. Busca o nome do destinatário no banco de dados pelo e-mail
        $user = User::where('email', $request->email)->first();
        
        // Se encontrar o usuário, usa o nome dele. 
        // Se não encontrar, pega a parte do e-mail antes do @ como nome.
        $recipientName = $user ? $user->name : explode('@', $request->email)[0];

        // 3. Dados do .env e Request
        $apiKey = env('MAILJET_API_KEY');
        $secretKey = env('MAILJET_SECRET_KEY');
        $senderEmail = env('MAILJET_EMAIL');
        $subject = $request->subject ?? "Notificação Importante";
        $userMessage = $request->message;

        // 4. Layout HTML Profissional
        $htmlContent = "
        <!DOCTYPE html>
        <html lang='pt-br'>
        <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <style>
                body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f8fafc; margin: 0; padding: 0; }
                .container { width: 100%; max-width: 600px; margin: 40px auto; background-color: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1); border: 1px solid #e2e8f0; }
                .header { background: linear-gradient(135deg, #4f46e5 0%, #3b82f6 100%); padding: 40px 20px; text-align: center; }
                .header h1 { color: #ffffff; margin: 0; font-size: 22px; font-weight: 800; letter-spacing: -0.025em; text-transform: uppercase; }
                .body { padding: 40px; color: #334155; line-height: 1.8; }
                .body p { margin-bottom: 20px; font-size: 16px; }
                .message-content { background-color: #f1f5f9; padding: 25px; border-radius: 8px; border-left: 4px solid #4f46e5; font-style: italic; color: #1e293b; white-space: pre-wrap; }
                .footer { background-color: #f8fafc; padding: 20px; text-align: center; color: #94a3b8; font-size: 12px; border-top: 1px solid #e2e8f0; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>" . e($subject) . "</h1>
                </div>
                <div class='body'>
                    <p>Olá, <strong>" . e($recipientName) . "</strong>,</p>
                    <div class='message-content'>" . nl2br(e($userMessage)) . "</div>
                </div>
                <div class='footer'>
                    <p>&copy; " . date('Y') . " Linguai Umform. Enviado de forma automática.</p>
                </div>
            </div>
        </body>
        </html>";

        // 5. Envio via API Mailjet v3.1
        $payload = [
            "Messages" => [
                [
                    "From" => [
                        "Email" => $senderEmail,
                        "Name" => "Linguai"
                    ],
                    "To" => [
                        [
                            "Email" => $request->email,
                            "Name" => $recipientName
                        ]
                    ],
                    "Subject" => $subject,
                    "TextPart" => $userMessage,
                    "HTMLPart" => $htmlContent
                ]
            ]
        ];

        try {
            $response = Http::withBasicAuth($apiKey, $secretKey)
                ->post('https://api.mailjet.com/v3.1/send', $payload);

            if ($response->successful()) {
                return response()->json([
                    'success' => true, 
                    'message' => 'E-mail enviado com sucesso para ' . $recipientName
                ], 200);
            }

            return response()->json([
                'success' => false, 
                'error' => $response->json()
            ], $response->status());

        } catch (\Exception $e) {
            Log::error("Erro Mailjet: " . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Erro interno.'], 500);
        }
    }
}