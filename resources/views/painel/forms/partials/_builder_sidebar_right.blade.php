<div class="bg-white border-l border-slate-200 h-[calc(100vh-120px)] overflow-y-auto custom-scroll p-4 space-y-6">
    
    <!-- EDITOR DE ATRIBUTOS (Só aparece quando uma questão está selecionada) -->
    <template x-if="currentQuestion && currentQuestion.id > 2">
        <div class="space-y-4 animate-in fade-in slide-in-from-right-10 duration-500">
            <section class="bg-indigo-900 rounded-2xl border-2 border-indigo-800 overflow-hidden shadow-2xl">
                <header class="bg-indigo-950 px-4 py-3 text-white text-[10px] font-black uppercase tracking-[0.2em] flex justify-between items-center">
                    <span>Editor de Atributos</span>
                    <button @click="activeId = null" class="text-indigo-400 hover:text-white transition-colors">✕</button>
                </header>
                <div class="p-4 space-y-5">
                    <div>
                        <label class="label-senior !text-indigo-300">Nível de Rigor</label>
                        <select x-model="currentQuestion.obrigatorio" class="input-senior !bg-indigo-950 !border-indigo-700 !text-white !h-10">
                            <option value="0">Opcional</option>
                            <option value="1">Obrigatório</option>
                        </select>
                    </div>

                    <template x-if="currentQuestion && currentQuestion.type === 'video'">
                        <div>
                            <label class="label-senior !text-indigo-300">URL YouTube/Vimeo</label>
                            <input type="text" x-model="currentQuestion.video_url" class="input-senior !bg-indigo-950 !border-indigo-700 !text-white !h-10" placeholder="https://...">
                        </div>
                    </template>

                    <div class="pt-5 border-t border-indigo-800">
                        <label class="label-senior !text-indigo-300 italic">Lógica Condicional</label>
                        <div class="space-y-3">
                            <p class="text-[8px] text-indigo-400 font-bold uppercase">Mostrar se o campo anterior:</p>
                            <select x-model="currentQuestion.logic_parent" class="input-senior !bg-indigo-950 !border-indigo-700 !text-white !h-10 text-[10px]">
                                <option value="">Sempre Ativo</option>
                                <template x-for="p in questions.filter(q => q.id > 2 && q.id < activeId && ['radio', 'boolean', 'dropdown'].includes(q.type))">
                                    <option :value="p.id" x-text="p.label"></option>
                                </template>
                            </select>
                            <template x-if="currentQuestion && currentQuestion.logic_parent">
                                <input type="text" x-model="currentQuestion.logic_value" placeholder="Valor para validar..." class="input-senior !bg-indigo-950 !border-indigo-700 !text-white !h-10">
                            </template>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </template>

    <!-- CONFIGURAÇÕES GERAIS -->
    <section class="bg-white rounded-2xl border-2 border-slate-100 overflow-hidden shadow-sm">
        <header class="bg-slate-50 px-4 py-3 border-b-2 border-slate-100 text-slate-700 text-[10px] font-black uppercase tracking-widest italic text-center">Configurações Gerais</header>
        <div class="p-4 space-y-5">
            <div>
                <label class="label-senior">Título do Formulário</label>
                <input type="text" x-model="formSettings.title" class="input-senior">
            </div>

            <div>
                <label class="label-senior">Mensagem de Agradecimento</label>
                <textarea x-model="formSettings.closed_message" class="input-senior min-h-[80px] py-2" placeholder="Obrigado por responder!"></textarea>
            </div>
            
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="label-senior">Cor Principal</label>
                    <div class="input-senior flex items-center p-1"><input type="color" x-model="formSettings.bg_topo" class="w-full h-full cursor-pointer rounded-lg border-none bg-transparent"></div>
                </div>
                <div>
                    <label class="label-senior">Cor de Fundo</label>
                    <div class="input-senior flex items-center p-1"><input type="color" x-model="formSettings.bg_content" class="w-full h-full cursor-pointer rounded-lg border-none bg-transparent"></div>
                </div>
            </div>

            <div>
                <label class="label-senior">Arredondamento: <span x-text="formSettings.card_radius"></span></label>
                <input type="range" min="0" max="60" x-model="formSettings.card_radius_num" @input="formSettings.card_radius = formSettings.card_radius_num + 'px'" class="w-full h-2 bg-slate-200 rounded-lg appearance-none cursor-pointer accent-indigo-600">
            </div>
        </div>
    </section>

    <!-- NOVA SEÇÃO: PERSONALIZAÇÃO DO BOTÃO DE ENVIO -->
    <section class="bg-white rounded-2xl border-2 border-indigo-100 overflow-hidden shadow-sm">
    <header class="bg-indigo-50 px-4 py-3 border-b-2 border-indigo-100 text-indigo-700 text-[10px] font-black uppercase tracking-widest flex items-center gap-2" style="color: {{ config('theme.primary_color') }};">
            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="3" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
            Botão de Ação
        </header>
        <div class="p-4 space-y-5">
            <div>
                <label class="label-senior">Texto do Botão</label>
                <input type="text" x-model="formSettings.btn_text" class="input-senior" placeholder="Ex: Enviar Resposta">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="label-senior">Cor do Botão</label>
                    <div class="input-senior flex items-center p-1"><input type="color" x-model="formSettings.btn_bg" class="w-full h-full cursor-pointer rounded-lg border-none bg-transparent"></div>
                </div>
                <div>
                    <label class="label-senior">Cor do Texto</label>
                    <div class="input-senior flex items-center p-1"><input type="color" x-model="formSettings.btn_text_color" class="w-full h-full cursor-pointer rounded-lg border-none bg-transparent"></div>
                </div>
            </div>

            <div>
                <label class="label-senior">Tamanho / Largura</label>
                <select x-model="formSettings.btn_size" class="input-senior">
                    <option value="w-auto px-10">Normal (Compacto)</option>
                    <option value="w-full max-w-md">Médio</option>
                    <option value="w-full max-w-2xl">Grande</option>
                    <option value="w-full">Largura Total (Full)</option>
                </select>
            </div>
        </div>
    </section>

    <!-- NOTIFICAÇÕES -->
    <section class="bg-slate-50 rounded-2xl border-2 border-slate-200 overflow-hidden shadow-sm">
        <header class="bg-slate-200/50 px-4 py-3 border-b border-slate-200 text-slate-600 text-[10px] font-black uppercase tracking-widest flex items-center gap-2">
            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
            Notificações
        </header>
        <div class="p-4 space-y-4">
            <label class="flex items-center gap-3 cursor-pointer group">
                <div class="relative">
                    <input type="checkbox" x-model="formSettings.notify_email" class="sr-only peer">
                    <div class="w-8 h-4 bg-slate-300 rounded-full peer peer-checked:bg-emerald-500 transition-colors"></div>
                    <div class="absolute left-1 top-1 w-2 h-2 bg-white rounded-full peer-checked:translate-x-4 transition-transform"></div>
                </div>
                <span class="text-[10px] font-bold text-slate-600 uppercase">Ativar Alertas</span>
            </label>

            <div x-show="formSettings.notify_email" x-collapse class="space-y-3 pt-2 border-t border-slate-200">
                <label class="flex items-center gap-2 text-[9px] font-black text-slate-500 uppercase cursor-pointer">
                    <input type="checkbox" x-model="formSettings.notify_each_response" class="rounded border-slate-300 text-indigo-600">
                    A cada nova resposta
                </label>
                <label class="flex items-center gap-2 text-[9px] font-black text-slate-500 uppercase cursor-pointer">
                    <input type="checkbox" x-model="formSettings.notify_daily" class="rounded border-slate-300 text-indigo-600">
                    Resumo Diário
                </label>
                <label class="flex items-center gap-2 text-[9px] font-black text-slate-500 uppercase cursor-pointer">
                    <input type="checkbox" x-model="formSettings.notify_weekly" class="rounded border-slate-300 text-indigo-600">
                    Resumo Semanal
                </label>
            </div>
        </div>
    </section>
@if($canUseWhatsapp)
<section class="bg-white rounded-2xl border-2 border-green-100 overflow-hidden shadow-sm">
    <header class="bg-green-50 px-4 py-3 border-b-2 border-green-100 text-green-700 text-[10px] font-black uppercase tracking-widest flex items-center gap-2">
        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-width="2.5" d="M3 5h18M3 12h18M3 19h18"/>
        </svg>
        Respostas via WhatsApp
    </header>

    <div class="p-4 space-y-4">
        <label class="flex items-center gap-3 cursor-pointer">
            <input type="checkbox" x-model="formSettings.whatsapp_enabled" class="rounded border-slate-300 text-green-600">
            <span class="text-[10px] font-bold text-slate-600 uppercase">Ativar envio para WhatsApp</span>
        </label>

        <div x-show="formSettings.whatsapp_enabled" x-collapse class="space-y-2">
            <label class="label-senior !text-[9px]">Número do WhatsApp</label>
            <input type="text"
                   x-model="formSettings.whatsapp_number"
                   class="input-senior"
                   placeholder="Ex: 87999999999">
            <p class="text-[8px] text-slate-400">Use DDD + número (somente números)</p>
        </div>
    </div>
</section>
@endif


    <!-- LIMITES & PRAZOS -->
    <section class="bg-white rounded-2xl border-2 border-slate-100 overflow-hidden shadow-sm">
        <header class="bg-slate-50 px-4 py-3 border-b border-slate-100 text-slate-600 text-[10px] font-black uppercase tracking-widest flex items-center gap-2">
            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            Limites & Prazos
        </header>
        <div class="p-4 space-y-4">
            <div>
                <label class="label-senior">Limite de Respostas</label>
                <input type="number" x-model="formSettings.max_responses" class="input-senior" placeholder="Ex: 100 (vazio = ilimitado)">
            </div>
            <div>
                <label class="label-senior">Data de Encerramento</label>
                <input type="date" x-model="formSettings.end_date" class="input-senior">
            </div>
        </div>
    </section>

</div>