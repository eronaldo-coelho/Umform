<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 flex items-center justify-center h-screen p-6">
    <div class="bg-white p-12 rounded-[40px] shadow-2xl max-w-md w-full text-center">
        <div class="w-20 h-20 bg-green-100 text-green-600 rounded-full flex items-center justify-center mx-auto mb-6 text-4xl">✓</div>
        <h1 class="text-3xl font-black text-gray-900 mb-4">Enviado!</h1>
        <p class="text-gray-500 font-medium leading-relaxed">{{ $form->closed_message ?? 'Suas respostas foram registradas com sucesso.' }}</p>
        
        <div class="mt-8 p-6 bg-gradient-to-r from-indigo-50 to-white rounded-2xl border border-indigo-100 shadow-sm">
            <div class="flex flex-col items-start gap-4">
                <div>
                    <h3 class="text-lg font-extrabold text-slate-900">Crie formulários incríveis</h3>
                    <p class="text-sm text-slate-500 mt-2">Umform é gratuito — rápido, fácil e profissional. Comece a coletar respostas hoje mesmo.</p>
                </div>
                <div class="w-full">
                    <a href="https://linguai.com.br/register" target="_blank" rel="noopener" class="inline-block w-full text-center mt-2 px-6 py-3 from-indigo-600 text-white font-black rounded-2xl shadow-lg hover:brightness-105 transition" style="background-color: {{ config('theme.primary_color') }};">Criar meu formulário</a>
                </div>
            </div>
        </div>
        <div class="mt-10 pt-10 border-t border-gray-100">
            <p class="text-[10px] font-bold text-gray-300 uppercase tracking-[3px]">Umform</p>
        </div>
    </div>
</body>
</html>