<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        $googleUser = Socialite::driver('google')->user();
        $user = User::where('email', $googleUser->email)->first();

        if ($user) {
            Auth::login($user);
            return redirect()->route('dashboard');
        }

        session([
            'google_user' => [
                'name' => $googleUser->name,
                'email' => $googleUser->email,
                'google_id' => $googleUser->id,
            ]
        ]);

        return redirect()->route('register.google.password');
    }

    public function showPasswordForm()
    {
        if (!session()->has('google_user')) {
            return redirect()->route('login');
        }
        return view('auth.google-password');
    }

    public function completeRegistration(Request $request)
    {
        $request->validate([
            'password' => 'required|string|min:8|confirmed',
        ]);

        $googleData = session('google_user');

        $user = User::create([
            'name' => $googleData['name'],
            'email' => $googleData['email'],
            'password' => Hash::make($request->password),
        ]);

        session()->forget('google_user');
        Auth::login($user);

        return redirect()->route('dashboard');
    }
}