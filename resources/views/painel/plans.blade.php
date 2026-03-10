@extends('painel.layouts.painel')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="text-center mb-16">
        <h2 class="text-3xl font-black text-slate-900 uppercase tracking-tighter">Planos e Assinaturas</h2>
        <p class="mt-4 text-slate-500 font-medium">Escolha o plano ideal para o seu negócio</p>
    </div>

    @if(session('success'))
        <div class="mb-8 p-4 bg-green-500 text-white rounded-2xl font-bold text-center uppercase text-xs tracking-widest">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        @foreach($plans as $plan)
        <div class="relative bg-white rounded-3xl border-2 {{ $userPlan->id == $plan->id ? config('theme.primary_border') . ' shadow-xl' : 'border-slate-100' }} p-8 transition-all hover:shadow-lg">
            
            @if($userPlan->id == $plan->id)
                <span class="absolute -top-4 left-1/2 -translate-x-1/2 {{ config('theme.primary_color') }} text-white text-[10px] font-black uppercase px-4 py-1 rounded-full tracking-widest">
                    Seu Plano Atual
                </span>
            @endif

            <div class="mb-8">
                <h3 class="text-xl font-black text-slate-900 uppercase">{{ $plan->name }}</h3>
                <div class="mt-4 flex items-baseline">
                    @if($plan->price == 0)
                        <span class="text-4xl font-black tracking-tight text-slate-900">Grátis</span>
                    @else
                        <span class="text-4xl font-black tracking-tight text-slate-900">R${{ number_format($plan->price, 0, ',', '.') }}</span>
                        <span class="text-slate-500 font-bold ml-1 text-sm">/mês</span>
                    @endif
                </div>
                <p class="mt-2 text-slate-500 text-sm font-bold uppercase tracking-tighter">
                    @if($plan->limit_forms >= 9999)
                        Formulários ilimitados
                    @else
                        Até {{ $plan->limit_forms }} {{ $plan->limit_forms > 1 ? 'formulários' : 'formulário' }}
                    @endif
                </p>
            </div>

            <div class="mb-8">
                @if($userPlan->id == $plan->id)
                    <button disabled class="w-full py-4 bg-slate-100 text-slate-400 rounded-2xl font-black text-xs uppercase tracking-widest cursor-default">
                        Plano Ativo
                    </button>
                @else
                    <form action="{{ route('plans.subscribe', $plan->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full text-center py-4 {{ $plan->slug == 'pro' ? config('theme.primary_color') . ' text-white' : 'bg-slate-900 text-white' }} rounded-2xl font-black text-xs uppercase tracking-widest hover:opacity-90 transition-all">
                            {{ $plan->price == 0 ? 'Começar a criar' : 'Assinar agora' }}
                        </button>
                    </form>
                @endif
            </div>

            <div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-6">Vantagens</p>
                <ul class="space-y-4">

                    @if(isset($plan->features['teste_7_dias']) && $plan->features['teste_7_dias'])
                    <li class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-green-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                        <span class="text-sm font-bold text-slate-600">7 dias de teste antes do pagamento</span>
                    </li>
                    @endif

                    <li class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-green-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                        <span class="text-sm font-bold text-slate-600">Design responsivo</span>
                    </li>

                    <li class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-green-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                        <span class="text-sm font-bold text-slate-600">Respostas ilimitadas</span>
                    </li>

                    <li class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-green-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                        <span class="text-sm font-bold text-slate-600">Compartilhamento fácil</span>
                    </li>

                    <li class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-green-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                        <span class="text-sm font-bold text-slate-600">Exportação de dados</span>
                    </li>

                    <li class="flex items-start gap-3">
                        @if($plan->features['remover_branding'] ?? false)
                            <svg class="w-5 h-5 text-green-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                        @else
                            <svg class="w-5 h-5 text-slate-300 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"></path></svg>
                        @endif
                        <span class="text-sm font-bold {{ ($plan->features['remover_branding'] ?? false) ? 'text-slate-600' : 'text-slate-300' }}">Remover branding da Umform</span>
                    </li>

                    <li class="flex items-start gap-3">
                        @if($plan->features['logica_condicional'] ?? false)
                            <svg class="w-5 h-5 text-green-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                        @else
                            <svg class="w-5 h-5 text-slate-300 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"></path></svg>
                        @endif
                        <span class="text-sm font-bold {{ ($plan->features['logica_condicional'] ?? false) ? 'text-slate-600' : 'text-slate-300' }}">Lógica condicional</span>
                    </li>

                </ul>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
