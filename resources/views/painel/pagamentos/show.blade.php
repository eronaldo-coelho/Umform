@extends('painel.layouts.painel')

@section('header_title', 'Pagamento')

@section('content')
<div>
    <h3 class="text-lg font-semibold mb-4">Pagamento #{{ $pag->id }}</h3>
    <div class="bg-white rounded-2xl p-6 shadow-sm space-y-4">
        <div><strong>Usuário:</strong> {{ $pag->user->name ?? $pag->user_id }}</div>
        <div><strong>Plano:</strong> {{ $pag->userPlan && $pag->userPlan->plan ? $pag->userPlan->plan->name : '-' }}</div>
        <div><strong>Valor:</strong> R$ {{ number_format($pag->amount,2,',','.') }}</div>
        <div><strong>Status:</strong> <span id="pag-status" class="text-yellow-600">{{ $pag->status }}</span></div>
        <div><strong>Gerado em:</strong> {{ $pag->data_gerado ? $pag->data_gerado->format('d/m/Y H:i') : '-' }}</div>
        <div><strong>Vencimento:</strong> {{ $pag->due_date ? $pag->due_date->format('d/m/Y') : '-' }}</div>
        <div><strong>Resposta Externa:</strong>
            <pre class="mt-2 p-3 bg-gray-50 rounded">{{ json_encode($pag->external_response, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
        </div>
    </div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const statusEl = document.getElementById('pag-status')
    const checkUrl = "{{ route('painel.pagamentos.check', $pag->id) }}"

    function checkStatus() {
        fetch(checkUrl)
            .then(r => r.json())
            .then(data => {
                if (data.status) {
                    statusEl.innerText = data.status

                    if (data.status === 'approved' || data.status === 'paid') {
                        statusEl.classList.remove('text-yellow-600')
                        statusEl.classList.add('text-green-600')
                    }
                }
            })
    }

    setInterval(checkStatus, 5000)
})
</script>

</div>
@endsection
