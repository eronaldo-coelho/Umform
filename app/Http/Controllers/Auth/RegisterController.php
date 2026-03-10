<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class RegisterController extends Controller
{
    public function show() {
        return view('auth.register');
    }

    public function store(Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        Auth::login($user);

        // Enviar email para o dono
        $this->enviarEmailParaDono($user);

        return redirect()->route('dashboard');
    }

    private function enviarEmailParaDono(User $user) {
        $emailDono = env('EMAIL_DONO');

        $body = "
            Novo usuário registrado no sistema:
            Nome: {$user->name}
            Email: {$user->email}
        ";

        $mj = new \Mailjet\Client(
            env('MAILJET_API_KEY'),
            env('MAILJET_SECRET_KEY'),
            true,
            ['version' => 'v3.1']
        );

        $bodyMailjet = [
            'Messages' => [
                [
                    'From' => [
                        'Email' => env('MAILJET_EMAIL'),
                        'Name' => "Sistema Umform"
                    ],
                    'To' => [
                        [
                            'Email' => $emailDono,
                            'Name' => "Uilton Silva Santos"
                        ]
                    ],
                    'Subject' => "Novo usuário registrado",
                    'TextPart' => $body,
                    'HTMLPart' => "<h3>Novo usuário registrado no sistema:</h3>
                                   <p><strong>Nome:</strong> {$user->name}</p>
                                   <p><strong>Email:</strong> {$user->email}</p>"
                ]
            ]
        ];

        $mj->post(\Mailjet\Resources::$Email, ['body' => $bodyMailjet]);
    }
}
