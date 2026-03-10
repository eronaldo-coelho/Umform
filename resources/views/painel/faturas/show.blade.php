@extends('painel.layouts.painel')

@section('header_title', 'Fatura')

@section('content')
<div class="max-w-3xl mx-auto py-10 px-4">
    <h2 class="text-2xl font-bold mb-4">Fatura #{{ $pag->id }}</h2>

    <div class="bg-white rounded-2xl p-6 shadow-sm space-y-4">
        <div><strong>Plano:</strong> {{ $pag->userPlan && $pag->userPlan->plan ? $pag->userPlan->plan->name : '-' }}</div>
        <div><strong>Valor:</strong> R$ {{ number_format($pag->amount,2,',','.') }}</div>
        <div>
            <strong>Status:</strong>
            <span id="pag-status" class="font-bold">{{ $pag->status_label }}</span>
        </div>
        <div><strong>Vencimento:</strong> {{ $pag->due_date ? $pag->due_date->format('d/m/Y') : '-' }}</div>

        @php
            $external = $pag->external_response ?? [];
            if (is_string($external)) $external = json_decode($external, true) ?: [];
            $qr = data_get($external, 'point_of_interaction.transaction_data.qr_code');
            $qr_base64 = data_get($external, 'point_of_interaction.transaction_data.qr_code_base64');
        @endphp

        @if($qr_base64)
            @php
                $imgSrc = str_starts_with($qr_base64, 'data:') ? $qr_base64 : 'data:image/png;base64,' . $qr_base64;
            @endphp
            <div class="flex flex-col items-center gap-3">
                <img src="{{ $imgSrc }}" class="w-72 h-72 bg-white p-2 rounded">
                <div class="text-sm text-gray-600">Escaneie o QR Code para pagar</div>
            </div>
        @elseif($qr)
            <div class="bg-gray-50 p-4 rounded text-sm break-words">{{ $qr }}</div>
        @else
            <div class="p-4 bg-yellow-50 rounded">QR Code não disponível</div>
        @endif

        <div>
            <a href="{{ route('faturas.index') }}" class="px-4 py-2 bg-gray-100 rounded">Voltar</a>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const statusEl = document.getElementById('pag-status')
    const checkUrl = "{{ route('faturas.check', $pag->id) }}"

    let timer = setInterval(() => {
        fetch(checkUrl)
            .then(r => r.json())
            .then(data => {
                if (!data.status) return
                statusEl.innerText = data.status_label
                if (data.status === 'approved' || data.status === 'paid') {
                    statusEl.classList.add('text-green-600')
                    clearInterval(timer)
                }
            })
    }, 5000)
})
</script>
@endsection
