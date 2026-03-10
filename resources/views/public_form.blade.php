@php
    $s = $form->settings ?? [];
    $logo = $s['logo_url'] ?? null;
    $bgContent = $s['bg_content'] ?? '#ffffff';
    $textColor = $s['text_color'] ?? '#0f172a';
    $radius = $s['card_radius'] ?? '12px';
    $btnText = $s['btn_text'] ?? ($s['btn_text'] ?? 'Enviar');
    $bg_topo = $s['bg_topo'] ?? '#4f46e5';
    $btnBg = $s['btn_bg'] ?? '#4f46e5';
    $btnTextColor = $s['btn_text_color'] ?? '#ffffff';
    $btnAlign = $s['btn_align'] ?? 'center';
    $btnSizeClass = $s['btn_size'] ?? '';
    $titleHeader = $s['title'] ?? $form->title;
    $descHeader = $s['description'] ?? $form->description;
    $hasCaptcha = collect($form->questions)->contains('type', 'captcha');
    $hasFile = collect($form->questions)->contains(function($q){ return in_array($q['type'], ['upload','imagem','assinatura']); });
@endphp
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $form->title }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @if($hasCaptcha)
    <script src="https://www.google.com/recaptcha/enterprise.js?render=6LefjTksAAAAANk1xgFeDiG4C0XRsBghRv-RTpmn"></script>
    @endif
    <style>
        body { background-color: #f1f5f9; font-family: 'Inter', sans-serif; }
        .canvas-bg { background-color: {{ $bgContent }}; border-radius: {{ $radius }}; color: {{ $textColor }}; }
    </style>
</head>
<body class="py-10 px-2 md:px-4">
    <div class="w-full max-w-[800px] mx-auto flex-shrink-0 transition-all duration-700 flex flex-col bg-white overflow-hidden relative shadow-2xl" style="border-radius: {{ $radius }}; background-color: {{ $bgContent }}; border-top: 10px solid {{ $bg_topo }};">

        <div class="w-full p-6 md:p-12 lg:p-20 space-y-16 flex-1">
        
        <div class="text-center mb-10">
            @if($logo)
                <img src="{{ $logo }}" class="mx-auto mb-6 max-h-28 rounded-2xl shadow-lg">
            @endif
            <h1 class="text-4xl font-black tracking-tighter" style="color: {{ $textColor }}">{{ $titleHeader }}</h1>
            <p class="text-[10px] font-black uppercase tracking-[0.2em] opacity-40 mt-2">{{ $descHeader }}</p>
        </div>

        @if($errors->any())
            <div class="mb-8 p-4 bg-red-50 rounded-xl border-l-4 border-red-500 text-red-700 text-[11px] font-black uppercase tracking-widest">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('forms.public.submit', $form->share_token) }}" method="POST" id="mainForm" {{ $hasFile ? 'enctype=multipart/form-data' : '' }}>
            @csrf
            <input type="hidden" name="g-recaptcha-response" id="g-recaptcha-response">
            
            <div class="space-y-8">
                @foreach($form->questions as $q)
                    <div class="flex flex-col gap-3">
                        @if($q['type'] !== 'captcha')
                        <label class="text-[16px] font-black tracking-tight opacity-70 normal-case">
                            {{ $q['label'] }}
                        </label>

                        @endif

                        @php
                            $required = isset($q['obrigatorio']) && $q['obrigatorio'] == 1 ? 'required' : '';
                        @endphp

                        @if(in_array($q['type'], ['texto_curto','nome', 'email','cpf', 'telefone', 'url']))
                            @php
                                $inputType = 'text';
                                if($q['type'] === 'email') $inputType = 'email';
                                if($q['type'] === 'telefone') $inputType = 'tel';
                                if($q['type'] === 'cpf') $inputType = 'text';
                            @endphp
                            <input type="{{ $inputType }}" 
                                   name="{{ $q['id'] }}" 
                                   placeholder="{{ $q['placeholder'] ?? '' }}" 
                                   class="w-full h-14 px-5 bg-black/5 border-2 border-transparent rounded-2xl outline-none focus:bg-white focus:border-indigo-500 font-medium text-sm transition-all"
                                   {{ $required }}
                                   @if($q['type'] === 'telefone') inputmode="numeric" pattern="\d*" oninput="this.value = this.value.replace(/\D/g,'')" title="Apenas números" @endif
                                   @if($q['type'] === 'cpf') inputmode="numeric" pattern="\d*" oninput="this.value = this.value.replace(/\D/g,'')" title="Apenas números" @endif>

                        @elseif(in_array($q['type'], ['texto_longo','paragrafo']))
                            <textarea name="{{ $q['id'] }}" placeholder="{{ $q['placeholder'] ?? '' }}" class="w-full min-h-[120px] px-5 py-4 bg-black/5 rounded-2xl" {{ $required }}>{{ $q['content'] ?? '' }}</textarea>

                        @elseif($q['type'] == 'radio')
                            <div class="space-y-2">
                                @foreach($q['options'] as $opt)
                                    @php $label = is_array($opt) ? ($opt['label'] ?? '') : $opt; @endphp
                                    <label class="flex items-center gap-4 p-5 bg-black/5 rounded-2xl cursor-pointer hover:bg-black/10 transition">
                                        <input type="radio" name="{{ $q['id'] }}" value="{{ is_array($opt) ? ($opt['label'] ?? '') : $opt }}" class="w-5 h-5 text-indigo-600 focus:ring-0" {{ $required }}>
                                        <span class="text-sm font-bold uppercase tracking-tighter opacity-80">{{ $label }}</span>
                                    </label>
                                @endforeach
                            </div>

                        @elseif($q['type'] == 'checkbox')
                            <div class="space-y-2">
                                @foreach($q['options'] as $opt)
                                    @php $label = is_array($opt) ? ($opt['label'] ?? '') : $opt; @endphp
                                    <label class="flex items-center gap-4 p-4 bg-black/5 rounded-2xl cursor-pointer hover:bg-black/10 transition">
                                        <input type="checkbox" name="{{ $q['id'] }}[]" value="{{ is_array($opt) ? ($opt['label'] ?? '') : $opt }}" class="w-4 h-4 text-indigo-600 focus:ring-0">
                                        <span class="text-sm font-bold uppercase tracking-tighter opacity-80">{{ $label }}</span>
                                    </label>
                                @endforeach
                            </div>

                        @elseif($q['type'] == 'dropdown')
                            <select name="{{ $q['id'] }}" class="w-full h-14 px-4 bg-black/5 rounded-2xl" {{ $required }}>
                                <option value="">Selecione</option>
                                @foreach($q['options'] as $opt)
                                    <option value="{{ is_array($opt) ? ($opt['label'] ?? $opt) : $opt }}">{{ is_array($opt) ? ($opt['label'] ?? $opt) : $opt }}</option>
                                @endforeach
                            </select>

                        @elseif($q['type'] == 'escolha_imagem')
                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                                @foreach($q['options'] as $opt)
                                    @php $label = is_array($opt) ? ($opt['label'] ?? '') : $opt; @endphp
                                    @php $img = is_array($opt) ? ($opt['url'] ?? '') : ''; @endphp
                                    <label class="flex flex-col items-center gap-2 p-3 bg-black/5 rounded-2xl cursor-pointer hover:bg-black/10 transition image-option">
                                        <input type="radio" name="{{ $q['id'] }}" value="{{ $label }}" class="hidden" {{ $required }}>
                                        @if($img)
                                            <img src="{{ $img }}" class="w-full h-24 object-cover rounded-lg">
                                        @endif
                                        <span class="text-sm font-bold uppercase tracking-tighter opacity-80">{{ $label }}</span>
                                    </label>
                                @endforeach
                            </div>

                        @elseif($q['type'] == 'imagem')
                            <div class="flex flex-col items-start gap-2">
                                @if(!empty($q['url']))
                                    <img id="preview-{{ $q['id'] }}" src="{{ $q['url'] }}" class="w-full rounded-2xl mb-2">
                                @else
                                    <img id="preview-{{ $q['id'] }}" src="" class="w-full rounded-2xl mb-2 hidden">
                                @endif
                                <input type="file" name="{{ $q['id'] }}" accept="image/*" onchange="handleFileChange(this,'preview-{{ $q['id'] }}')" class="w-full">
                                <p class="text-xs text-slate-400">Tamanho máximo: 20 MB. Tipos permitidos: JPG, PNG, GIF.</p>
                            </div>

                        @elseif($q['type'] == 'video')
                            @if(!empty($q['video_url']))
                                <div class="aspect-video rounded-2xl overflow-hidden">
                                    <iframe src="{{ $q['video_url'] }}" class="w-full h-full" frameborder="0" allowfullscreen></iframe>
                                </div>
                            @endif

                        @elseif($q['type'] == 'assinatura')
                            <div class="relative group">
                                <canvas id="canvas-{{ $q['id'] }}" class="w-full h-48 bg-black/5 border-2 border-dashed border-black/10 rounded-[20px] touch-none"></canvas>
                                <input type="hidden" name="{{ $q['id'] }}" id="input-{{ $q['id'] }}" {{ $required }}>
                                <button type="button" onclick="clearSig('{{ $q['id'] }}')" class="absolute top-3 right-3 px-3 py-1.5 bg-white text-[10px] font-black uppercase text-red-500 rounded-lg shadow-sm">Limpar</button>
                                <p class="text-[9px] font-black text-slate-400 mt-2 italic uppercase text-center tracking-widest">Assine acima</p>
                            </div>

                        @elseif($q['type'] == 'upload')
                            <input type="file" name="{{ $q['id'] }}" class="w-full" {{ $required }}>

                        @elseif(in_array($q['type'], ['data','horario','data_hora','periodo']))
                            @if($q['type'] === 'horario')
                                <input type="time" name="{{ $q['id'] }}" class="w-full px-4 py-3 rounded-lg bg-white" {{ $required }}>
                            @elseif($q['type'] === 'data')
                                <input type="date" name="{{ $q['id'] }}" class="w-full px-4 py-3 rounded-lg bg-white" {{ $required }}>
                            @elseif($q['type'] === 'data_hora')
                                <input type="datetime-local" name="{{ $q['id'] }}" class="w-full px-4 py-3 rounded-lg bg-white" {{ $required }}>
                            @elseif($q['type'] === 'periodo')
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                    <input type="datetime-local" name="{{ $q['id'] }}[start]" class="px-4 py-3 rounded-lg bg-white" placeholder="Início" {{ $required }}>
                                    <input type="datetime-local" name="{{ $q['id'] }}[end]" class="px-4 py-3 rounded-lg bg-white" placeholder="Fim" {{ $required }}>
                                </div>
                            @endif

                        @elseif($q['type'] == 'avaliacao')
                            <div class="flex items-center gap-3">
                                @for($i = 1; $i <= 5; $i++)
                                    <label class="star-label cursor-pointer text-2xl" title="{{ $i }} estrelas">
                                        <input type="radio" name="{{ $q['id'] }}" value="{{ $i }}" class="hidden" {{ $required }}>
                                        <svg class="star-icon w-8 h-8 text-amber-200" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                    </label>
                                @endfor
                            </div>

                            @elseif(in_array($q['type'], ['escala', 'escala_opiniao']))
                            <div class="flex flex-col gap-4">
                                <div class="flex justify-between text-[10px] font-black uppercase opacity-40 px-1">
                                    <span>{{ $q['min_label'] ?? 'Baixo' }}</span>
                                    <span>{{ $q['max_label'] ?? 'Alto' }}</span>
                                </div>
                                <div class="flex items-center justify-between gap-2">
                                    @php $max = ($q['type'] == 'escala_opiniao') ? 10 : 5; @endphp
                                    @for($i = 1; $i <= $max; $i++)
                                        <label class="flex-1 group">
                                            <input type="radio" name="{{ $q['id'] }}" value="{{ $i }}" class="hidden peer" {{ $required }}>
                                            <div class="h-12 md:h-14 flex items-center justify-center bg-black/5 rounded-2xl border-2 border-transparent peer-checked:border-indigo-600 peer-checked:bg-indigo-50 peer-checked:text-indigo-600 font-black transition-all cursor-pointer hover:bg-black/10">
                                                {{ $i }}
                                            </div>
                                        </label>
                                    @endfor
                                </div>
                            </div>

                        @elseif($q['type'] == 'matriz')
                            <div class="space-y-4">
                                @foreach($q['rows'] as $rIdx => $row)
                                    <div>
                                        <div class="text-sm font-bold mb-2">{{ $row }}</div>
                                        <div class="flex gap-2">
                                            @foreach($q['columns'] as $cIdx => $col)
                                                <label class="flex-1 p-3 bg-black/5 rounded-2xl text-center cursor-pointer matrix-option" data-matrix-q="{{ $q['id'] }}" data-matrix-row="{{ $rIdx }}">
                                                    <input type="radio" name="{{ $q['id'] }}[{{ $rIdx }}]" value="{{ $col }}" class="hidden" {{ $required }}>
                                                    <div class="text-sm font-bold">{{ $col }}</div>
                                                </label>
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                        @elseif($q['type'] == 'tabela')
                            <div class="overflow-x-auto bg-black/5 p-4 rounded-2xl">
                                <div class="dynamic-table" data-qid="{{ $q['id'] }}">
                                    <div class="table-rows space-y-3" id="table-rows-{{ $q['id'] }}">
                                        <div class="table-row grid gap-3 items-start" style="grid-template-columns: repeat({{ max(1, count($q['columns'])) }}, minmax(0,1fr)) auto;">
                                            @foreach($q['columns'] as $cIdx => $col)
                                                <div>
                                                    <div class="text-[10px] font-black uppercase mb-2">{{ $col }}</div>
                                                    <input type="text" name="{{ $q['id'] }}[rows][0][{{ $col }}]" data-col="{{ $col }}" class="w-full px-4 py-3 rounded-lg bg-white table-input" {{ $required }}>
                                                </div>
                                            @endforeach
                                            <div class="flex items-center">
                                                <button type="button" class="remove-row hidden px-3 py-2 text-sm bg-rose-500 text-white rounded-lg">×</button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex gap-3 mt-3">
                                        <button type="button" class="add-row px-4 py-2 bg-indigo-600 text-white rounded-xl font-black text-xs" data-qid="{{ $q['id'] }}">+ Adicionar Linha</button>
                                    </div>
                                </div>
                            </div>

                        @elseif($q['type'] == 'ranking')
                            <div class="space-y-3">
                                @php $n = count($q['options'] ?? []); @endphp
                                @foreach($q['options'] as $idx => $opt)
                                    @php $label = is_array($opt) ? ($opt['label'] ?? '') : $opt; @endphp
                                    <div class="flex items-center gap-3 p-3 bg-black/5 rounded-2xl">
                                        <div class="flex-1 font-bold">{{ $label }}</div>
                                        <div>
                                            <select name="{{ $q['id'] }}[ranks][]" class="px-3 py-2 rounded-lg bg-white">
                                                <option value="">Posição</option>
                                                @for($r=1;$r<=$n;$r++)
                                                    <option value="{{ $r }}">{{ $r }}</option>
                                                @endfor
                                            </select>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                        @elseif($q['type'] == 'endereco')
                            <div class="grid grid-cols-1 gap-3">
                                <input type="text" name="{{ $q['id'] }}[street]" placeholder="Rua, Logradouro" class="w-full px-4 py-3 rounded-lg bg-white" {{ $required }}>
                                <div class="grid grid-cols-2 gap-3">
                                    <input type="text" name="{{ $q['id'] }}[number]" placeholder="Número" class="px-4 py-3 rounded-lg bg-white" {{ $required }}>
                                    <input type="text" name="{{ $q['id'] }}[neighborhood]" placeholder="Bairro" class="px-4 py-3 rounded-lg bg-white">
                                </div>
                                <div class="grid grid-cols-3 gap-3">
                                    <input type="text" name="{{ $q['id'] }}[city]" placeholder="Cidade" class="px-4 py-3 rounded-lg bg-white" {{ $required }}>
                                    <input type="text" name="{{ $q['id'] }}[state]" placeholder="Estado" class="px-4 py-3 rounded-lg bg-white">
                                    <input type="text" name="{{ $q['id'] }}[zip]" placeholder="CEP" class="px-4 py-3 rounded-lg bg-white">
                                </div>
                                <input type="text" name="{{ $q['id'] }}[country]" placeholder="País" class="w-full px-4 py-3 rounded-lg bg-white">
                            </div>

                        @elseif($q['type'] == 'captcha')
                            <div class="p-4 bg-indigo-50 border border-indigo-100 rounded-2xl flex items-center gap-3">
                                <div class="w-6 h-6 bg-indigo-500 rounded flex items-center justify-center shadow-lg">
                                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="4" d="M5 13l4 4L19 7"/></svg>
                                </div>
                                <span class="text-[10px] font-black uppercase text-indigo-700 tracking-wider">Verificação de Segurança Ativa</span>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>

            <div class="mt-14 flex justify-{{ $btnAlign }}">
                <button type="submit" 
                        id="btnSubmit"
                        style="background-color: {{ $btnBg }}; color: {{ $btnTextColor }};" 
                        class="px-16 py-5 {{ $btnSizeClass }} font-black text-[12px] uppercase tracking-[0.3em] rounded-2xl shadow-2xl hover:opacity-90 active:translate-y-1 border-b-4 border-black/20 transition-all">
                    {{ $btnText }}
                </button>
            </div>
        </form>
        </div>
    </div>

    <div class="w-full max-w-[800px] mx-auto mt-8 p-6 bg-gradient-to-r from-indigo-50 to-white rounded-2xl border border-indigo-100 shadow-sm">
            <div class="flex flex-col items-start gap-4">
                <div>
                    <h3 class="text-lg font-extrabold text-slate-900">Crie formulários incríveis</h3>
                    <p class="text-sm text-slate-500 mt-2">Umform é gratuito — rápido, fácil e profissional. Comece a coletar respostas hoje mesmo.</p>
                </div>
                <div class="w-full">
                    <a href="https://linguai.com.br/register"
                    target="_blank"
                    rel="noopener"
                    class="inline-block w-full text-center mt-2 px-6 py-3 text-white font-black rounded-2xl shadow-lg hover:brightness-105 transition"
                    style="background-color: {{ config('theme.primary_color') }}">
                        Criar meu formulário
                    </a>
                </div>
            </div>
        </div>
    <p class="text-center mt-12 text-[10px] font-black uppercase tracking-[0.5em] text-slate-400">Umform</p>

    <script>
        document.querySelectorAll('canvas').forEach(canvas => {
            const id = canvas.id.split('-')[1];
            const ctx = canvas.getContext('2d');
            let drawing = false;
            canvas.width = canvas.offsetWidth;
            canvas.height = canvas.offsetHeight;
            const pos = (e) => {
                const r = canvas.getBoundingClientRect();
                const x = (e.clientX || (e.touches && e.touches[0].clientX)) - r.left;
                const y = (e.clientY || (e.touches && e.touches[0].clientY)) - r.top;
                return { x, y };
            };
            const start = (e) => { drawing = true; ctx.beginPath(); const p = pos(e); ctx.moveTo(p.x, p.y); };
            const move = (e) => { if(!drawing) return; if(e.touches) e.preventDefault(); const p = pos(e); ctx.lineTo(p.x, p.y); ctx.lineWidth = 3; ctx.lineCap = 'round'; ctx.strokeStyle = '#000'; ctx.stroke(); };
            const stop = () => { if(!drawing) return; drawing = false; document.getElementById('input-'+id).value = canvas.toDataURL(); };
            canvas.addEventListener('mousedown', start); canvas.addEventListener('mousemove', move); window.addEventListener('mouseup', stop);
            canvas.addEventListener('touchstart', start); canvas.addEventListener('touchmove', move); canvas.addEventListener('touchend', stop);
        });

        function clearSig(id) {
            const c = document.getElementById('canvas-'+id);
            c.getContext('2d').clearRect(0,0,c.width,c.height);
            document.getElementById('input-'+id).value = '';
        }

        function handleFileChange(input, previewId){
            const file = input.files && input.files[0];
            if(!file) return;
            const max = 20 * 1024 * 1024; // 20 MB
            if(file.size > max){
                alert('Arquivo muito grande. Tamanho máximo 20 MB.');
                input.value = '';
                return;
            }
            const preview = document.getElementById(previewId);
            if(preview){
                preview.src = URL.createObjectURL(file);
                preview.classList.remove('hidden');
            }
        }

        // Star rating interactions: visual fill and set radio value
        (function initStars(){
            function refreshStarsForName(name){
                const inputs = Array.from(document.querySelectorAll('input[type="radio"][name="'+CSS.escape(name)+'"]'));
                if(!inputs.length) return;
                const checked = inputs.find(i => i.checked);
                inputs.forEach(i => {
                    const label = i.closest('label') || i.parentElement;
                    const icon = label ? label.querySelector('.star-icon') : null;
                    if(!icon) return;
                    if(checked && Number(i.value) <= Number(checked.value)){
                        icon.classList.remove('text-amber-200'); icon.classList.add('text-amber-400');
                    } else {
                        icon.classList.remove('text-amber-400'); icon.classList.add('text-amber-200');
                    }
                });
            }

            document.querySelectorAll('label.star-label').forEach(label => {
                label.style.cursor = 'pointer';
                label.addEventListener('click', (e) => {
                    const input = label.querySelector('input[type="radio"]');
                    if(!input) return;
                    input.checked = true;
                    // refresh all labels for this radio group name
                    refreshStarsForName(input.name);
                });
            });

            // initialize visuals from any pre-checked radios
            document.querySelectorAll('input[type="radio"]').forEach(i => {
                if(i.checked) refreshStarsForName(i.name);
            });
        })();

        // Image choice interactions: clicking an image-option selects its radio and highlights it
        (function initImageChoices(){
            document.querySelectorAll('.image-option').forEach(label => {
                label.addEventListener('click', (e) => {
                    const input = label.querySelector('input[type="radio"]');
                    if (!input) return;
                    input.checked = true;
                    // remove selected class from siblings in same group
                    const name = input.name;
                    document.querySelectorAll('input[type="radio"][name="'+CSS.escape(name)+'"]').forEach(i => {
                        const l = i.closest('.image-option');
                        if (l) l.classList.remove('ring-4','ring-indigo-400','border-indigo-600');
                    });
                    label.classList.add('ring-4','ring-indigo-400','border-indigo-600');
                });
            });

            // initialize visuals based on pre-checked radios
            document.querySelectorAll('input[type="radio"]').forEach(i => {
                if (i.checked) {
                    const l = i.closest('.image-option');
                    if (l) l.classList.add('ring-4','ring-indigo-400','border-indigo-600');
                }
            });
        })();

        // Matrix interactions: clicking a matrix cell selects radio and highlights the chosen cell per row
        (function initMatrixChoices(){
            document.querySelectorAll('.matrix-option').forEach(label => {
                label.addEventListener('click', (e) => {
                    const input = label.querySelector('input[type="radio"]');
                    if (!input) return;
                    input.checked = true;
                    const name = input.name;
                    // remove selected class from siblings in same row
                    document.querySelectorAll('input[type="radio"][name="'+CSS.escape(name)+'"]').forEach(i => {
                        const l = i.closest('.matrix-option');
                        if (l) l.classList.remove('ring-4','ring-indigo-400','border-indigo-600');
                    });
                    label.classList.add('ring-4','ring-indigo-400','border-indigo-600');
                });
            });

            // initialize visuals based on pre-checked radios
            document.querySelectorAll('input[type="radio"]').forEach(i => {
                if (i.checked) {
                    const l = i.closest('.matrix-option');
                    if (l) l.classList.add('ring-4','ring-indigo-400','border-indigo-600');
                }
            });
        })();

        // Dynamic table rows: add/remove rows for each tabela question
        (function initDynamicTables(){
            function reindexRows(container, qid){
                const rows = container.querySelectorAll('.table-row');
                rows.forEach((row, idx) => {
                    row.querySelectorAll('.table-input').forEach(input => {
                        const col = input.getAttribute('data-col') || input.getAttribute('name').split('].[').pop() || '';
                        // reconstruct name: qid[rows][idx][col]
                        const parts = input.name.match(/^(.*)\[rows\]\[\d+\]\[(.*)\]$/);
                        if (parts) {
                            input.name = parts[1] + '[rows]['+idx+']['+parts[2]+']';
                        }
                    });
                });
            }

            document.querySelectorAll('.add-row').forEach(btn => {
                btn.addEventListener('click', (e) => {
                    const qid = btn.getAttribute('data-qid');
                    const container = document.getElementById('table-rows-'+qid);
                    if (!container) return;
                    const rowCount = container.querySelectorAll('.table-row').length;
                    const firstRow = container.querySelector('.table-row');
                    const newRow = firstRow.cloneNode(true);
                    // clear inputs and set new names
                    newRow.querySelectorAll('input.table-input').forEach(input => {
                        // extract column key from the existing name
                        const m = input.name.match(/\[(\w+)\]$/);
                        let col = '';
                        if (m) col = m[1];
                        input.value = '';
                        input.name = qid + '[rows]['+rowCount+']['+col+']';
                    });
                    // show remove button
                    const rem = newRow.querySelector('.remove-row');
                    if (rem) rem.classList.remove('hidden');
                    // attach remove handler
                    newRow.querySelectorAll('.remove-row').forEach(rbtn => {
                        rbtn.addEventListener('click', (ev) => {
                            rbtn.closest('.table-row').remove();
                            reindexRows(container, qid);
                        });
                    });
                    container.appendChild(newRow);
                });
            });

            // initial remove handlers
            document.querySelectorAll('.remove-row').forEach(rbtn => {
                rbtn.addEventListener('click', (ev) => {
                    const row = rbtn.closest('.table-row');
                    if (!row) return;
                    const container = row.parentElement;
                    row.remove();
                    const qid = container.closest('.dynamic-table').getAttribute('data-qid');
                    reindexRows(container, qid);
                });
            });
        })();

        document.getElementById('mainForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const form = this;

            // client-side file size validation (20 MB)
            const maxSize = 20 * 1024 * 1024;
            const fileInputs = form.querySelectorAll('input[type="file"]');
            for(const fi of fileInputs){
                if(fi.files && fi.files[0]){
                    if(fi.files[0].size > maxSize){
                        alert('O arquivo "'+ (fi.files[0].name || '') +'" excede o tamanho máximo de 20 MB.');
                        return;
                    }
                }
            }

            @if($hasCaptcha)
            grecaptcha.enterprise.ready(async () => {
                const token = await grecaptcha.enterprise.execute('6LefjTksAAAAANk1xgFeDiG4C0XRsBghRv-RTpmn', {action: 'submit'});
                document.getElementById('g-recaptcha-response').value = token;
                form.submit();
            });
            @else
            form.submit();
            @endif
        });
    </script> 
</body>
</html>