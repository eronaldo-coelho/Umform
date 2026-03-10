<div class="bg-white border-r border-slate-200 h-[calc(100vh-120px)] overflow-y-auto custom-scroll p-4">
    <h3 class="text-[11px] font-black text-slate-900 uppercase tracking-[0.3em] mb-6 border-b-4 border-slate-900 pb-2 italic">Add Components</h3>
    
    <nav class="space-y-8 pb-20">
        @if($canUseLogo || $canUseTabela)
        <section>
            <div class="flex items-center gap-2 mb-3">
                <span class="bg-amber-400 text-amber-900 text-[8px] font-black px-2 py-0.5 rounded-full uppercase tracking-tighter">Premium</span>
                <span class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Recursos Pro</span>
            </div>
            <div class="grid grid-cols-3 gap-2">
                @if($canUseLogo)
                <button @click="addQuestion('logo', 'Sua Logomarca')" class="btn-box-sq border-amber-100 hover:border-amber-400 bg-amber-50/30">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-width="2.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <span>Logo</span>
                </button>
                @endif

                @if($canUseTabela)
                <button @click="addQuestion('tabela', 'Tabela Dinâmica')" class="btn-box-sq border-amber-100 hover:border-amber-400 bg-amber-50/30">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-width="2.5" d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <span>Tabela</span>
                </button>
                @endif
            </div>
        </section>
        @endif



        <section>
            <span class="text-[9px] font-black text-slate-400 uppercase tracking-widest block mb-3 px-1">Conteúdo</span>
            <div class="grid grid-cols-3 gap-2">
                <button @click="addQuestion('titulo', 'Novo Título')" class="btn-box-sq">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2.5" d="M4 6h16M4 12h16m-7 6h7"/></svg>
                    <span>Título</span>
                </button>
                <button @click="addQuestion('paragrafo', 'Bloco de Texto')" class="btn-box-sq">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2.5" d="M4 6h16M4 10h16M4 14h16"/></svg>
                    <span>Parágrafo</span>
                </button>
                <button @click="addQuestion('imagem', 'Imagem')" class="btn-box-sq">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span>Imagem</span>
                </button>
                <button @click="addQuestion('video', 'Vídeo Incorporado')" class="btn-box-sq">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2.5" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span>Vídeo</span>
                </button>
                <button @click="addQuestion('divisor', 'Separador')" class="btn-box-sq">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2.5" d="M5 12h14"/></svg>
                    <span>Divisor</span>
                </button>
            </div>
        </section>

        <section>
            <span class="text-[9px] font-black text-blue-500 uppercase tracking-widest block mb-3 px-1">Campos de Texto</span>
            <div class="grid grid-cols-3 gap-2">
                <button @click="addQuestion('texto_curto', 'Texto Curto')" class="btn-box-sq">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    <span>Curto</span>
                </button>
                <button @click="addQuestion('texto_longo', 'Texto Longo')" class="btn-box-sq">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2.5" d="M4 6h16M4 12h16M4 18h7"/></svg>
                    <span>Longo</span>
                </button>
                <button @click="addQuestion('nome', 'Nome Completo')" class="btn-box-sq">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    <span>Nome</span>
                </button>
                <button @click="addQuestion('cpf', 'CPF')" class="btn-box-sq">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <rect x="3" y="4" width="18" height="16" rx="2" ry="2" stroke-width="2.5"/>
                        <line x1="6" y1="8" x2="18" y2="8" stroke-width="2"/>
                        <line x1="6" y1="12" x2="18" y2="12" stroke-width="2"/>
                        <line x1="6" y1="16" x2="14" y2="16" stroke-width="2"/>
                    </svg>
                    <span>CPF</span>
                </button>

                <button @click="addQuestion('email', 'Endereço de E-mail')" class="btn-box-sq">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    <span>E-mail</span>
                </button>
                <button @click="addQuestion('telefone', 'Telefone/Whats')" class="btn-box-sq">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2.5" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    <span>Telefone</span>
                </button>
                <button @click="addQuestion('url', 'Link / URL')" class="btn-box-sq">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2.5" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                    <span>URL</span>
                </button>
            </div>
        </section>

        <section>
            <span class="text-[9px] font-black text-indigo-500 uppercase tracking-widest block mb-3 px-1">Seleção</span>
            <div class="grid grid-cols-3 gap-2">
                <button @click="addQuestion('radio', 'Múltipla Escolha')" class="btn-box-sq border-indigo-100 bg-indigo-50/30">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9" stroke-width="2.5"/><circle cx="12" cy="12" r="3" fill="currentColor"/></svg>
                    <span>Múltipla</span>
                </button>
                <button @click="addQuestion('escolha_imagem', 'Escolha com Imagem')" class="btn-box-sq border-indigo-100 bg-indigo-50/30">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14"/></svg>
                    <span>Imagens</span>
                </button>
                <button @click="addQuestion('dropdown', 'Menu Suspenso')" class="btn-box-sq border-indigo-100 bg-indigo-50/30">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                    <span>Menu</span>
                </button>
                <button @click="addQuestion('checkbox', 'Seleção Múltipla')" class="btn-box-sq border-indigo-100 bg-indigo-50/30">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                    <span>Múltipla</span>
                </button>
                <button @click="addQuestion('boolean', 'Alternar (Switch)')" class="btn-box-sq border-indigo-100 bg-indigo-50/30">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2.5" d="M8 7h8a4 4 0 110 8H8a4 4 0 110-8z"/></svg>
                    <span>Alternar</span>
                </button>
                <button @click="addQuestion('matriz', 'Matriz de Opções')" class="btn-box-sq border-indigo-100 bg-indigo-50/30">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2.5" d="M3 3h7v7H3V3zm11 0h7v7h-7V3zm0 11h7v7h-7v-7zm-11 0h7v7H3v-7z"/></svg>
                    <span>Matriz</span>
                </button>
            </div>
        </section>

        <section>
            <span class="text-[9px] font-black text-amber-500 uppercase tracking-widest block mb-3 px-1">Avaliação</span>
            <div class="grid grid-cols-3 gap-2">
                <button @click="addQuestion('avaliacao', 'Estrelas')" class="btn-box-sq border-amber-100 bg-amber-50/30 text-amber-600">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2.5" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034"/></svg>
                    <span>Estrelas</span>
                </button>
                <button @click="addQuestion('escala', 'Escala')" class="btn-box-sq border-amber-100 bg-amber-50/30 text-amber-600">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2.5" d="M3 6h18M3 12h18M3 18h18"/></svg>
                    <span>Escala</span>
                </button>
                <button @click="addQuestion('escala_opiniao', 'Escala de Opinião')" class="btn-box-sq border-amber-100 bg-amber-50/30 text-amber-600">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2.5" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                    <span>Opinião</span>
                </button>
                <button @click="addQuestion('ranking', 'Ranking / Ordem')" class="btn-box-sq border-amber-100 bg-amber-50/30 text-amber-600">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                    <span>Ranking</span>
                </button>
            </div>
        </section>

        <section>
            <span class="text-[9px] font-black text-rose-500 uppercase tracking-widest block mb-3 px-1">Data e Hora</span>
            <div class="grid grid-cols-3 gap-2">
                <button @click="addQuestion('data', 'Data')" class="btn-box-sq border-rose-100 bg-rose-50/30 text-rose-600">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span>Data</span>
                </button>
                <button @click="addQuestion('horario', 'Horário')" class="btn-box-sq border-rose-100 bg-rose-50/30 text-rose-600">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>Horário</span>
                </button>
                <button @click="addQuestion('data_hora', 'Data e Hora')" class="btn-box-sq border-rose-100 bg-rose-50/30 text-rose-600">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2.5" d="M12 8v4l3 3m-2 8a9 9 0 111.414-17.586m-1.414 1.414A7 7 0 1012 19.5v.5z"/></svg>
                    <span>Ambos</span>
                </button>
                <button @click="addQuestion('periodo', 'Período')" class="btn-box-sq border-rose-100 bg-rose-50/30 text-rose-600">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2zM7 15h2v2H7v-2z"/></svg>
                    <span>Período</span>
                </button>
            </div>
        </section>

        <section>
            <span class="text-[9px] font-black text-emerald-600 uppercase tracking-widest block mb-3 px-1">Especiais</span>
            <div class="grid grid-cols-3 gap-2">
                <button @click="addQuestion('endereco', 'Endereço Completo')" class="btn-box-sq border-emerald-100 bg-emerald-50/30 text-emerald-600">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-width="2.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <span>Endereço</span>
                </button>
                <button @click="addQuestion('upload', 'Upload de Arquivo')" class="btn-box-sq border-emerald-100 bg-emerald-50/30 text-emerald-600">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2.5" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                    <span>Upload</span>
                </button>
                <button @click="addQuestion('assinatura', 'Assinatura Digital')" class="btn-box-sq border-emerald-100 bg-emerald-50/30 text-emerald-600">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2.5" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                    <span>Assinar</span>
                </button>
                <button @click="addQuestion('captcha', 'Verificação Captcha')" class="btn-box-sq border-emerald-100 bg-emerald-50/30 text-emerald-600">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    <span>Captcha</span>
                </button>
            </div>
        </section>
    </nav>
</div>

<style>
    .btn-box-sq { 
        width: 100%; aspect-ratio: 1/1; display: flex; flex-direction: column; align-items: center; justify-content: center; 
        background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1); 
        padding: 6px; box-shadow: 0 1px 2px rgba(0,0,0,0.03);
    }
    .btn-box-sq:hover { border-color: #0f172a; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); transform: translateY(-3px); z-index: 10; }
    .btn-box-sq svg { width: 18px; height: 18px; margin-bottom: 5px; color: currentColor; }
    .btn-box-sq span { font-size: 8px; font-weight: 900; text-transform: uppercase; color: #475569; text-align: center; line-height: 1; display: block; width: 100%; overflow: hidden; }
</style>