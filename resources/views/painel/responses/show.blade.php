@php
    $form = $response->form;
    $settings = $form->settings ?? [];
    $style = $settings['style'] ?? ($form->questions[0]['style'] ?? []);
    $bgContent = $style['bg_content'] ?? '#ffffff';
    $textColor = $style['text_color'] ?? '#0f172a';
    $radius = $style['card_radius'] ?? '12px';
    $title = $form->title ?? ($form->questions[0]['label'] ?? 'Formulário');
    $description = $form->description ?? ($form->questions[1]['label'] ?? '');
@endphp
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resposta #{{ $response->id }} - {{ $form->title }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { background-color: #f8fafc; font-family: 'Inter', sans-serif; }
        .canvas-bg { background-color: {{ $bgContent }}; border-radius: {{ $radius }}; color: {{ $textColor }}; }
    </style>
</head>
<body class="py-10 px-2 md:px-4">
    <div class="max-w-xl mx-auto mb-8 flex justify-between items-center px-4 md:px-0">
        <a href="{{ route('forms.responses', $form->id) }}" class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 hover:text-indigo-600 transition flex items-center gap-2">
            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="3" d="M15 19l-7-7 7-7"/></svg>
            Voltar
        </a>
        <a href="{{ route('responses.pdf', $response->id) }}" class="bg-indigo-600 text-white px-6 py-2.5 rounded-xl text-[10px] font-black uppercase tracking-widest shadow-xl shadow-indigo-100 hover:scale-105 transition" style="background-color: {{ config('theme.primary_color') }};">Baixar PDF</a>
    </div>

    <div class="max-w-xl mx-auto canvas-bg shadow-2xl p-6 md:p-12 border border-black/5">
        
            <div class="text-center mb-12">
            <h1 class="text-4xl font-black tracking-tighter" style="color: {{ $textColor }}">{{ $title }}</h1>
            <p class="text-[10px] font-black uppercase tracking-[0.2em] opacity-40 mt-3">{{ $description }}</p>
            <div class="mt-6 py-1.5 px-4 bg-black/5 inline-block rounded-full text-[9px] font-black uppercase tracking-widest opacity-60">
                Recebido em {{ $response->created_at->format('d/m/Y H:i') }}
            </div>
        </div>

        <div class="space-y-10">
            @php
                $start = 0;
                if(isset($form->questions[0]['type']) && in_array($form->questions[0]['type'], ['header_title','header_desc'])) { $start = 1; }
                if(isset($form->questions[1]['type']) && in_array($form->questions[1]['type'], ['header_title','header_desc'])) { $start = 2; }
            @endphp
            @foreach(array_slice($form->questions, $start) as $q)
                @if($q['type'] == 'captcha') @continue @endif

                    @php $val = $response->answers[$q['id']] ?? null; $type = $q['type'] ?? ''; @endphp

                    <div class="flex flex-col gap-3">
                        <label class="text-[11px] font-black uppercase tracking-widest opacity-40">{{ $q['label'] }}</label>

                        <div class="p-6 bg-black/5 rounded-2xl border border-black/5">

                            {{-- Short text / email / phone / url --}}
                            @if(in_array($type, ['texto_curto','email','telefone','url','nome']))
                                <input class="w-full h-14 px-5 bg-white border rounded-2xl" value="{{ $val ?? '' }}" disabled>

                            {{-- Long text --}}
                            @elseif(in_array($type, ['texto_longo','paragrafo']))
                                <textarea class="w-full min-h-[120px] px-5 py-4 bg-white rounded-2xl" disabled>{{ $val ?? '' }}</textarea>

                            {{-- Radio / Dropdown / Checkbox --}}
                            @elseif(in_array($type, ['radio','dropdown','checkbox']))
                                <div class="space-y-2">
                                    @foreach($q['options'] as $opt)
                                        @php $optLabel = is_array($opt) ? ($opt['label'] ?? '') : $opt; @endphp
                                        @if($type === 'checkbox')
                                            <label class="flex items-center gap-4 p-4 bg-white rounded-2xl">
                                                <input type="checkbox" class="w-4 h-4" disabled {{ is_array($val) && in_array($optLabel, $val) ? 'checked' : '' }}>
                                                <span class="text-sm font-bold">{{ $optLabel }}</span>
                                            </label>
                                        @else
                                            <label class="flex items-center gap-4 p-5 bg-white rounded-2xl">
                                                <input type="radio" class="w-5 h-5" disabled {{ (string)$val === (string)$optLabel ? 'checked' : '' }}>
                                                <span class="text-sm font-bold">{{ $optLabel }}</span>
                                            </label>
                                        @endif
                                    @endforeach
                                </div>

                            {{-- Image choice --}}
                            @elseif($type === 'escolha_imagem')
                                <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                                    @foreach($q['options'] as $opt)
                                        @php $optLabel = is_array($opt) ? ($opt['label'] ?? '') : $opt; $optImg = is_array($opt) ? ($opt['url'] ?? '') : ''; @endphp
                                        <div class="flex flex-col items-center gap-2 p-3 rounded-2xl bg-white {{ ($val === $optLabel) ? 'ring-4 ring-indigo-400 border-indigo-600' : '' }}">
                                            @if($optImg)<img src="{{ $optImg }}" class="w-full h-24 object-cover rounded-lg">@endif
                                            <span class="text-sm font-bold">{{ $optLabel }}</span>
                                        </div>
                                    @endforeach
                                </div>

                            {{-- Image / media --}}
                            @elseif(in_array($type, ['imagem','video']))
                                @if($type === 'imagem' && !empty($q['url']))
                                    <img src="{{ $q['url'] }}" class="w-full rounded-2xl shadow-inner">
                                @elseif($type === 'video' && !empty($q['video_url']))
                                    <div class="aspect-video rounded-2xl overflow-hidden"><iframe src="{{ $q['video_url'] }}" class="w-full h-full" frameborder="0" allowfullscreen></iframe></div>
                                @endif

                            {{-- Signature --}}
                            @elseif($type === 'assinatura')
                                @if(is_string($val) && str_starts_with($val, 'data:'))
                                    <img src="{{ $val }}" class="max-h-32 border border-black/10 rounded-xl bg-white shadow-sm p-2">
                                @else
                                    <div class="italic text-sm text-gray-500">Sem assinatura</div>
                                @endif

                            {{-- Upload --}}
                            @elseif($type === 'upload')
                                @if(is_string($val) && str_starts_with($val, 'data:'))
                                    @php $isImage = str_contains($val, 'image/'); @endphp
                                    @if($isImage)
                                        <img src="{{ $val }}" class="max-h-40 border border-black/10 rounded-xl bg-white shadow-sm p-2">
                                    @else
                                        <a href="{{ $val }}" class="font-bold">Download</a>
                                    @endif
                                @else
                                    <div class="italic text-sm text-gray-500">Nenhum arquivo enviado</div>
                                @endif

                            {{-- Rating --}}
                            @elseif($type === 'avaliacao')
                                <div class="flex items-center gap-2">
                                    @for($i=1;$i<=5;$i++)
                                        <svg class="w-6 h-6 {{ ($val && intval($val) >= $i) ? 'text-amber-400' : 'text-amber-200' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                    @endfor
                                </div>

                            {{-- Matrix --}}
                            @elseif($type === 'matriz')
                                <div class="space-y-4">
                                    @foreach($q['rows'] as $rIdx => $row)
                                        <div>
                                            <div class="text-sm font-bold mb-2">{{ $row }}</div>
                                            <div class="flex gap-2">
                                                @foreach($q['columns'] as $cIdx => $col)
                                                    <div class="flex-1 p-3 rounded-2xl text-center bg-white {{ (isset($val[$rIdx]) && $val[$rIdx] == $col) ? 'ring-4 ring-indigo-400 border-indigo-600' : '' }}">{{ $col }}</div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                            {{-- Table (multi-row) --}}
                            @elseif($type === 'tabela' && is_array($val))
                                <div class="overflow-x-auto">
                                    <table class="min-w-full text-sm border-collapse">
                                        <thead>
                                            <tr>
                                                @foreach($q['columns'] as $col)
                                                    <th class="text-left font-black text-xs uppercase text-gray-500 py-2">{{ $col }}</th>
                                                @endforeach
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($val as $row)
                                                <tr>
                                                    @foreach($q['columns'] as $col)
                                                        <td class="py-2">{{ $row[$col] ?? '' }}</td>
                                                    @endforeach
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                            {{-- Ranking --}}
                            @elseif($type === 'ranking' && is_array($val))
                                <div class="space-y-2">
                                    @foreach($q['options'] as $idx => $opt)
                                        @php $label = is_array($opt) ? ($opt['label'] ?? '') : $opt; $pos = $val['ranks'][$idx] ?? ''; @endphp
                                        <div class="flex items-center justify-between p-3 bg-white rounded-2xl"> <div>{{ $label }}</div><div class="font-bold">{{ $pos }}</div></div>
                                    @endforeach
                                </div>

                            {{-- Address --}}
                            @elseif($type === 'endereco' && is_array($val))
                                <div>{{ $val['street'] ?? '' }}, {{ $val['number'] ?? '' }}</div>
                                <div>{{ $val['neighborhood'] ?? '' }} - {{ $val['city'] ?? '' }} / {{ $val['state'] ?? '' }} - {{ $val['zip'] ?? '' }}</div>
                                <div>{{ $val['country'] ?? '' }}</div>

                            @else
                                <p class="text-sm font-bold uppercase tracking-tight">{{ is_array($val) ? json_encode($val) : ($val ?? 'Não preenchido') }}</p>
                            @endif

                        </div>
                    </div>
                @endforeach

        </div>

        <div class="mt-20 pt-10 border-t border-black/5 flex flex-col items-center gap-2">
             <p class="text-[9px] font-black uppercase tracking-[0.3em] opacity-20">IP: {{ $response->ip_address }}</p>
             <p class="text-[9px] font-black uppercase tracking-[0.3em] opacity-20">Protocolo: #{{ $response->id . date('Ymd') }}</p>
        </div>
    </div>
    
    <p class="text-center mt-12 text-[10px] font-black uppercase tracking-[0.5em] text-slate-400">Powered by ValeIA</p>
</body>
</html>