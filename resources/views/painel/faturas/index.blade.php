@extends('painel.layouts.painel')

@section('header_title', 'Faturas')

@section('content')
<div class="max-w-4xl mx-auto py-10 px-4">
    <h2 class="text-2xl font-bold mb-4">Minhas Faturas</h2>

    @if(session('success'))
    <div class="mb-4 p-3 bg-green-500 text-white rounded">{{ session('success') }}</div>
    @endif

    <div class="bg-white rounded-2xl p-4 shadow-sm">
        <table class="w-full text-sm">
            <thead class="text-left text-xs text-gray-500 uppercase">
                <tr>
                    <th class="p-3">#</th>
                    <th>Plano</th>
                    <th>Valor</th>
                    <th>Status</th>
                    <th>Vencimento</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($pagamentos as $p)
                <tr class="border-t">
                    <td class="p-3 font-bold">{{ $p->id }}</td>
                    <td>{{ $p->userPlan && $p->userPlan->plan ? $p->userPlan->plan->name : '-' }}</td>
                    <td>R$ {{ number_format($p->amount,2,',','.') }}</td>
                    <td>{{ $p->status_label }}</td>
                    <td>{{ $p->due_date ? $p->due_date->format('d/m/Y') : '-' }}</td>
                    <td class="text-right"><a href="{{ route('faturas.show', $p->id) }}" class="text-blue-600 font-semibold">Pagar / Ver</a></td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-8 py-12 text-center text-gray-400 font-medium">Nenhuma fatura encontrada.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-4">{{ $pagamentos->links() }}</div>
    </div>
</div>
@endsection

