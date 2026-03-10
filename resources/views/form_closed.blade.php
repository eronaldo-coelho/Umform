<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulário Encerrado - {{ $form->title }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 flex items-center justify-center h-screen p-6">
    <div class="bg-white p-12 rounded-[40px] shadow-2xl max-w-md w-full text-center border border-gray-100">
        <!-- Ícone de Alerta/Encerrado -->
        <div class="w-20 h-20 bg-amber-100 text-amber-600 rounded-full flex items-center justify-center mx-auto mb-6 text-4xl">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-10 h-10">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
            </svg>
        </div>
        
        <h1 class="text-3xl font-black text-gray-900 mb-4">Encerrado</h1>
        
        <p class="text-gray-500 font-medium leading-relaxed">
            {{ $form->closed_message ?? 'Este formulário não está mais aceitando respostas pois atingiu o limite de participantes ou a data de expiração.' }}
        </p>
        
        <div class="mt-8 p-6 bg-gradient-to-r from-gray-50 to-white rounded-2xl border border-gray-100 shadow-sm">
            <div class="flex flex-col items-start gap-4">
                <div>
                    <h3 class="text-lg font-extrabold text-slate-900">Crie o seu também</h3>
                    <p class="text-sm text-slate-500 mt-2">Com o Umform você cria formulários inteligentes com limites de data e respostas automaticamente.</p>
                </div>
                <div class="w-full">
                    <a href="https://linguai.com.br/register" target="_blank" rel="noopener" class="inline-block w-full text-center mt-2 px-6 py-3 bg-gradient-to-br from-slate-700 to-slate-900 text-white font-black rounded-2xl shadow-lg hover:brightness-110 transition">Começar gratuitamente</a>
                </div>
            </div>
        </div>

        <div class="mt-10 pt-10 border-t border-gray-100">
            <p class="text-[10px] font-bold text-gray-300 uppercase tracking-[3px]">Umform</p>
        </div>
    </div>
</body>
</html>