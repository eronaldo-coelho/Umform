@extends('painel.layouts.painel')

@section('content')
<div class="max-w-7xl mx-auto py-10 px-4">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 gap-4">
        <div>
            <h2 class="text-3xl font-black text-gray-900 tracking-tight">{{ $form->title }}</h2>
            <p class="text-gray-500 font-medium">Gerenciamento de respostas e estatísticas</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('forms.responses.export', [$form->id, 'csv']) }}" class="bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-3 rounded-2xl text-xs font-black uppercase tracking-widest transition shadow-lg shadow-emerald-200">Exportar CSV</a>
        </div>
    </div>

    @if(count($stats) > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
        @foreach($stats as $label => $data)
        <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
            <h4 class="font-black text-[10px] uppercase tracking-[0.2em] text-gray-400 mb-6">{{ $label }}</h4>
            <canvas id="chart-{{ Str::slug($label) }}" class="max-h-[200px]"></canvas>
        </div>
        @endforeach
    </div>
    @endif

    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50/50 border-b border-gray-100">
                        <th class="px-8 py-5 text-[10px] font-black uppercase tracking-widest text-gray-400">Data de Envio</th>
                        <th class="px-8 py-5 text-[10px] font-black uppercase tracking-widest text-gray-400">Endereço IP</th>
                        <th class="px-8 py-5 text-[10px] font-black uppercase tracking-widest text-gray-400 text-right">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($responses as $resp)
                    <tr class="hover:bg-gray-50/50 transition">
                        <td class="px-8 py-6 text-sm font-bold text-gray-700">{{ $resp->created_at->format('d/m/Y H:i') }}</td>
                        <td class="px-8 py-6 text-sm font-medium text-gray-500">{{ $resp->ip_address }}</td>
                        <td class="px-8 py-6 text-right">
                            <div class="flex justify-end gap-3">
                                <a href="{{ route('responses.show', $resp->id) }}"
                                style="background-color: {{ config('theme.primary_color') }};"
                                class="text-white px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest transition hover:brightness-110">
                                    Detalhes
                                </a>

                                <a href="{{ route('responses.pdf', $resp->id) }}"
                                class="bg-gray-50 text-gray-600 px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest transition hover:bg-gray-900 hover:text-white">
                                    PDF
                                </a>
                            </div>


                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="px-8 py-12 text-center text-gray-400 font-medium">Nenhuma resposta recebida ainda.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($responses->hasPages())
        <div class="px-8 py-6 border-t border-gray-50">
            {{ $responses->links() }}
        </div>
        @endif
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
@foreach($stats as $label => $data)
    new Chart(document.getElementById('chart-{{ Str::slug($label) }}'), {
        type: 'doughnut',
        data: {
            labels: {!! json_encode(array_keys($data)) !!},
            datasets: [{
                data: {!! json_encode(array_values($data)) !!},
                backgroundColor: ['#4f46e5', '#10b981', '#f59e0b', '#ef4444', '#6366f1', '#8b5cf6'],
                borderWidth: 0,
                hoverOffset: 4
            }]
        },
        options: {
            plugins: {
                legend: { position: 'bottom', labels: { boxWidth: 12, usePointStyle: true, font: { weight: 'bold', size: 10 } } }
            }
        }
    });
@endforeach
</script>
@endsection