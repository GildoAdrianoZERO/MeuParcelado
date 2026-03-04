<div class="p-8">
    <h2 class="text-2xl font-bold text-slate-800 mb-6">Projeção de Parcelas (Kanban)</h2>
    
    <div class="flex space-x-6 overflow-x-auto pb-8 custom-scrollbar">
        
        <?php foreach ($columns as $month => $cards): ?>
        <div class="w-80 flex-shrink-0">
            <div class="bg-slate-200 p-3 rounded-t-lg border-b-2 border-slate-300">
                <h3 class="font-bold text-slate-700 uppercase text-sm"><?= $month ?></h3>
            </div>
            <div class="bg-slate-100 p-3 rounded-b-lg space-y-3 min-h-[500px]">
                <?php 
                $totalMes = 0;
                foreach ($cards as $card): 
                    $totalMes += $card['amount'];
                ?>
                    <div class="bg-white p-4 rounded-lg shadow-sm border-l-4 border-blue-500 hover:shadow-md transition cursor-pointer">
                        <p class="text-xs text-slate-500 font-bold mb-1"><?= $card['group_name'] ?></p>
                        <p class="text-sm text-slate-800 mb-2"><?= $card['description'] ?></p>
                        <div class="flex justify-between items-center">
                            <span class="font-bold text-blue-600">R$ <?= number_format($card['amount'], 2, ',', '.') ?></span>
                            <span class="text-[10px] bg-slate-100 px-2 py-1 rounded text-slate-500">
                                Parcela <?= $card['installment_number'] ?>
                            </span>
                        </div>
                    </div>
                <?php endforeach; ?>

                <div class="pt-4 border-t border-slate-200">
                    <p class="text-xs text-slate-500 uppercase font-bold">Total do Mês</p>
                    <p class="text-lg font-extrabold text-slate-700">R$ <?= number_format($totalMes, 2, ',', '.') ?></p>
                </div>
            </div>
        </div>
        <?php endforeach; ?>

    </div>
</div>