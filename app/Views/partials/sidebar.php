<aside class="w-64 bg-slate-900 text-white hidden md:flex flex-col shadow-xl">
    <div class="p-6">
        <h1 class="text-xl font-bold text-blue-400"><i class="fa-solid fa-wallet mr-2"></i>MeuParcelado</h1>
    </div>
    <nav class="flex-1 px-4 space-y-2">
        <a href="<?= URL_BASE ?>/dashboard" class="flex items-center space-x-3 p-3 hover:bg-slate-800 rounded-lg transition">
            <i class="fa-solid fa-house"></i> <span>Dashboard</span>
        </a>
        <a href="<?= URL_BASE ?>/kanban" class="flex items-center space-x-3 p-3 hover:bg-slate-800 rounded-lg transition">
            <i class="fa-solid fa-columns"></i> <span>Kanban Parcelas</span>
        </a>
        <a href="<?= URL_BASE ?>/transacoes" class="flex items-center space-x-3 p-3 hover:bg-slate-800 rounded-lg transition">
            <i class="fa-solid fa-list-ul"></i> <span>Transações</span>
        </a>
    </nav>
    <div class="p-4 border-t border-slate-800">
        <a href="<?= URL_BASE ?>/auth/logout" class="flex items-center space-x-3 p-3 text-red-400 hover:bg-red-900/20 rounded-lg transition">
            <i class="fa-solid fa-right-from-bracket"></i> <span>Sair</span>
        </a>
    </div>
</aside>