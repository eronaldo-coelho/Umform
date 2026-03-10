<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Imprimir: {{ $form->title }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none; }
            body { background: white; }
            .print-container { width: 100%; border: none; shadow: none; }
        }
        body { background-color: #f3f4f6; font-family: sans-serif; }
        .answer-line { border-bottom: 1px solid #ccc; height: 30px; margin-top: 8px; }
        .checkbox-box { border: 1px solid #000; width: 16px; height: 16px; display: inline-block; margin-right: 8px; vertical-align: middle; }
    </style>
</head>
<body class="p-4 md:p-10">
    
    <div class="no-print mb-6 text-center">
        <button onclick="window.print()" class="{{ config('theme.primary_color') }} text-white px-6 py-2 rounded-lg font-bold shadow-lg hover:bg-blue-700 transition">
            Confirmar Impressão
        </button>
    </div>

    <div class="print-container max-w-4xl mx-auto bg-white p-8 shadow-sm border border-gray-200 rounded-lg">
        <header class="border-b-2 border-gray-900 pb-4 mb-8">
            <h1 class="text-3xl font-bold text-gray-900">{{ $form->title }}</h1>
            @if($form->description)
                <p class="text-gray-600 mt-2">{{ $form->description }}</p>
            @endif
        </header>

        <div class="space-y-8">
            @foreach($form->questions as $question)
                <div class="question-block">
                    <label class="block text-sm font-bold text-gray-800 mb-2">
                        {{ $loop->iteration }}. {{ $question['label'] }} 
                        @if(isset($question['obrigatorio']) && $question['obrigatorio']) <span class="text-red-500">*</span> @endif
                    </label>

                    @switch($question['type'])
                        @case('texto_curto')
                        @case('nome')
                        @case('telefone')
                        @case('email')
                        @case('cpf')
                        @case('url')
                            <div class="answer-line w-full"></div>
                            @break

                        @case('texto_longo')
                            <div class="border border-gray-300 rounded h-32 w-full mt-2"></div>
                            @break

                        @case('radio')
                            <div class="mt-2 space-y-2">
                                @foreach($question['options'] as $option)
                                    <div class="flex items-center">
                                        <div class="rounded-full border border-black w-4 h-4 mr-2"></div>
                                        <span class="text-sm">{{ $option }}</span>
                                    </div>
                                @endforeach
                            </div>
                            @break

                        @case('endereco')
                            <div class="grid grid-cols-4 gap-4 mt-2">
                                <div class="col-span-3 border-b border-gray-300 h-8 flex items-end text-[10px] text-gray-400">RUA/AV</div>
                                <div class="col-span-1 border-b border-gray-300 h-8 flex items-end text-[10px] text-gray-400">Nº</div>
                                <div class="col-span-2 border-b border-gray-300 h-8 flex items-end text-[10px] text-gray-400">BAIRRO</div>
                                <div class="col-span-2 border-b border-gray-300 h-8 flex items-end text-[10px] text-gray-400">CIDADE/UF</div>
                            </div>
                            @break

                        @case('imagem')
                            @if(isset($question['url']))
                                <div class="mt-2">
                                    <img src="{{ $question['url'] }}" class="max-w-xs rounded-lg border border-gray-200">
                                </div>
                            @else
                                <div class="border-2 border-dashed border-gray-200 rounded-lg h-24 flex items-center justify-center text-gray-400 text-xs italic">
                                    Espaço para imagem
                                </div>
                            @endif
                            @break

                        @default
                            <div class="answer-line w-full"></div>
                    @endswitch
                </div>
            @endforeach
        </div>

        <footer class="mt-12 pt-4 border-t border-gray-100 text-[10px] text-gray-400 flex justify-between">
            <span>ID do Formulário: {{ $form->id }}</span>
            <span>Impresso em: {{ date('d/m/Y H:i') }}</span>
        </footer>
    </div>

    <script>
        // Opcional: abre o diálogo de impressão automaticamente após carregar
        window.onload = function() {
            // window.print();
        }
    </script>
</body>
</html>