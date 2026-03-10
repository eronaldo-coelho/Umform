<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Umform - Coleta de dados simples</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body { font-family: 'Inter', sans-serif; scroll-behavior: smooth; }
        .glass-nav { background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(10px); }
        [x-cloak] { display: none !important; }
    </style>
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="{{ config('theme.primary_color') }}">
    <link rel="apple-touch-icon" href="/icon-192.png">
</head>
<body class="bg-[#fcfcfd] text-gray-900" x-data="{ mobileMenuOpen: false }">

<div id="ios-install" class="fixed bottom-6 left-6 right-6 md:left-auto md:right-6 md:w-[360px] bg-white rounded-2xl shadow-2xl border border-gray-100 p-5 flex items-start gap-4 z-[9999]" style="display:none;">
    <div class="flex-shrink-0 w-10 h-10 rounded-full flex items-center justify-center" style="background-color: {{ config('theme.primary_color') }}20; color: {{ config('theme.primary_color') }}">
        📲
    </div>
    <div class="flex-1 text-sm text-gray-700">
        <div class="font-bold text-gray-900 mb-1">Instalar o Umform no iPhone</div>
        Toque em <strong>Compartilhar</strong> e depois em <strong>Adicionar à Tela de Início</strong> para usar como app.
    </div>
    <button onclick="this.parentElement.remove()" class="text-gray-400 hover:text-gray-600 text-xl leading-none">&times;</button>
</div>

<nav class="glass-nav border-b border-gray-100 sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20 items-center">
            <div class="flex-shrink-0 flex items-center">
                <a href="/" class="text-2xl font-extrabold tracking-tighter text-slate-900">
                    Umform
                </a>
            </div>

            <div class="hidden md:flex space-x-8 items-center">
                <a href="{{ url('/#funcionalidades') }}" class="text-sm font-semibold text-gray-600 hover:brightness-110 transition" style="--tw-text-opacity:1;color: {{ config('theme.primary_color') }}">Funcionalidades</a>
                <a href="{{ url('/#precos') }}" class="text-sm font-semibold text-gray-600 hover:brightness-110 transition" style="--tw-text-opacity:1;color: {{ config('theme.primary_color') }}">Preços</a>
                
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="text-white px-6 py-2.5 rounded-full font-bold transition shadow-lg" style="background-color: {{ config('theme.primary_color') }}">Meu Painel</a>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-semibold text-gray-600 hover:brightness-110 transition" style="--tw-text-opacity:1;color: {{ config('theme.primary_color') }}">Entrar</a>
                        <a href="{{ route('register') }}" class="bg-slate-900 text-white px-6 py-2.5 rounded-full font-bold hover:bg-slate-800 transition shadow-lg shadow-gray-200">Começar Agora</a>
                    @endauth
                @endif
            </div>

            <div class="md:hidden flex items-center">
                <button @click="mobileMenuOpen = true" type="button" class="text-gray-500 p-2">
                    <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
                    </svg>
                </button>
            </div>
        </div>
    </div>
</nav>

<div x-show="mobileMenuOpen" class="fixed inset-0 z-[100] md:hidden" style="display: none;" x-cloak>
    <div x-show="mobileMenuOpen" @click="mobileMenuOpen = false" class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm"></div>
    
    <div x-show="mobileMenuOpen" class="absolute right-0 top-0 h-full w-[280px] bg-white shadow-2xl p-8 flex flex-col">
        <div class="flex justify-between items-center mb-10">
            <span class="text-2xl font-extrabold tracking-tighter text-slate-900">Umform</span>
            <button @click="mobileMenuOpen = false" class="p-2 text-gray-400">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <nav class="flex flex-col space-y-6 flex-1">
            <a href="{{ url('/#funcionalidades') }}" @click="mobileMenuOpen = false" class="text-lg font-semibold" style="color: {{ config('theme.primary_color') }}">Funcionalidades</a>
            <a href="{{ url('/#precos') }}" @click="mobileMenuOpen = false" class="text-lg font-semibold" style="color: {{ config('theme.primary_color') }}">Preços</a>
            <hr class="border-gray-100">
            @auth
                <a href="{{ url('/dashboard') }}" class="text-lg font-semibold" style="color: {{ config('theme.primary_color') }}">Meu Painel</a>
            @else
                <a href="{{ route('login') }}" @click="mobileMenuOpen = false" class="text-lg font-semibold" style="color: {{ config('theme.primary_color') }}">Entrar</a>
            @endauth
        </nav>

        <div class="mt-auto">
            @guest
                <a href="{{ route('register') }}" class="block w-full text-white text-center py-4 rounded-2xl font-bold shadow-lg" style="background-color: {{ config('theme.primary_color') }}">Criar Conta Grátis</a>
            @endguest
        </div>
    </div>
</div>

<main>
    @yield('content')
</main>

<footer class="bg-white border-t border-gray-100 py-16">
    <div class="max-w-7xl mx-auto px-4 text-center">
        <div class="text-xl font-extrabold tracking-tighter text-slate-900 mb-4">Umform</div>
        <p class="text-gray-500 text-sm">
            &copy; {{ date('Y') }} Umform. Todos os direitos reservados.
        </p>
    </div>
</footer>

<script>
if ('serviceWorker' in navigator) {
    navigator.serviceWorker.register('/serviceworker.js');
}

(function() {
    const isIOS = /iphone|ipad|ipod/i.test(navigator.userAgent);
    const isInStandalone = window.navigator.standalone === true;

    if (isIOS && !isInStandalone) {
        setTimeout(() => {
            const el = document.getElementById('ios-install');
            if (el) el.style.display = 'flex';
        }, 2000);
    }
})();
</script>

</body>
</html>
