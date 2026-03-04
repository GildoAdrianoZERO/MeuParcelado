<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="bg-slate-50 text-slate-900 font-sans flex h-screen overflow-hidden">

    <aside class="w-64 bg-slate-900 text-white hidden md:flex flex-col shadow-xl">
        <div class="p-6">
            <h1 class="text-xl font-bold text-blue-400"><i class="fa-solid fa-wallet mr-2"></i>MeuParcelado</h1>
        </div>

        <nav class="flex-1 px-4 space-y-2">
            <a href="<?= URL_BASE ?>/dashboard"
                class="flex items-center space-x-3 p-3 bg-blue-600 rounded-lg transition">
                <i class="fa-solid fa-house"></i> <span>Início</span>
            </a>
            <a href="<?= URL_BASE ?>/kanban"
                class="flex items-center space-x-3 p-3 hover:bg-slate-800 rounded-lg transition">
                <i class="fa-solid fa-columns-look"></i> <span>Kanban de Parcelas</span>
            </a>
            <a href="<?= URL_BASE ?>/transacoes"
                class="flex items-center space-x-3 p-3 hover:bg-slate-800 rounded-lg transition">
                <i class="fa-solid fa-list-ul"></i> <span>Transações</span>
            </a>
            <a href="<?= URL_BASE ?>/metas"
                class="flex items-center space-x-3 p-3 hover:bg-slate-800 rounded-lg transition">
                <i class="fa-solid fa-bullseye"></i> <span>Minhas Metas</span>
            </a>
        </nav>

        <div class="p-4 border-t border-slate-800">
            <a href="<?= URL_BASE ?>/auth/logout"
                class="flex items-center space-x-3 p-3 text-red-400 hover:bg-red-900/20 rounded-lg transition">
                <i class="fa-solid fa-right-from-bracket"></i> <span>Sair</span>
            </a>
        </div>
    </aside>

    <main class="flex-1 flex flex-col overflow-y-auto">

        <header class="h-16 bg-white border-b flex items-center justify-between px-8 sticky top-0 z-10">
            <h2 class="font-semibold text-lg">Olá, <?= $user_name ?>! 👋</h2>
            <button onclick="openModal()"
                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium shadow-sm transition">
                <i class="fa-solid fa-plus mr-2"></i>Novo Lançamento
            </button>
        </header>

        <div class="p-8">

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-slate-500 text-sm font-medium">Receitas</span>
                        <i class="fa-solid fa-arrow-up text-green-500 bg-green-50 p-2 rounded-full"></i>
                    </div>
                    <p class="text-2xl font-bold">R$ <?= number_format($stats['receitas'], 2, ',', '.') ?></p>
                </div>

                <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-slate-500 text-sm font-medium">Gastos Fixos</span>
                        <i class="fa-solid fa-calendar-check text-orange-500 bg-orange-50 p-2 rounded-full"></i>
                    </div>
                    <p class="text-2xl font-bold text-orange-600">R$
                        <?= number_format($stats['gastos_fixos'], 2, ',', '.') ?></p>
                </div>

                <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-slate-500 text-sm font-medium">Gastos Variáveis</span>
                        <i class="fa-solid fa-cart-shopping text-red-500 bg-red-50 p-2 rounded-full"></i>
                    </div>
                    <p class="text-2xl font-bold text-red-600">R$
                        <?= number_format($stats['gastos_variaveis'], 2, ',', '.') ?></p>
                </div>

                <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm bg-blue-50/30">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-slate-500 text-sm font-medium">Saldo Projetado</span>
                        <i class="fa-solid fa-scale-balanced text-blue-600 bg-blue-100 p-2 rounded-full"></i>
                    </div>
                    <p class="text-2xl font-bold text-blue-700">R$ <?= number_format($stats['saldo'], 2, ',', '.') ?>
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2 bg-white p-6 rounded-xl border border-slate-200 shadow-sm min-h-[400px]">
                    <h3 class="font-bold text-slate-700 mb-4">Fluxo de Caixa (Mensal)</h3>
                    <div class="flex items-center justify-center h-full text-slate-400 italic">
                        Gráfico será renderizado aqui...
                    </div>
                </div>

                <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
                    <h3 class="font-bold text-slate-700 mb-4">Metas de Economia</h3>
                    <div class="space-y-4">
                        <div>
                            <div class="flex justify-between text-sm mb-1">
                                <span>Reserva de Emergência</span>
                                <span class="font-bold text-blue-600">65%</span>
                            </div>
                            <div class="w-full bg-slate-100 rounded-full h-2">
                                <div class="bg-blue-600 h-2 rounded-full" style="width: 65%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </main>

    <div id="modalEntry"
        class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm hidden items-center justify-center z-50 p-4">
        <div
            class="bg-white w-full max-w-lg rounded-2xl shadow-2xl overflow-hidden animate-in fade-in zoom-in duration-200">
            <div class="p-6 border-b flex justify-between items-center bg-slate-50">
                <h3 class="text-xl font-bold text-slate-800">Novo Lançamento</h3>
                <button onclick="closeModal()" class="text-slate-400 hover:text-slate-600"><i
                        class="fa-solid fa-xmark text-xl"></i></button>
            </div>

            <form action="<?= URL_BASE ?>/transaction/store" method="POST" class="p-6 space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div class="col-span-2">
                        <label class="block text-sm font-medium text-slate-700">Descrição</label>
                        <input type="text" name="description" required placeholder="Ex: Supermercado, Aluguel..."
                            class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Valor (R$)</label>
                        <input type="number" step="0.01" name="amount" required placeholder="0,00"
                            class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Data</label>
                        <input type="date" name="date" value="<?= date('Y-m-d') ?>" required
                            class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Tipo</label>
                        <select name="type"
                            class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
                            <option value="expense">Despesa</option>
                            <option value="income">Receita</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Parcelas</label>
                        <input type="number" name="installments" value="1" min="1"
                            class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>
                </div>

                <div class="pt-4 flex gap-3">
                    <button type="button" onclick="closeModal()"
                        class="flex-1 px-4 py-2 border border-slate-300 text-slate-700 rounded-lg hover:bg-slate-50 transition">Cancelar</button>
                    <button type="submit"
                        class="flex-1 px-4 py-2 bg-blue-600 text-white rounded-lg font-bold hover:bg-blue-700 transition shadow-lg">Salvar
                        Lançamento</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openModal() {
            document.getElementById('modalEntry').classList.remove('hidden');
            document.getElementById('modalEntry').classList.add('flex');
        }
        function closeModal() {
            document.getElementById('modalEntry').classList.add('hidden');
            document.getElementById('modalEntry').classList.remove('flex');
        }
    </script>

</body>

</html>