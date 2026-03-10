@extends('painel.layouts.painel')

@section('header_title', 'Pagamentos')

@section('content')
<div>
    <h3 class="text-lg font-semibold mb-4">Pagamentos Gerados</h3>
    <div class="bg-white rounded-2xl p-4 shadow-sm">
        <table class="w-full text-sm">
            <thead class="text-left text-xs text-gray-500 uppercase">
                <tr>
                    <th class="p-3">#</th>
                    <th>Usuário</th>
                    <th>Plano</th>
                    <th>Valor</th>
                    <th>Status</th>
                    <th>Gerado em</th>
                    <th>Vencimento</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($pagamentos as $p)
                <tr class="border-t">
                    <td class="p-3 font-bold">{{ $p->id }}</td>
                    <td>{{ $p->user->name ?? $p->user_id }}</td>
                    <td>{{ $p->userPlan && $p->userPlan->plan ? $p->userPlan->plan->name : '-' }}</td>
                    <td>R$ {{ number_format($p->amount,2,',','.') }}</td>
                    <td>{{ $p->status }}</td>
                    <td>{{ $p->data_gerado ? $p->data_gerado->format('d/m/Y') : '-' }}</td>
                    <td>{{ $p->due_date ? $p->due_date->format('d/m/Y') : '-' }}</td>
                    <td class="text-right"><a href="{{ route('pagamentos.show', $p->id) }}" class="text-blue-600 font-semibold">Ver</a></td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="mt-4">{{ $pagamentos->links() }}</div>
    </div>
</div>
@endsection
