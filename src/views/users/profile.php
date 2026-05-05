<div class="max-w-3xl space-y-6">

    <!-- Info card -->
    <div class="bg-[#1e293b] border border-slate-700 rounded-xl p-6">
        <div class="flex items-center gap-4 mb-6">
            <div class="w-16 h-16 bg-brand/10 rounded-full flex items-center justify-center">
                <span class="text-brand text-2xl font-bold">
                    <?= strtoupper(substr($user['name'], 0, 1)) ?>
                </span>
            </div>
            <div>
                <h2 class="text-lg font-semibold"><?= e($user['name']) ?></h2>
                <p class="text-sm text-slate-400"><?= e($user['email']) ?></p>
                <span class="inline-block mt-1 px-2 py-0.5 rounded-full text-xs capitalize
                             bg-brand/10 text-brand">
                    <?= e($user['role']) ?>
                </span>
            </div>
        </div>
        <div class="grid grid-cols-2 gap-4 text-sm">
            <div>
                <p class="text-slate-500">Teléfono</p>
                <p><?= e($user['phone'] ?: 'No indicado') ?></p>
            </div>
            <div>
                <p class="text-slate-500">Miembro desde</p>
                <p><?= formatDate($user['created_at'], 'd M Y') ?></p>
            </div>
        </div>
    </div>

    <!-- Mis reservas -->
    <div class="bg-[#1e293b] border border-slate-700 rounded-xl overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-700">
            <h3 class="font-medium text-sm">Mis Reservas (<?= count($reservations) ?>)</h3>
        </div>
        <?php if (empty($reservations)): ?>
        <p class="text-center py-8 text-slate-500 text-sm">Sin reservas activas.</p>
        <?php else: ?>
        <div class="divide-y divide-slate-800">
            <?php foreach (array_slice($reservations, 0, 5) as $r): ?>
            <div class="px-5 py-3.5 flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium"><?= e($r['class_name']) ?></p>
                    <p class="text-xs text-slate-500"><?= formatDate($r['schedule']) ?> · <?= e($r['trainer_name']) ?></p>
                </div>
                <span class="text-xs px-2 py-0.5 rounded-full
                             <?= $r['status'] === 'confirmed' ? 'bg-brand/10 text-brand' : 'bg-red-500/10 text-red-400' ?>">
                    <?= $r['status'] === 'confirmed' ? 'Confirmada' : 'Cancelada' ?>
                </span>
            </div>
            <?php endforeach ?>
        </div>
        <?php if (count($reservations) > 5): ?>
        <div class="px-5 py-3 border-t border-slate-700">
            <a href="/reservations" class="text-xs text-brand hover:underline">Ver todas →</a>
        </div>
        <?php endif ?>
        <?php endif ?>
    </div>

    <!-- Historial de pagos -->
    <?php if (!empty($payments)): ?>
    <div class="bg-[#1e293b] border border-slate-700 rounded-xl overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-700">
            <h3 class="font-medium text-sm">Historial de Pagos</h3>
        </div>
        <div class="divide-y divide-slate-800">
            <?php foreach ($payments as $p): ?>
            <div class="px-5 py-3.5 flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium"><?= e($p['description'] ?: 'Pago') ?></p>
                    <p class="text-xs text-slate-500"><?= formatDate($p['payment_date']) ?></p>
                </div>
                <span class="text-sm font-semibold text-brand">€ <?= number_format($p['amount'], 2) ?></span>
            </div>
            <?php endforeach ?>
        </div>
    </div>
    <?php endif ?>

</div>
