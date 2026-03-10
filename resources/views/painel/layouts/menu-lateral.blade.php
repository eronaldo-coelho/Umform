<aside 
    class="fixed inset-y-0 left-0 z-50 w-64 bg-white border-r border-gray-200 transform transition-transform duration-300 ease-in-out"
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
    x-cloak
>
    <div class="flex flex-col h-full">
        <div class="p-6 flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold tracking-tight" style="color: {{ config('theme.primary_color') }}">
                    {{ config('app.name') }}
                </h1>
                <p class="text-[10px] text-gray-400 uppercase tracking-widest mt-1 italic">Coleta de dados simples</p>
            </div>
            <button @click="sidebarOpen = false" class="md:hidden p-2 text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <nav class="flex-1 px-4 space-y-2">
            <form action="{{ route('forms.store') }}" method="POST" class="w-full">
                @csrf
                <button type="submit"
                    class="w-full flex items-center gap-3 px-4 py-3 text-white rounded-xl font-medium shadow-lg transition group"
                    style="background-color: {{ config('theme.primary_color') }}; box-shadow: 0 10px 20px -5px {{ config('theme.primary_color') }}33;">
                    <svg class="w-5 h-5 group-hover:text-white transition" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" style="color: #d1fae5;">
                        <path d="M12 4v16m8-8H4"/>
                    </svg>
                    Criar Formulário
                </button>
            </form>

            <div class="pt-6 pb-2 text-[10px] font-bold text-gray-400 uppercase px-4 tracking-widest">
                Menu Principal
            </div>

            <a href="{{ route('dashboard') }}" 
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition {{ request()->routeIs('dashboard') ? 'font-semibold' : 'text-gray-600 hover:bg-gray-50' }}"
               style="{{ request()->routeIs('dashboard') ? 'color: '.config('theme.primary_color').'; background-color: '.config('theme.primary_color').'1a;' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path d="M4 6h16M4 12h16M4 18h7"/>
                </svg>
                Meus Formulários
            </a>

            <a href="{{ route('plans.index') }}" 
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition {{ request()->routeIs('plans.index') ? 'font-semibold' : 'text-gray-600 hover:bg-gray-50' }}"
               style="{{ request()->routeIs('plans.index') ? 'color: '.config('theme.primary_color').'; background-color: '.config('theme.primary_color').'1a;' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z" />
                </svg>
                Planos
            </a>

            @php
                $showFaturas = false;
                try {
                    $up = \App\Models\UserPlan::where('user_id', auth()->id())->orderBy('expires_at','desc')->first();
                    if ($up && $up->plan && (float)$up->plan->price > 0) $showFaturas = true;
                } catch (\Exception $e) {
                    $showFaturas = false;
                }
            @endphp

            @if($showFaturas)
            <a href="{{ route('faturas.index') }}" 
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition {{ request()->routeIs('faturas.*') ? 'font-semibold' : 'text-gray-600 hover:bg-gray-50' }}"
               style="{{ request()->routeIs('faturas.*') ? 'color: '.config('theme.primary_color').'; background-color: '.config('theme.primary_color').'1a;' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path d="M9 14h6v6H9zM3 6h18v6H3z" />
                </svg>
                Faturas
            </a>
            @endif

            <a href="#" class="flex items-center gap-3 px-4 py-3 text-gray-300 cursor-not-allowed rounded-xl transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path d="M13 10V3L4 14h7v7l9-11h-7z"/>
                </svg>
                Integrações
            </a>
        </nav>

        <div class="p-4 border-t border-gray-100">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 text-red-500 hover:bg-red-50 rounded-xl transition font-medium group">
                    <svg class="w-5 h-5 text-red-300 group-hover:text-red-500 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    Sair da conta
                </button>
            </form>
        </div>
    </div>
</aside>
