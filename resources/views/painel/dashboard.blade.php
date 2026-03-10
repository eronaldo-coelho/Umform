@extends('painel.layouts.painel')

@section('header_title', 'Meus Formulários')

@section('content')
<div x-data="dashboard()">
    
    <div class="mb-6">
        <h3 class="text-lg font-semibold text-gray-800">Gerencie seus formulários</h3>
        <p class="text-sm text-gray-500">Acompanhe as respostas em tempo real</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($forms as $form)
        <div class="bg-white border border-gray-200 rounded-2xl p-6 hover:shadow-lg transition flex flex-col justify-between">
            <div>
                <div class="flex justify-between items-start mb-4">
                    <span class="px-3 py-1 text-xs font-bold rounded-full uppercase 
                        {{ $form->status == 'publicado' ? 'bg-green-100 text-green-700' : ($form->status == 'cancelado' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700') }}">
                        {{ $form->status }}
                    </span>
                    <span class="text-gray-400 text-xs">{{ $form->created_at->format('d/m/Y H:i') }}</span>
                </div>
                
                <h4 class="text-xl font-bold text-gray-900 mb-1">{{ $form->title }}</h4>
                
                <a href="{{ route('forms.responses', $form->id) }}" class="inline-flex items-center text-sm font-semibold text-blue-600 hover:text-blue-800 mb-6 transition group">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1 group-hover:scale-110 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                    {{ $form->responses_count ?? 0 }} respostas
                </a>
            </div>

            <div>
                <div class="grid grid-cols-2 gap-2 mt-4">
                    <a href="{{ route('forms.edit', $form->id) }}" class="text-center py-2 bg-gray-100 text-gray-700 rounded-lg text-sm font-semibold hover:bg-gray-200">Editar</a>
                    <button 
                        @click="share('{{ $form->id }}', '{{ url('/f/'.$form->share_token) }}', '{{ $form->status }}')"
                        class="text-center py-2 text-white rounded-lg text-sm font-semibold transition"
                        style="background-color: {{ config('theme.primary_color') }};"
                        onmouseover="this.style.filter='brightness(0.9)'"
                        onmouseout="this.style.filter='brightness(1)'">
                        Compartilhar
                    </button>

                </div>

                <div class="mt-4 pt-4 border-t border-gray-100 flex justify-between items-center text-[10px] font-bold uppercase tracking-widest">
                    @if($form->status == 'publicado')
                        <button @click="setStatus('{{ $form->id }}', 'cancelado')" class="text-red-500 hover:text-red-700">Cancelar</button>
                    @else
                        <button @click="setStatus('{{ $form->id }}', 'publicado')" class="text-green-600 hover:text-green-800">Publicar</button>
                    @endif

                    <form action="{{ route('forms.destroy', $form->id) }}" method="POST" onsubmit="return confirm('Excluir permanentemente?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-gray-400 hover:text-red-600">Deletar</button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full py-12 text-center bg-white rounded-2xl border-2 border-dashed border-gray-200">
            <p class="text-gray-500">Você ainda não tem formulários criados.</p>
        </div>
        @endforelse
    </div>

    <div x-show="openModal" class="fixed inset-0 z-[60] flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm" x-cloak x-transition>
        <div @click.away="openModal = false" class="bg-white rounded-3xl max-w-lg w-full p-8 shadow-2xl">
            <div class="text-center mb-6">
                <div class="w-16 h-16 bg-green-100 text-green-600 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl">🎉</div>
                <h3 class="text-2xl font-bold text-gray-900">Formulário Ativo!</h3>
                <p class="text-gray-500">O link de compartilhamento está pronto.</p>
            </div>

            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Link Público</label>
                    <div class="flex gap-2">
                        <input type="text" readonly :value="shareLink" class="flex-1 bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm outline-none">
                        
                        <button @click="copy(shareLink)" style="background-color: {{ config('theme.primary_color') }};" class="text-white px-4 rounded-xl hover:bg-blue-700 transition" title="Copiar Link">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3" />
                            </svg>
                        </button>

                        <button @click="openQrModal = true" class="bg-gray-900 text-white w-12 h-12 flex items-center justify-center rounded-xl hover:bg-black transition" title="Gerar QR Code">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                            </svg>
                        </button>

                        <a :href="'/forms/' + currentFormId + '/print'" target="_blank" class="bg-gray-100 text-gray-700 w-12 h-12 flex items-center justify-center rounded-xl hover:bg-gray-200 transition" title="Imprimir Formulário">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                            </svg>
                        </a>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Código de Incorporação (iFrame)</label>
                    <textarea readonly class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-xs h-24 outline-none" x-text="iframeCode"></textarea>
                    <button @click="copy(iframeCode)" class="w-full mt-2 py-2 text-sm font-semibold text-blue-600 border border-blue-600 rounded-xl hover:bg-blue-50">Copiar Código iFrame</button>
                </div>
            </div>

            <button @click="openModal = false; window.location.reload();" class="w-full mt-8 py-4 bg-gray-900 text-white rounded-2xl font-bold hover:bg-gray-800 transition">Concluído</button>
        </div>
    </div>

    <div x-show="openQrModal" class="fixed inset-0 z-[70] flex items-center justify-center p-4 bg-black/60 backdrop-blur-md" x-cloak x-transition>
        <div @click.away="openQrModal = false" class="bg-white rounded-3xl max-w-sm w-full p-8 shadow-2xl text-center">
            <h3 class="text-xl font-bold text-gray-900 mb-4">QR Code do Formulário</h3>
            
            <div id="qrcode-container" class="bg-gray-50 p-6 rounded-2xl inline-block border border-gray-100 mb-6">
                <img :src="'https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=' + encodeURIComponent(shareLink)" 
                     alt="QR Code" 
                     id="qr-image"
                     class="mx-auto w-[200px] h-[200px]">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <button @click="printQr()" class="flex items-center justify-center gap-2 py-3 bg-gray-100 text-gray-800 rounded-xl font-semibold hover:bg-gray-200 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" /></svg>
                    Imprimir
                </button>
                <button @click="downloadQr()" class="flex items-center justify-center gap-2 py-3 text-white rounded-xl font-semibold hover:bg-blue-700 transition" style="background-color: {{ config('theme.primary_color') }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" /></svg>
                    Salvar
                </button>
            </div>

            <button @click="openQrModal = false" class="mt-6 text-sm font-bold text-gray-400 hover:text-gray-600 uppercase tracking-widest">Fechar</button>
        </div>
    </div>
</div>

<script>
function dashboard() {
    return {
        openModal: false,
        openQrModal: false,
        shareLink: '',
        iframeCode: '',
        currentFormId: '',

        async share(id, link, currentStatus) {
            this.currentFormId = id;
            this.shareLink = link;
            this.iframeCode = `<iframe src='${link}' width='100%' height='600' frameborder='0'></iframe>`;
            
            if (currentStatus !== 'publicado') {
                const updated = await this.setStatus(id, 'publicado', false);
                if(updated) {
                    this.openModal = true;
                }
            } else {
                this.openModal = true;
            }
        },

        async setStatus(id, newStatus, reload = true) {
            try {
                const response = await fetch(`/forms/${id}/status`, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ status: newStatus })
                });
                if (response.ok) {
                    if (reload) window.location.reload();
                    return true;
                }
                return false;
            } catch (e) {
                return false;
            }
        },

        copy(text) {
            navigator.clipboard.writeText(text);
            alert('Copiado com sucesso!');
        },

        downloadQr() {
            const imageUrl = `https://api.qrserver.com/v1/create-qr-code/?size=500x500&data=${encodeURIComponent(this.shareLink)}`;
            const link = document.createElement('a');
            link.href = imageUrl;
            link.download = 'qrcode-formulario.png';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        },

        printQr() {
            const imageUrl = `https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=${encodeURIComponent(this.shareLink)}`;
            const printWindow = window.open('', '_blank');
            printWindow.document.write(`
                <html>
                    <head>
                        <title>Imprimir QR Code</title>
                        <style>
                            body { display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
                            img { max-width: 100%; }
                        </style>
                    </head>
                    <body onload="window.print();window.close()">
                        <img src="${imageUrl}" />
                    </body>
                </html>
            `);
            printWindow.document.close();
        }
    }
}
</script>
@endsection