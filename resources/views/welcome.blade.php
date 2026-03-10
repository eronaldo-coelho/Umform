@extends('layouts.app')

@section('content')
    <section class="relative pt-12 pb-20 lg:pt-24 lg:pb-32 overflow-hidden">
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-[600px] -z-10"
             style="background: linear-gradient(to bottom, {{ config('theme.primary_color') }}33, transparent);"></div>

        <div class="max-w-7xl mx-auto px-4 text-center">
            <div class="inline-flex items-center gap-2 bg-white border border-gray-200 px-4 py-2 rounded-full text-sm font-medium text-gray-600 mb-10 shadow-sm">
                <span class="flex h-2 w-2 rounded-full" style="background-color: {{ config('theme.primary_color') }}"></span>
                A plataforma de formulários para empresas modernas
            </div>

            <h1 class="text-5xl md:text-7xl font-extrabold text-slate-900 mb-8 tracking-tight leading-[1.1]">
                Crie formulários inteligentes <br> 
                <span style="color: {{ config('theme.primary_color') }}">em poucos minutos.</span>
            </h1>

            <p class="text-lg md:text-xl text-slate-500 mb-12 max-w-2xl mx-auto leading-relaxed">
                O <strong>Umform</strong> é a maneira mais simples de coletar leads e pesquisas. 
                Fácil para você criar, amigável para quem responde.
            </p>

            <div class="flex flex-col sm:flex-row justify-center items-center gap-4">
                <a href="{{ route('register') }}" class="w-full sm:w-auto text-white px-10 py-5 rounded-2xl text-lg font-bold transition shadow-xl hover:-translate-y-1"
                   style="background-color: {{ config('theme.primary_color') }}">
                    Começar gratuitamente
                </a>
                <a href="#funcionalidades" class="w-full sm:w-auto bg-white text-slate-700 border border-gray-200 px-10 py-5 rounded-2xl text-lg font-bold hover:bg-gray-50 transition">
                    Ver como funciona
                </a>
            </div>
            
            <div class="mt-20 relative max-w-5xl mx-auto">
                <div class="absolute -inset-4 rounded-[3rem] blur-2xl opacity-50 -z-10"
                     style="background: linear-gradient(to right, {{ config('theme.primary_color') }}33, {{ config('theme.primary_color') }}55);"></div>
                <div class="bg-white border border-gray-200 rounded-[2rem] shadow-2xl overflow-hidden p-2">
                    <div class="bg-gray-50 border border-gray-100 rounded-[1.5rem] overflow-hidden shadow-inner">
                        <div class="h-8 bg-white border-b border-gray-100 flex items-center px-4 gap-1.5">
                            <div class="w-2.5 h-2.5 rounded-full bg-red-400/60"></div>
                            <div class="w-2.5 h-2.5 rounded-full bg-yellow-400/60"></div>
                            <div class="w-2.5 h-2.5 rounded-full bg-green-400/60"></div>
                        </div>
                        <img src="{{ asset('preview.png') }}" alt="Dashboard Preview" class="w-full h-auto block">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="funcionalidades" class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4">
            <div class="text-center mb-20">
                <h2 class="font-bold tracking-widest uppercase text-sm mb-3" style="color: {{ config('theme.primary_color') }}">Recursos</h2>
                <p class="text-4xl font-extrabold text-slate-900">Tudo o que você precisa</p>
            </div>

            <div class="grid md:grid-cols-3 gap-12">
                <div class="group">
                    <div class="w-16 h-16 rounded-2xl flex items-center justify-center mb-8 group-hover:text-white transition-all duration-300 shadow-sm"
                         style="background-color: {{ config('theme.primary_color') }}22; color: {{ config('theme.primary_color') }}">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    </div>
                    <h3 class="text-2xl font-bold mb-4 text-slate-900">Editor Intuitivo</h3>
                    <p class="text-gray-500 leading-relaxed text-lg">Crie campos de texto, seletores e uploads de arquivos de forma simples, sem precisar programar.</p>
                </div>

                <div class="group">
                    <div class="w-16 h-16 rounded-2xl flex items-center justify-center mb-8 group-hover:text-white transition-all duration-300 shadow-sm"
                         style="background-color: {{ config('theme.primary_color') }}22; color: {{ config('theme.primary_color') }}">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <h3 class="text-2xl font-bold mb-4 text-slate-900">Link Direto</h3>
                    <p class="text-gray-500 leading-relaxed text-lg">Seus clientes respondem de qualquer dispositivo através de um link único e profissional do Umform.</p>
                </div>

                <div class="group">
                    <div class="w-16 h-16 rounded-2xl flex items-center justify-center mb-8 group-hover:text-white transition-all duration-300 shadow-sm"
                         style="background-color: {{ config('theme.primary_color') }}22; color: {{ config('theme.primary_color') }}">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    </div>
                    <h3 class="text-2xl font-bold mb-4 text-slate-900">Análise de Dados</h3>
                    <p class="text-gray-500 leading-relaxed text-lg">Visualize estatísticas de preenchimento e exporte tudo para Excel ou CSV em segundos.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="precos" class="py-24 bg-gray-50 border-y border-gray-100">
        <div class="max-w-7xl mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="font-bold uppercase text-sm mb-3" style="color: {{ config('theme.primary_color') }}">Preços</h2>
                <p class="text-4xl font-extrabold text-slate-900">Planos que crescem com você</p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                @foreach($plans as $plan)
                <div class="bg-white p-8 rounded-3xl border border-gray-200 shadow-sm hover:shadow-xl transition-all flex flex-col {{ $plan->slug == 'essencial' ? 'ring-2 relative' : '' }}"
                     style="{{ $plan->slug == 'essencial' ? 'border-color: ' . config('theme.primary_color') : '' }}">
                    @if($plan->slug == 'essencial')
                        <span class="absolute -top-4 left-1/2 -translate-x-1/2 text-white px-4 py-1 rounded-full text-xs font-bold tracking-widest uppercase"
                              style="background-color: {{ config('theme.primary_color') }}">Popular</span>
                    @endif
                    
                    <div class="mb-8">
                        <h3 class="text-xl font-bold text-gray-900 mb-4">{{ $plan->name }}</h3>
                        <div class="flex items-baseline">
                            <span class="text-4xl font-extrabold">R$ {{ number_format($plan->price, 2, ',', '.') }}</span>
                            <span class="text-gray-500 ml-1">/mês</span>
                        </div>
                    </div>

                    <ul class="space-y-4 mb-8 flex-1">
                        <li class="flex items-center text-gray-600">
                            <svg class="w-5 h-5 text-green-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            {{ $plan->limit_forms == 9999 ? 'Formulários Ilimitados' : $plan->limit_forms . ' Formulário(s)' }}
                        </li>
                        @foreach($plan->features as $feature => $value)
                            @if($value)
                            <li class="flex items-center text-gray-600">
                                <svg class="w-5 h-5 text-green-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                {{ ucfirst(str_replace('_', ' ', $feature)) }}
                            </li>
                            @endif
                        @endforeach
                    </ul>

                    <a href="{{ route('register') }}" class="block w-full text-center py-4 rounded-xl font-bold transition-all text-white"
                       style="background-color: {{ config('theme.primary_color') }}">
                        Começar Agora
                    </a>
                </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
