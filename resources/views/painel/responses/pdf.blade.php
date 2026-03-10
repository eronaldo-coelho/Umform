@php
    $form = $response->form;
    $settings = $form->settings ?? [];
    $bgContent = $settings['bg_content'] ?? '#ffffff';
    $textColor = $settings['text_color'] ?? '#0f172a';
    $radius = $settings['card_radius'] ?? '20px';
    $title = $form->title ?? 'Formulário';
    $description = $form->description ?? '';
@endphp
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        @page { margin: 30px; }
        body { 
            background-color: #f8fafc; 
            font-family: 'Helvetica', 'Arial', sans-serif; 
            margin: 0; 
            padding: 20px; 
            color: {{ $textColor }};
        }
        .canvas {
            background-color: {{ $bgContent }};
            border-radius: {{ $radius }};
            padding: 40px;
            width: 100%;
            border: 1px solid #e2e8f0;
        }
        .header { text-align: center; margin-bottom: 40px; }
        .title { font-size: 28px; font-weight: 900; margin: 0; letter-spacing: -1px; }
        .description { font-size: 10px; font-weight: bold; text-transform: uppercase; letter-spacing: 2px; opacity: 0.5; margin-top: 10px; }
        .meta-tag { 
            display: inline-block; 
            padding: 5px 15px; 
            background: rgba(0,0,0,0.05); 
            border-radius: 50px; 
            font-size: 9px; 
            font-weight: bold; 
            text-transform: uppercase; 
            margin-top: 15px;
        }
        .question-block { margin-bottom: 30px; page-break-inside: avoid; }
        .label { font-size: 10px; font-weight: 900; text-transform: uppercase; letter-spacing: 1px; opacity: 0.4; margin-bottom: 8px; }
        .answer-box { 
            background: rgba(0,0,0,0.03); 
            border-radius: 15px; 
            padding: 15px; 
            border: 1px solid rgba(0,0,0,0.05);
            font-size: 13px;
        }
        .table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .table th { text-align: left; font-size: 9px; text-transform: uppercase; color: #64748b; padding: 8px; border-bottom: 2px solid #e2e8f0; }
        .table td { padding: 10px 8px; border-bottom: 1px solid #f1f5f9; font-size: 12px; }
        .signature { max-height: 100px; border-radius: 10px; background: white; padding: 10px; border: 1px solid #eee; }
        .option-item { padding: 8px 12px; background: white; border-radius: 10px; margin-bottom: 5px; font-weight: bold; border: 1px solid #eee; }
        .option-selected { border: 2px solid #4f46e5; background: #f5f3ff; color: #4f46e5; }
        .footer { text-align: center; margin-top: 40px; font-size: 9px; opacity: 0.3; text-transform: uppercase; letter-spacing: 3px; }
        .star { color: #fbbf24; font-size: 18px; }
        .star-empty { color: #e2e8f0; font-size: 18px; }
    </style>
</head>
<body>

    <div class="canvas">
        <div class="header">
            @if(isset($settings['logo_url']))
                <img src="{{ $settings['logo_url'] }}" style="max-height: 60px; margin-bottom: 20px; border-radius: 10px;">
            @endif
            <h1 class="title">{{ $title }}</h1>
            <p class="description">{{ $description }}</p>
            <div class="meta-tag">Recebido em {{ $response->created_at->format('d/m/Y H:i') }}</div>
        </div>

        @php
            $start = 0;
            if(isset($form->questions[0]['type']) && in_array($form->questions[0]['type'], ['header_title','header_desc'])) { $start = 1; }
            if(isset($form->questions[1]['type']) && in_array($form->questions[1]['type'], ['header_title','header_desc'])) { $start = 2; }
        @endphp

        @foreach(array_slice($form->questions, $start) as $q)
            @if($q['type'] == 'captcha') @continue @endif
            @php $val = $response->answers[$q['id']] ?? null; $type = $q['type'] ?? ''; @endphp

            <div class="question-block">
                <div class="label">{{ $q['label'] }}</div>
                <div class="answer-box">
                    
                    @if(in_array($type, ['texto_curto','email','telefone','url','nome', 'texto_longo', 'paragrafo']))
                        <strong>{{ $val ?? 'Não preenchido' }}</strong>

                    @elseif(in_array($type, ['radio','dropdown', 'escala', 'escala_opiniao']))
                        <div class="option-item option-selected">{{ $val ?? 'Nenhum selecionado' }}</div>

                    @elseif($type === 'checkbox' && is_array($val))
                        @foreach($val as $item)
                            <div class="option-item option-selected">✓ {{ $item }}</div>
                        @endforeach

                    @elseif($type === 'avaliacao')
                        @for($i=1; $i<=5; $i++)
                            <span class="{{ ($val && intval($val) >= $i) ? 'star' : 'star-empty' }}">★</span>
                        @endfor

                    @elseif($type === 'assinatura' && $val)
                        <img src="{{ $val }}" class="signature">

                    @elseif($type === 'upload' || $type === 'imagem')
                        @if(is_string($val) && str_starts_with($val, 'data:image'))
                            <img src="{{ $val }}" style="max-width: 250px; border-radius: 10px;">
                        @else
                            <strong>Documento/Arquivo anexado</strong>
                        @endif

                    @elseif($type === 'matriz' && is_array($val))
                        @foreach(($q['rows'] ?? []) as $rIdx => $rowLabel)
                            <div style="margin-bottom: 5px;">
                                <small style="color:#666">{{ $rowLabel }}:</small> <strong>{{ $val[$rIdx] ?? '-' }}</strong>
                            </div>
                        @endforeach

                    @elseif($type === 'tabela' && is_array($val))
                        <table class="table">
                            <thead>
                                <tr>
                                    @foreach($q['columns'] as $col) <th>{{ $col }}</th> @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($val as $row)
                                    <tr>
                                        @foreach($q['columns'] as $col) <td>{{ $row[$col] ?? '' }}</td> @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                    @elseif($type === 'endereco' && is_array($val))
                        <strong>{{ $val['street'] ?? '' }}, {{ $val['number'] ?? '' }}</strong><br>
                        {{ $val['neighborhood'] ?? '' }} - {{ $val['city'] ?? '' }}/{{ $val['state'] ?? '' }}
                    
                    @elseif($type === 'ranking' && is_array($val))
                        @foreach($q['options'] as $idx => $opt)
                            @php $label = is_array($opt) ? ($opt['label'] ?? '') : $opt; @endphp
                            <div class="option-item">#{{ $val['ranks'][$idx] ?? '?' }} - {{ $label }}</div>
                        @endforeach

                    @else
                        <strong>{{ is_array($val) ? json_encode($val) : ($val ?? 'N/A') }}</strong>
                    @endif
                </div>
            </div>
        @endforeach

        <div class="footer">
            Protocolo: #{{ $response->id . date('Ymd') }} | IP: {{ $response->ip_address }}<br>
            Gerado por Umform
        </div>
    </div>

</body>
</html>