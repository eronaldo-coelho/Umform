<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel - {{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        [x-cloak] { display: none !important; }
        body { font-family: 'Inter', sans-serif; }
        .content-transition { transition: margin-left 0.3s ease-in-out; }
    </style>
</head>

<body class="bg-gray-50 text-gray-900"
    x-data="{ sidebarOpen: false }"
    x-init="@if(isset($sidebarClosed) && $sidebarClosed) sidebarOpen = false; @else sidebarOpen = window.innerWidth > 768; @endif"
    @toggle-sidebar.window="sidebarOpen = !sidebarOpen">

    @include('painel.layouts.menu-lateral')

    <div class="flex flex-col min-h-screen content-transition"
         :class="sidebarOpen ? 'md:ml-64' : 'ml-0'">
        
        @if(!isset($hideDefaultHeader))
        <header class="bg-white border-b border-gray-200 sticky top-0 z-30 py-4 px-4 md:px-8 flex justify-between items-center">
            <div class="flex items-center gap-4">
                <button @click="sidebarOpen = !sidebarOpen" class="p-2 rounded-lg text-gray-600 hover:bg-gray-100">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
                    </svg>
                </button>
                <h2 class="text-lg font-semibold text-gray-800">@yield('header_title')</h2>
            </div>

            <div class="flex items-center gap-3">
                <div class="text-right hidden sm:block">
                    <p class="text-sm font-bold text-gray-900 leading-none">{{ auth()->user()->name }}</p>
                    <p class="text-[10px] text-gray-500">{{ auth()->user()->email }}</p>
                </div>
                <div class="w-9 h-9 rounded-full flex items-center justify-center text-white font-bold text-sm"
                     style="background-color: {{ config('theme.primary_color') }}">
                    {{ substr(auth()->user()->name, 0, 1) }}
                </div>
            </div>
        </header>
        @endif

        <main class="{{ isset($fullWidth) && $fullWidth ? 'p-0' : 'p-4 md:p-8' }}">
            @yield('content')
        </main>
    </div>

    <div x-show="sidebarOpen" 
         @click="sidebarOpen = false" 
         class="fixed inset-0 z-40 bg-black/50 md:hidden" 
         x-transition:enter="transition opacity-0"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition opacity-100"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         x-cloak></div>

</body>
</html>
