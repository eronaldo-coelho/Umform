@extends('layouts.app')

@section('content')
<div class="min-h-[80vh] flex flex-col justify-center py-12 px-6 lg:px-8">
    <div class="sm:mx-auto sm:w-full sm:max-w-md text-center">
        <h2 class="text-3xl font-extrabold text-gray-900">Acessar painel</h2>
        <p class="mt-2 text-gray-600">Bem-vindo de volta ao {{ config('app.name') }}</p>
    </div>

    <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
        <div class="bg-white py-8 px-6 shadow-xl border border-gray-100 rounded-2xl">
            <a href="{{ route('login.google') }}" class="w-full flex items-center justify-center gap-3 py-3 px-4 border border-gray-300 rounded-xl shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition mb-6">
                <img src="https://www.svgrepo.com/show/475656/google-color.svg" class="h-5 w-5" alt="Google">
                Entrar com Google
            </a>

            <div class="relative mb-6">
                <div class="absolute inset-0 flex items-center"><div class="w-full border-t border-gray-200"></div></div>
                <div class="relative flex justify-center text-sm"><span class="px-2 bg-white text-gray-500">Ou use seu e-mail</span></div>
            </div>

            <form action="{{ route('login') }}" method="POST" class="space-y-6">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700">Seu e-mail</label>
                    <input type="email" name="email" value="{{ old('email') }}" required class="mt-1 block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    @error('email') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Sua senha</label>
                    <input type="password" name="password" required class="mt-1 block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </div>

                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <input type="checkbox" name="remember" class="h-4 w-4 text-blue-600 border-gray-300 rounded">
                        <label class="ml-2 block text-sm text-gray-900">Lembrar de mim</label>
                    </div>
                </div>

                <button type="submit"
                    class="w-full flex justify-center py-3 px-4 border border-transparent rounded-xl shadow-sm text-lg font-semibold text-white transition"
                    style="background-color: {{ config('theme.primary_color') }};"
                    onmouseover="this.style.filter='brightness(0.9)'"
                    onmouseout="this.style.filter='brightness(1)'">
                    Entrar no sistema
                </button>

            </form>

            <p class="mt-6 text-center text-sm text-gray-500">
                Ainda não tem conta? <a href="{{ route('register') }}" class="font-medium text-blue-600 hover:text-blue-500">Cadastre-se grátis</a>
            </p>
        </div>
    </div>
</div>
@endsection