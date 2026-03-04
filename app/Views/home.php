<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-900 font-sans">

    <nav class="flex items-center justify-between p-6 bg-white shadow-sm">
        <div class="text-2xl font-bold text-blue-600">MeuParcelado</div>
        <div class="space-x-4">
            <a href="#" class="text-slate-600 hover:text-blue-600">Funcionalidades</a>
            <a href="<?= URL_BASE ?>/auth/login" class="px-4 py-2 text-blue-600 border border-blue-600 rounded-lg hover:bg-blue-50">Entrar</a>
            <a href="<?= URL_BASE ?>/auth/register" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 shadow-md">Criar Conta Grátis</a>
        </div>
    </nav>

    <header class="max-w-6xl mx-auto px-6 py-20 text-center">
        <h1 class="text-5xl md:text-6xl font-extrabold mb-6 bg-clip-text text-transparent bg-gradient-to-r from-blue-600 to-indigo-600">
            Domine suas parcelas, <br>conquiste sua liberdade.
        </h1>
        <p class="text-xl text-slate-600 mb-10 max-w-2xl mx-auto">
            Diga adeus às planilhas confusas. Visualize seus gastos futuros em um Kanban inteligente e saiba exatamente quando suas dívidas terminam.
        </p>
        <div class="flex justify-center gap-4">
            <button class="px-8 py-4 bg-blue-600 text-white text-lg font-semibold rounded-xl hover:bg-blue-700 transition shadow-lg">Começar Agora</button>
            <button class="px-8 py-4 bg-white border border-slate-200 text-lg font-semibold rounded-xl hover:bg-slate-50 transition">Ver Demo</button>
        </div>
    </header>

    <section class="max-w-5xl mx-auto px-6 pb-20">
        <div class="bg-white rounded-2xl shadow-2xl p-4 border border-slate-100 overflow-hidden">
             <div class="h-64 bg-slate-100 rounded-xl flex items-center justify-center border-2 border-dashed border-slate-200">
                <span class="text-slate-400 font-medium">[Ilustração do Kanban de Parcelas Aqui]</span>
             </div>
        </div>
    </section>

</body>
</html>