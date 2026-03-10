@extends('painel.layouts.painel', [
    'fullWidth' => true, 
    'sidebarClosed' => true, 
    'hideDefaultHeader' => true 
])

@php
    $canUseWhatsapp = $canUseWhatsapp ?? false;
@endphp

@section('content')
<!-- Alpine Data com flags de controle para Sidebars Mobile -->
<div x-data="formBuilder()" x-init="init()" class="w-full h-screen bg-[#f8fafc] flex flex-col overflow-hidden relative" x-cloak @click.away="activeId = null">
    
    <!-- HEADER DE CONTROLE RESPONSIVO -->
    <header class="h-16 md:h-20 bg-white border-b border-slate-200 px-4 md:px-8 flex items-center justify-between z-[100] flex-shrink-0 shadow-sm">
        <div class="flex items-center gap-2 md:gap-6">
            <!-- Botão para abrir Menu Principal do Sistema (Dispara evento global) -->
            <button @click="$dispatch('toggle-sidebar')" class="p-2.5 bg-indigo-50 text-indigo-600 rounded-xl hover:bg-indigo-600 hover:text-white transition-all group shadow-sm" title="Menu do Painel">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>

            <!-- Botão Mobile Componentes (Sidebar Esquerda) -->
            <button @click="leftSidebar = !leftSidebar" class="xl:hidden p-2.5 bg-slate-100 rounded-xl text-slate-600 hover:bg-slate-200 transition-all">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
            </button>
            
            <div class="flex flex-col max-w-[150px] sm:max-w-[300px] md:max-w-md overflow-hidden">
                <h1 class="text-[clamp(11px,1vw,15px)] font-black text-slate-900 tracking-tighter whitespace-nowrap overflow-hidden text-ellipsis"
                    x-text="formSettings.title || 'Novo Formulário'"></h1>
                <div class="flex items-center gap-2">
                    <div class="w-1.5 h-1.5 rounded-full bg-green-500 animate-pulse"></div>
                    <p class="text-[8px] font-bold text-slate-400 uppercase tracking-widest" x-text="lastSaved"></p>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-2 md:gap-4">
            <div x-show="loading" class="hidden lg:flex items-center gap-2 px-4 py-1.5 bg-amber-50 text-amber-600 rounded-full animate-pulse border border-amber-100">
                <span class="text-[8px] font-black uppercase tracking-tighter">Sincronizando Banco de Dados...</span>
            </div>
            
            <button @click="saveAndShare()" :disabled="loading" 
                    class="px-2 sm:px-3 md:px-10 py-2 md:py-3.5 bg-slate-900 hover:bg-indigo-600 rounded-2xl font-black text-[9px] md:text-[10px] uppercase tracking-[0.15em] shadow-xl transition-all flex items-center justify-center active:scale-95 disabled:opacity-50">
                
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="white" class="bi bi-floppy" viewBox="0 0 16 16">
                <path d="M11 2H9v3h2z"/>
                <path d="M1.5 0h11.586a1.5 1.5 0 0 1 1.06.44l1.415 1.414A1.5 1.5 0 0 1 16 2.914V14.5a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 0 14.5v-13A1.5 1.5 0 0 1 1.5 0M1 1.5v13a.5.5 0 0 0 .5.5H2v-4.5A1.5 1.5 0 0 1 3.5 9h9a1.5 1.5 0 0 1 1.5 1.5V15h.5a.5.5 0 0 0 .5-.5V2.914a.5.5 0 0 0-.146-.353l-1.415-1.415A.5.5 0 0 0 13.086 1H13v4.5A1.5 1.5 0 0 1 11.5 7h-7A1.5 1.5 0 0 1 3 5.5V1H1.5a.5.5 0 0 0-.5.5m3 4a.5.5 0 0 0 .5.5h7a.5.5 0 0 0 .5-.5V1H4zM3 15h10v-4.5a.5.5 0 0 0-.5-.5h-9a.5.5 0 0 0-.5.5z"/>
                </svg>

            </button>


            <!-- Botão Compartilhar / Publicar -->
            <!-- share icon removed per request -->
            <!-- Botão Mobile Configurações (Sidebar Direita) -->
            <button @click="rightSidebar = !rightSidebar" class="lg:hidden p-2.5 bg-indigo-50 rounded-xl text-indigo-600 border border-indigo-100 shadow-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2.5" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/></svg>
            </button>
        </div>
    </header>

    <div class="flex flex-1 overflow-hidden relative">
        
        <!-- SIDEBAR ESQUERDA (COMPONENTES) -->
        <aside 
            :class="leftSidebar ? 'translate-x-0' : '-translate-x-full xl:translate-x-0'"
            class="fixed xl:relative inset-y-0 left-0 w-[280px] z-[110] border-r border-slate-200 bg-white h-full overflow-y-auto custom-scroll transition-transform duration-500 shadow-2xl xl:shadow-none">
            <div class="p-2">
                @include('painel.forms.partials._builder_sidebar_left')
            </div>
        </aside>

        <!-- CANVAS CENTRAL (PREVIEW) - ONDE O SCROLL DEVE FUNCIONAR -->
        <main class="flex-1 h-full overflow-y-auto custom-scroll bg-slate-100 relative flex flex-col items-center p-4 md:p-10 pb-32">
            
            <!-- CONTAINER DINÂMICO -->
            <div class="w-full max-w-[1100px] flex-shrink-0 transition-all duration-700 flex flex-col bg-white overflow-hidden relative border-t-[10px] border-indigo-600 shadow-2xl" 
                 :style="`border-top: 10px solid ${formSettings.bg_topo}; border-radius: ${formSettings.card_radius}; background-color: ${formSettings.bg_content};`" id="canvas-container">
                
                <div class="w-full p-6 md:p-12 lg:p-20 space-y-16 flex-1">
                    
                    <!-- CABEÇALHO EDITÁVEL DO FORMULÁRIO -->
                    <div class="text-center space-y-6 border-b border-slate-50 pb-12">
                        <div class="group relative inline-block mx-auto cursor-pointer">
                            <template x-if="formSettings.logo_url">
                                <img :src="formSettings.logo_url" class="max-h-28 mx-auto rounded-2xl shadow-xl border-4 border-white transition-all group-hover:scale-105">
                            </template>
                            <template x-if="!formSettings.logo_url">
                                <div class="w-24 h-24 bg-slate-50 rounded-[2rem] border-4 border-dashed border-slate-200 flex items-center justify-center text-slate-300 font-black text-[9px] uppercase tracking-widest px-4 text-center">Sua Logo Aqui</div>
                            </template>
                            <label class="absolute inset-0 opacity-0 group-hover:opacity-100 bg-black/60 rounded-[2rem] flex items-center justify-center transition-all text-white text-[8px] font-black uppercase">
                                <input type="file" class="hidden" @change="handleLogoUpload($event)"> Trocar Imagem
                            </label>
                        </div>
                        
                        <div class="space-y-3">
                            <input type="text" x-model="formSettings.title" 
                                   class="w-full text-center bg-transparent border-none text-[clamp(18px,2.2vw,36px)] font-black tracking-tighter focus:ring-0 text-slate-900 placeholder-slate-200" 
                                   placeholder="Nome do Formulário">
                            <textarea x-model="formSettings.description" 
                                      class="w-full text-center bg-transparent border-none text-[clamp(12px,1.1vw,16px)] font-medium opacity-50 focus:ring-0 resize-none h-auto" 
                                      placeholder="Descreva o propósito deste formulário..."></textarea>
                        </div>
                    </div>

                    <!-- LISTA DE QUESTÕES DINÂMICAS -->
                    <div class="space-y-10">
                        <template x-for="(q, index) in questions" :key="q.id">
                            <div @click.stop="activeId = q.id" 
                                 class="bg-white p-6 md:p-10 rounded-[2rem] border-2 transition-all relative group"
                                 :class="activeId === q.id ? 'border-indigo-500 shadow-xl ring-[10px] ring-indigo-50/50' : 'border-slate-100 shadow-sm'">
                                
                                <!-- TOOLBAR DE EDIÇÃO -->
                                <div x-show="activeId === q.id" class="absolute -right-2 md:-right-4 -top-6 md:-top-8 flex gap-1 z-10 bg-white p-1.5 rounded-xl border-2 border-slate-100 shadow-2xl scale-90 md:scale-100">
                                    <button @click.stop="moveUp(index)" class="p-2 hover:bg-slate-50 text-slate-400 hover:text-indigo-600 rounded-lg transition-all"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="3" d="M5 15l7-7 7 7"/></svg></button>
                                    <button @click.stop="removeQuestion(index)" class="p-2 hover:bg-rose-50 text-rose-500 rounded-lg transition-all"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="3" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button>
                                    <button @click.stop="moveDown(index)" class="p-2 hover:bg-slate-50 text-slate-400 hover:text-indigo-600 rounded-lg transition-all"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="3" d="M19 9l-7 7-7-7"/></svg></button>
                                </div>

                                <div class="space-y-6">
                                    <div class="flex items-start md:items-center gap-4 md:gap-6">
                                        <span class="w-8 h-8 md:w-10 md:h-10 rounded-xl bg-slate-900 text-white flex items-center justify-center font-black text-xs shadow-lg shrink-0" x-text="index + 1"></span>
                                        <input type="text" x-model="q.label" 
                                            class="flex-1 bg-transparent border-none text-[clamp(15px,1.4vw,20px)] font-black text-slate-800 focus:ring-0 p-0 placeholder-slate-200 normal-case" 
                                            placeholder="Título da Questão...">
                                    </div>

                                    <div class="pl-0 md:pl-16 lg:pl-16">
                                        
                                        <!-- AVALIAÇÃO -->
                                        <template x-if="q.type === 'avaliacao'">
                                            <div class="flex flex-col gap-3 py-2">
                                                <div class="flex gap-2 md:gap-3 overflow-x-auto pb-2 scrollbar-hide">
                                                    <template x-for="i in 5">
                                                        <svg class="w-8 h-8 md:w-10 md:h-10 text-amber-400 transition-all cursor-default" fill="currentColor" viewBox="0 0 20 20">
                                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                                        </svg>
                                                    </template>
                                                </div>
                                                <span class="text-[8px] font-black text-slate-300 uppercase tracking-widest italic">Visualização de Estrelas</span>
                                            </div>
                                        </template>

                                        <!-- ALTERNAR (SWITCH) -->
                                        <template x-if="q.type === 'boolean'">
                                            <div class="space-y-3">
                                                <template x-for="(opt, oIdx) in (q.options || ['Sim, eu aceito estes termos.'])" :key="oIdx">
                                                    <div class="flex items-center justify-between gap-3 p-3 bg-slate-50 rounded-xl border border-slate-100">
                                                        <div class="flex items-center gap-4">
                                                            <div @click.stop="q._active = q._active || []; q._active[oIdx] = !q._active[oIdx]" 
                                                                 :class="q._active && q._active[oIdx] ? 'bg-indigo-600' : 'bg-slate-300'" 
                                                                 class="w-12 h-6 rounded-full relative flex items-center px-1 shadow-inner transition-colors cursor-pointer">
                                                                <div :class="q._active && q._active[oIdx] ? 'translate-x-6' : 'translate-x-0'" class="w-4 h-4 bg-white rounded-full shadow-md transform transition-transform"></div>
                                                            </div>
                                                            <input type="text" x-model="q.options[oIdx]" class="bg-transparent border-none text-sm font-bold text-slate-800 focus:ring-0" />
                                                        </div>
                                                        <button @click="q.options.splice(oIdx,1)" class="text-rose-400 p-2 hover:bg-rose-50 rounded-lg">×</button>
                                                    </div>
                                                </template>

                                                <div class="flex">
                                                    <button @click="q.options = q.options || []; q.options.push('Nova Opção')" class="text-[8px] font-black uppercase tracking-widest text-indigo-600 bg-indigo-50 px-5 py-2 rounded-xl hover:bg-indigo-600 hover:text-white transition-all shadow-sm">+ Adicionar Opção</button>
                                                </div>
                                            </div>
                                        </template>

                                        <!-- SELEÇÕES -->
                                        <template x-if="['radio', 'checkbox', 'dropdown', 'selecao_multipla', 'ranking'].includes(q.type)">
                                            <div class="space-y-3">
                                                <template x-for="(opt, oIdx) in q.options" :key="oIdx">
                                                    <div class="flex items-center gap-3 group/opt">
                                                        <div class="w-4 h-4 rounded-full border-2 border-slate-200 shrink-0"></div>
                                                        <input type="text" x-model="q.options[oIdx]" 
                                                               class="flex-1 bg-slate-50 border-none rounded-xl py-2 px-5 text-sm font-bold text-slate-700 focus:ring-2 focus:ring-indigo-500 shadow-sm transition-all hover:bg-white">
                                                        <button @click="q.options.splice(oIdx, 1)" class="text-rose-400 opacity-0 group-hover/opt:opacity-100 p-2 hover:bg-rose-50 rounded-lg transition-all">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="3" d="M6 18L18 6M6 6l12 12"/></svg>
                                                        </button>
                                                    </div>
                                                </template>
                                                <button @click="q.options.push('Nova Opção')" class="text-[8px] font-black uppercase tracking-widest text-indigo-600 bg-indigo-50 px-5 py-2 rounded-xl hover:bg-indigo-600 hover:text-white transition-all shadow-sm">+ Adicionar Opção</button>
                                            </div>
                                        </template>

                                        <!-- ESCOLHA COM IMAGEM -->
                                        <template x-if="q.type === 'escolha_imagem'">
                                            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
                                                <template x-for="(opt, oIdx) in q.options" :key="oIdx">
                                                    <div class="relative aspect-square rounded-[2rem] border-4 border-slate-100 bg-slate-50 overflow-hidden group/img transition-all hover:border-indigo-400 shadow-md">
                                                        <template x-if="opt.url"><img :src="opt.url" class="absolute inset-0 w-full h-full object-cover"></template>
                                                        <div class="absolute inset-0 bg-black/50 opacity-0 group-hover/img:opacity-100 flex flex-col items-center justify-center gap-2 transition-all">
                                                            <label class="cursor-pointer bg-white px-3 py-1.5 rounded-lg text-[8px] font-black uppercase text-slate-900 shadow-2xl active:scale-90">
                                                                <input type="file" class="hidden" @change="handleOptionImage($event, q.id, oIdx)"> Upload
                                                            </label>
                                                            <button @click="q.options.splice(oIdx, 1)" class="text-white bg-rose-500 p-1.5 rounded-lg shadow-lg hover:rotate-12 transition-all">×</button>
                                                        </div>
                                                        <input type="text" x-model="opt.label" 
                                                               class="absolute bottom-2 left-2 right-2 bg-white/95 border-none rounded-xl text-[9px] font-bold text-center py-1.5 shadow-xl focus:ring-0">
                                                    </div>
                                                </template>
                                                <button @click="q.options.push({label: 'Escolha', url: ''})" 
                                                        class="border-4 border-dashed border-slate-200 rounded-[2rem] aspect-square flex items-center justify-center text-slate-300 hover:text-indigo-500 hover:border-indigo-400 transition-all text-2xl font-black shadow-inner">+</button>
                                            </div>
                                        </template>

                                        <!-- MATRIZ DE OPÇÕES -->
                                        <template x-if="q.type === 'matriz'">
                                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-8 p-4 md:p-8 border-4 border-slate-50 rounded-[2rem] bg-slate-50/30">
                                                <div class="space-y-4 min-w-0">
                                                    <div class="flex items-center gap-2 px-2">
                                                        <div class="w-1.5 h-4 bg-indigo-400 rounded-full"></div>
                                                        <span class="text-[8px] font-black uppercase text-slate-400 tracking-widest">Perguntas (Linhas)</span>
                                                    </div>
                                                    <template x-for="(row, rIdx) in q.rows" :key="rIdx">
                                                        <div class="flex items-center gap-2 min-w-0 overflow-hidden">
                                                            <input type="text" x-model="q.rows[rIdx]" 
                                                                class="flex-1 min-w-0 bg-white border-none rounded-xl px-4 py-2 text-xs font-bold shadow-sm focus:ring-2 focus:ring-indigo-400">
                                                            <button @click="q.rows.splice(rIdx, 1)" class="text-rose-300 hover:text-rose-500 transition-colors">×</button>
                                                        </div>
                                                    </template>
                                                    <button @click="q.rows.push('Nova Linha')" class="text-[8px] font-black text-indigo-500 uppercase tracking-widest">+ Linha</button>
                                                </div>
                                                <div class="space-y-4 min-w-0">
                                                    <div class="flex items-center gap-2 px-2">
                                                        <div class="w-1.5 h-4 bg-indigo-400 rounded-full"></div>
                                                        <span class="text-[8px] font-black uppercase text-slate-400 tracking-widest">Opções (Colunas)</span>
                                                    </div>
                                                    <template x-for="(col, cIdx) in q.columns" :key="cIdx">
                                                        <div class="flex items-center gap-2 min-w-0 overflow-hidden">
                                                            <input type="text" x-model="q.columns[cIdx]" 
                                                                class="flex-1 min-w-0 bg-white border-none rounded-xl px-4 py-2 text-xs font-bold shadow-sm focus:ring-2 focus:ring-indigo-400">
                                                            <button @click="q.columns.splice(cIdx, 1)" class="text-rose-300 hover:text-rose-500 transition-colors">×</button>
                                                        </div>
                                                    </template>
                                                    <button @click="q.columns.push('Nova Opção')" class="text-[8px] font-black text-indigo-500 uppercase tracking-widest">+ Coluna</button>
                                                </div>
                                            </div>
                                        </template>


                                        <!-- TABELA DINÂMICA -->
                                        <template x-if="q.type === 'tabela'">
                                            <div class="border-2 border-slate-100 rounded-2xl overflow-x-auto bg-white shadow-xl scrollbar-custom">
                                                <table class="min-w-full text-[11px]">
                                                    <thead class="bg-slate-50 border-b-2 border-slate-100">
                                                        <tr>
                                                            <template x-for="(col, cIdx) in q.columns" :key="cIdx">
                                                                <th class="p-4 border-r border-slate-100 last:border-0 relative group/th">
                                                                    <div class="flex items-center gap-2">
                                                                        <input type="text" x-model="q.columns[cIdx]" class="w-full bg-transparent border-none p-0 font-black text-indigo-600 focus:ring-0 uppercase text-[9px] tracking-widest">
                                                                        <button @click="q.columns.splice(cIdx, 1)" class="text-rose-400 opacity-0 group-hover/th:opacity-100 transition-opacity">×</button>
                                                                    </div>
                                                                </th>
                                                            </template>
                                                            <th class="w-14 bg-indigo-50 text-center"><button @click="q.columns.push('Título')" class="font-black text-indigo-600 hover:scale-125 transition-transform text-lg">+</button></th>
                                                        </tr>
                                                    </thead>
                                                    <tbody><tr class="h-16 bg-slate-50/20"><td :colspan="q.columns.length + 1" class="text-center text-slate-300 italic text-[10px] font-bold uppercase tracking-[0.2em] opacity-40 px-10">Preview de Tabela Dinâmica.</td></tr></tbody>
                                                </table>
                                            </div>
                                        </template>

                                        <!-- MÍDIA E TEXTO (LOGO/IMAGEM) -->
                                        <template x-if="['logo', 'imagem'].includes(q.type)">
                                            <div class="flex flex-col items-center gap-6 p-8 md:p-12 border-4 border-dashed border-slate-100 rounded-[3rem] bg-slate-50/40 relative group/block">
                                                <template x-if="q.url"><img :src="q.url" class="max-h-[400px] rounded-xl shadow-2xl border-4 border-white transition-all group-hover/block:scale-[1.02]"></template>
                                                <label class="cursor-pointer bg-slate-900 text-white px-8 py-3 rounded-xl text-[9px] font-black uppercase tracking-widest shadow-2xl hover:bg-indigo-600 transition-all active:scale-95">
                                                    <input type="file" class="hidden" @change="handleFileComponent($event, q.id)"> Carregar Imagem
                                                </label>
                                                <div x-show="!q.url" class="text-slate-300 font-bold uppercase tracking-widest text-[8px]">Aguardando seleção...</div>
                                            </div>
                                        </template>

                                        <!-- VÍDEO -->
                                        <template x-if="q.type === 'video'">
                                            <div class="space-y-4 p-6 bg-slate-900 rounded-[2rem] shadow-2xl">
                                                <div class="flex items-center gap-3 mb-2">
                                                    <div class="w-2 h-2 bg-rose-500 rounded-full animate-pulse"></div>
                                                    <label class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Preview de Vídeo (Link Externo)</label>
                                                </div>
                                                <input type="text" x-model="q.video_url" 
                                                       class="w-full bg-slate-800 border-none rounded-xl p-4 text-white font-bold text-xs focus:ring-2 focus:ring-indigo-500 transition-all shadow-inner" 
                                                       placeholder="Link do vídeo...">
                                                <div class="aspect-video bg-slate-800 rounded-xl flex items-center justify-center border-2 border-slate-700 border-dashed">
                                                     <svg class="w-10 h-10 text-slate-700" fill="currentColor" viewBox="0 0 20 20"><path d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z"/></svg>
                                                </div>
                                            </div>
                                        </template>

                                        <!-- PARÁGRAFO -->
                                        <template x-if="q.type === 'paragrafo'">
                                            <textarea x-model="q.content" 
                                                      class="w-full bg-slate-50 border-2 border-slate-100 rounded-[1.5rem] p-6 text-[14px] font-medium text-slate-600 focus:ring-2 focus:ring-indigo-100 transition-all min-h-[160px] shadow-inner" 
                                                      placeholder="Digite seu conteúdo informativo aqui..."></textarea>
                                        </template>

                                        <!-- ESCALA E OPINIÃO -->
                                        <template x-if="['escala', 'escala_opiniao'].includes(q.type)">
                                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 p-5 bg-amber-50 rounded-[1.5rem] border-2 border-amber-100/50">
                                                <div>
                                                    <label class="label-senior !text-[8px]">Rótulo Mínimo</label>
                                                    <input type="text" x-model="q.min_label" class="input-senior !h-10 !text-xs" placeholder="Ex: Péssimo">
                                                </div>
                                                <div>
                                                    <label class="label-senior !text-[8px]">Rótulo Máximo</label>
                                                    <input type="text" x-model="q.max_label" class="input-senior !h-10 !text-xs" placeholder="Ex: Excelente">
                                                </div>
                                            </div>
                                        </template>

                                        <!-- FALLBACK PARA CAMPOS DE INPUT -->
                                        <template x-if="['texto_curto', 'texto_longo', 'email', 'telefone', 'nome', 'url', 'data', 'horario', 'data_hora', 'periodo', 'endereco', 'upload', 'assinatura', 'captcha'].includes(q.type)">
                                            <div class="w-full py-8 border-b-2 border-slate-50 text-slate-300 text-sm italic font-bold tracking-tight px-2">
                                                <div class="flex items-center gap-3">
                                                    <div class="w-2 h-2 bg-slate-200 rounded-full"></div>
                                                    <span>Preview do Campo: <span x-text="q.type.replace('_', ' ')" class="uppercase font-black not-italic text-slate-400"></span></span>
                                                </div>
                                            </div>
                                        </template>

                                        <!-- DIVISOR -->
                                        <template x-if="q.type === 'divisor'">
                                            <div class="py-6"><div class="h-1 bg-slate-100 w-full rounded-full shadow-inner"></div></div>
                                        </template>

                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>

                    <!-- BOTÃO DE ENVIO PREVIEW FINAL (Conectado à Sidebar Direita) -->
                    <div class="pt-24 pb-12 flex flex-col items-center gap-6 border-t-2 border-slate-50">
                        <button 
                            :style="`background-color: ${formSettings.btn_bg}; color: ${formSettings.btn_text_color}; border-radius: ${formSettings.card_radius};`" 
                            :class="formSettings.btn_size"
                            class="py-8 px-16 text-center font-black text-xs md:text-sm uppercase tracking-[0.4em] shadow-2xl hover:brightness-110 active:scale-95 transition-all flex items-center justify-center"
                            x-text="formSettings.btn_text">
                        </button>
                        <p class="text-[8px] font-black text-slate-300 uppercase tracking-[0.4em]">Preview Final do Fluxo</p>
                    </div>

                </div>
            </div>
        </main>

        <!-- SIDEBAR DIREITA (CONFIGURAÇÕES GERAIS) -->
        <aside 
            :class="rightSidebar ? 'translate-x-0' : 'translate-x-full lg:translate-x-0'"
            class="fixed lg:relative inset-y-0 right-0 w-[300px] md:w-[340px] z-[110] border-l border-slate-200 bg-white h-full overflow-y-auto custom-scroll transition-transform duration-500 shadow-2xl lg:shadow-none">
            <div class="p-2">
                @include('painel.forms.partials._builder_sidebar_right', ['canUseWhatsapp' => $canUseWhatsapp])
            </div>
        </aside>

        <!-- BACKDROP MOBILE (OVERLAY) -->
        <div x-show="leftSidebar || rightSidebar" 
             @click="leftSidebar = false; rightSidebar = false" 
             class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-[100] lg:hidden" 
             x-transition:enter="transition opacity-0" 
             x-transition:enter-start="opacity-0" 
             x-transition:enter-end="opacity-100" 
             x-transition:leave="transition opacity-100" 
             x-transition:leave-start="opacity-100" 
             x-transition:leave-end="opacity-0"></div>

    </div>

    <div x-show="openShareModal" class="fixed inset-0 z-[60] flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm" x-cloak x-transition>
        <div @click.away="openShareModal = false" class="bg-white rounded-3xl max-w-lg w-full p-8 shadow-2xl">
            <div class="text-center mb-6">
                <div class="w-16 h-16 bg-green-100 text-green-600 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl">🎉</div>
                <h3 class="text-2xl font-bold text-gray-900">Formulário Público!</h3>
                <p class="text-gray-500">O formulário foi publicado. Use o link abaixo para compartilhar.</p>
            </div>

            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Link Público</label>
                    <div class="flex">
                        <input type="text" readonly :value="shareLink" class="flex-1 bg-gray-50 border border-gray-200 rounded-l-xl px-4 py-3 text-sm outline-none">
                        <button @click="copy(shareLink)" class="{{ config('theme.primary_color') }} text-white px-4 rounded-r-xl hover:bg-blue-700">Copiar</button>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Código de Incorporação (iFrame)</label>
                    <textarea readonly class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-xs h-24 outline-none" x-text="iframeCode"></textarea>
                    <button @click="copy(iframeCode)" class="w-full mt-2 py-2 text-sm font-semibold text-blue-600 border border-blue-600 rounded-xl hover:bg-blue-50">Copiar Código</button>
                </div>
            </div>

            <button @click="openShareModal = false;" class="w-full mt-8 py-4 bg-gray-900 text-white rounded-2xl font-bold hover:bg-gray-800 transition">Fechar</button>
        </div>
    </div>

    </div>
</div>

<script>
function formBuilder() {
    return {
        questions: @json($form->questions ?? []),
        activeId: null,
        loading: false,
        lastSaved: 'Inativo',
        leftSidebar: false,
        rightSidebar: false,
        openShareModal: false,
        shareLink: '',
        iframeCode: '',
        formId: @json($form->id),
        shareToken: @json($form->share_token),
        @php $s = $form->settings ?? []; @endphp
        formSettings: {
            title: @json($s['title'] ?? $form->title ?? 'Novo Formulário'),
            description: @json($s['description'] ?? $form->description ?? 'Descrição'),
            closed_message: @json($s['closed_message'] ?? $form->closed_message ?? 'Obrigado por responder!'),
            bg_content: @json($s['bg_content'] ?? '#ffffff'),
            bg_topo: @json($s['bg_topo'] ?? '#4f46e5'),
            btn_bg: @json($s['btn_bg'] ?? '#4f46e5'),
            btn_text: @json($s['btn_text'] ?? 'Finalizar e Enviar'),
            btn_text_color: @json($s['btn_text_color'] ?? '#ffffff'),
            btn_size: @json($s['btn_size'] ?? 'w-full md:w-auto'),
            card_radius: @json($s['card_radius'] ?? '30px'),
            card_radius_num: @json($s['card_radius_num'] ?? 30),
            notify_email: @json((bool)($s['notify_email'] ?? $form->notify_email)),
            notify_each_response: @json((bool)($s['notify_each_response'] ?? $form->notify_each_response)),
            notify_daily: @json((bool)($s['notify_daily'] ?? $form->notify_daily)),
            notify_weekly: @json((bool)($s['notify_weekly'] ?? $form->notify_weekly)),
            max_responses: @json($s['max_responses'] ?? $form->max_responses),
            end_date: @json($s['end_date'] ?? $form->end_date),
            logo_url: @json($s['logo_url'] ?? null),
            whatsapp_enabled: @json((bool)($form->whatsapp_enabled)),
            whatsapp_number: @json($form->whatsapp_number),
        },

        get currentQuestion() {
            return this.questions.find(q => q.id === this.activeId)
        },

        init() {
            if (this.questions.length === 0) {
                this.addQuestion('texto_curto', 'Qual o seu nome?');
            }
            this.formSettings.card_radius_num = parseInt(this.formSettings.card_radius);
        },

        addQuestion(type, label) {
            const id = Date.now();
            let q = { id, type, label, obrigatorio: 0, logic_parent: '', logic_value: '', placeholder: 'Digite Aqui' };

            if (['radio', 'checkbox', 'dropdown', 'selecao_multipla', 'ranking'].includes(type)) {
                q.options = ['Opção A', 'Opção B'];
            }
            if (type === 'escolha_imagem') {
                q.options = [{label: 'Opção 1', url: ''}, {label: 'Opção 2', url: ''}];
            }
            if (type === 'matriz') {
                q.rows = ['Questão 1', 'Questão 2']; 
                q.columns = ['Bom', 'Regular', 'Ruim'];
            }
            if (type === 'tabela') {
                q.columns = ['Produto', 'Qtd', 'Valor'];
            }
            if (['avaliacao', 'escala', 'escala_opiniao'].includes(type)) {
                q.min_label = 'Baixo'; q.max_label = 'Alto';
            }
            if (type === 'video') q.video_url = '';
            if (type === 'paragrafo') q.content = 'Insira aqui seu conteúdo informativo...';
            if (['logo', 'imagem'].includes(type)) q.url = '';
            if (type === 'boolean') { q.placeholder = 'Sim, eu aceito estes termos.'; q.options = ['Sim, eu aceito estes termos.']; }

            this.questions.push(q);
            this.activeId = id;
            if (window.innerWidth < 1280) this.leftSidebar = false;

            this.$nextTick(() => {
                const container = document.getElementById('canvas-container');
                container.parentElement.scrollTo({ top: container.scrollHeight, behavior: 'smooth' });
            });
        },

        handleOptionImage(event, qId, oIdx) {
            const file = event.target.files[0];
            const reader = new FileReader();
            reader.onload = (e) => {
                const q = this.questions.find(q => q.id === qId);
                if (q) q.options[oIdx].url = e.target.result;
            };
            reader.readAsDataURL(file);
        },

        handleFileComponent(event, qId) {
            const file = event.target.files[0];
            const reader = new FileReader();
            reader.onload = (e) => {
                const q = this.questions.find(q => q.id === qId);
                if (q) q.url = e.target.result;
            };
            reader.readAsDataURL(file);
        },

        handleLogoUpload(event) {
            const file = event.target.files[0];
            const reader = new FileReader();
            reader.onload = (e) => { this.formSettings.logo_url = e.target.result; };
            reader.readAsDataURL(file);
        },

        removeQuestion(index) {
            if (confirm('Excluir permanentemente?')) {
                this.questions.splice(index, 1);
                this.activeId = null;
            }
        },

        moveUp(index) { if (index > 0) [this.questions[index], this.questions[index - 1]] = [this.questions[index - 1], this.questions[index]]; },
        moveDown(index) { if (index < this.questions.length - 1) [this.questions[index], this.questions[index + 1]] = [this.questions[index + 1], this.questions[index]]; },

        readFileAsDataURL(file) {
            return new Promise((resolve, reject) => {
                try {
                    const reader = new FileReader();
                    reader.onload = e => resolve(e.target.result);
                    reader.onerror = e => reject(e);
                    reader.readAsDataURL(file);
                } catch (e) { reject(e); }
            });
        },

        async normalizeQuestions() {
            const out = [];
            for (const q of this.questions) {
                const nq = Object.assign({}, q);
                // ensure obrigatorio is numeric
                nq.obrigatorio = Number(q.obrigatorio) || 0;

                // handle single-file components (image/logo etc)
                if (q.url && (q.url instanceof File)) {
                    try { nq.url = await this.readFileAsDataURL(q.url); } catch (e) { /* ignore */ }
                }

                // normalize options (possible File objects for image choices)
                if (Array.isArray(q.options)) {
                    const opts = [];
                    for (const o of q.options) {
                        // if option is a primitive (string/number) keep as-is
                        if (o === null || typeof o === 'string' || typeof o === 'number') {
                            opts.push(o);
                            continue;
                        }

                        // otherwise treat as object (e.g. {label,url}) and clone safely
                        const no = Object.assign({}, o);
                        if (no && no.url && (no.url instanceof File)) {
                            try { no.url = await this.readFileAsDataURL(no.url); } catch (e) { /* ignore */ }
                        }
                        opts.push(no);
                    }
                    nq.options = opts;
                }

                out.push(nq);
            }
            return out;
        },

        async saveForm() {
            this.loading = true;
            try {
                const questions = await this.normalizeQuestions();

                const payload = {
                    title: this.formSettings.title,
                    description: this.formSettings.description,
                    closed_message: this.formSettings.closed_message,
                    whatsapp_enabled: this.formSettings.whatsapp_enabled,
                    whatsapp_number: this.formSettings.whatsapp_number,
                    settings: {
                        bg_content: this.formSettings.bg_content,
                        bg_topo: this.formSettings.bg_topo,
                        btn_bg: this.formSettings.btn_bg,
                        btn_text: this.formSettings.btn_text,
                        btn_text_color: this.formSettings.btn_text_color,
                        btn_size: this.formSettings.btn_size,
                        card_radius: this.formSettings.card_radius,
                        card_radius_num: this.formSettings.card_radius_num,
                        logo_url: this.formSettings.logo_url,
                        notify_email: this.formSettings.notify_email,
                        notify_each_response: this.formSettings.notify_each_response,
                        notify_daily: this.formSettings.notify_daily,
                        notify_weekly: this.formSettings.notify_weekly,
                        max_responses: this.formSettings.max_responses,
                        end_date: this.formSettings.end_date
                    },
                    questions
                };

                const response = await fetch('{{ route("forms.update", $form->id) }}', {
                    method: 'PUT',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                    body: JSON.stringify(payload)
                });

                if (response.ok) {
                    this.lastSaved = 'Sincronizado: ' + new Date().toLocaleTimeString('pt-BR');
                } else {
                    const text = await response.text();
                    console.error('Save error:', response.status, text);
                    alert('Erro no servidor.');
                }
            } catch (error) {
                console.error(error);
                alert('Sem conexão.');
            } finally {
                this.loading = false;
            }
        }
        ,
        async saveAndShare() {
            // Open modal immediately with current token (if any)
            const link = this.shareToken ? `${window.location.origin}/f/${this.shareToken}` : `${window.location.origin}/f/`;
            this.shareLink = link;
            this.iframeCode = `<iframe src='${link}' width='100%' height='600' frameborder='0'></iframe>`;
            this.openShareModal = true;

            // Save and attempt to publish in background
            try {
                await this.saveForm();
            } catch (e) { /* ignore */ }

            const published = await this.setStatus(this.formId, 'publicado', false);
            if (!published) {
                alert('Não foi possível publicar automaticamente. Tente novamente.');
            }
        }
        ,
        async share() {
            // Prepare link and open modal immediately for better UX
            const link = this.shareToken ? `${window.location.origin}/f/${this.shareToken}` : `${window.location.origin}/f/`;
            this.shareLink = link;
            this.iframeCode = `<iframe src='${link}' width='100%' height='600' frameborder='0'></iframe>`;
            this.openShareModal = true;

            // Save in background and publish if possible
            try {
                await this.saveForm();
            } catch (e) { /* ignore save errors for sharing attempt */ }

            const published = await this.setStatus(this.formId, 'publicado', false);
            if (!published) {
                alert('Não foi possível publicar automaticamente. Tente novamente.');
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
            alert('Copiado!');
        }
    }
}
</script>

<style>
    [x-cloak] { display: none !important; }
    .custom-scroll::-webkit-scrollbar { width: 6px; height: 6px; }
    .custom-scroll::-webkit-scrollbar-track { background: transparent; }
    .custom-scroll::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 20px; border: 1px solid transparent; background-clip: content-box; }
    .custom-scroll::-webkit-scrollbar-thumb:hover { background: #cbd5e1; }
    .label-senior { display: block; font-size: 9px; font-weight: 900; text-transform: uppercase; letter-spacing: 0.15em; color: #94a3b8; margin-bottom: 6px; }
    .input-senior { width: 100%; height: 44px; background: #fff; border: 3px solid #f1f5f9; border-radius: 12px; padding: 0 16px; font-size: 13px; font-weight: 700; color: #1e293b; outline: none; transition: 0.4s; }
    .input-senior:focus { border-color: #6366f1; }
    input[type="range"] { -webkit-appearance: none; height: 7px; border-radius: 10px; background: #f1f5f9; outline: none; }
    input[type="range"]::-webkit-slider-thumb { -webkit-appearance: none; appearance: none; width: 20px; height: 20px; border-radius: 50%; background: #6366f1; cursor: pointer; border: 4px solid #fff; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
    .scrollbar-hide::-webkit-scrollbar { display: none; }
</style>
@endsection