<?php
$methodLabels = ['card' => '💳 Tarjeta', 'cash' => '💵 Efectivo', 'transfer' => '🏦 Transferencia'];
$statusLabels = [
    'completed' => ['bg-brand/10 text-brand',          'Completado'],
    'pending'   => ['bg-yellow-500/10 text-yellow-400', 'Pendiente'],
    'failed'    => ['bg-red-500/10 text-red-400',       'Fallido'],
    'refunded'  => ['bg-slate-600/40 text-slate-400',   'Reembolsado'],
];
?>

<!-- KPIs (solo admin) -->
<?php if (isAdmin()): ?>
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
    <div class="bg-[#1e293b] border border-slate-700 rounded-xl p-5">
        <p class="text-xs text-slate-400 mb-1">Ingresos totales</p>
        <p class="text-2xl font-bold text-brand">€ <?= number_format($revenue, 2) ?></p>
        <p class="text-xs text-slate-500 mt-1">pagos completados</p>
    </div>
    <div class="bg-[#1e293b] border border-slate-700 rounded-xl p-5">
        <p class="text-xs text-slate-400 mb-1">Total transacciones</p>
        <p class="text-2xl font-bold"><?= count($payments) ?></p>
        <p class="text-xs text-slate-500 mt-1">registros totales</p>
    </div>
    <div class="bg-[#1e293b] border border-slate-700 rounded-xl p-5">
        <p class="text-xs text-slate-400 mb-1">Ticket medio</p>
        <p class="text-2xl font-bold">
            € <?= count($payments) ? number_format($revenue / max(1, count(array_filter($payments, fn($p) => $p['status'] === 'completed'))), 2) : '0.00' ?>
        </p>
        <p class="text-xs text-slate-500 mt-1">por transacción</p>
    </div>
</div>

<!-- Gráfica ingresos por mes -->
<?php if (!empty($monthly)): ?>
<div class="bg-[#1e293b] border border-slate-700 rounded-xl p-5 mb-8">
    <h2 class="text-sm font-semibold text-slate-300 mb-4">Ingresos por mes</h2>
    <div class="flex items-end gap-3 h-28">
        <?php
        $maxRev = max(array_column($monthly, 'revenue')) ?: 1;
        foreach (array_reverse($monthly) as $m):
            $pct = round(($m['revenue'] / $maxRev) * 100);
        ?>
        <div class="flex flex-col items-center gap-1 flex-1">
            <span class="text-xs text-brand font-medium">€<?= number_format($m['revenue'], 0) ?></span>
            <div class="w-full rounded-t-md bg-brand/70 transition-all" style="height:<?= $pct ?>%"></div>
            <span class="text-xs text-slate-500"><?= substr($m['month'], 5) ?></span>
        </div>
        <?php endforeach ?>
    </div>
</div>
<?php endif ?>

<!-- Formulario nuevo pago -->
<details class="mb-6 bg-[#1e293b] border border-slate-700 rounded-xl overflow-hidden">
    <summary class="px-5 py-4 cursor-pointer text-sm font-medium flex items-center gap-2 hover:bg-slate-800/50 transition-colors">
        <svg class="w-4 h-4 text-brand" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Registrar nuevo pago
    </summary>
    <form method="POST" action="/payments/store" class="px-5 pb-5 pt-2 border-t border-slate-700">
        <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mt-4">
            <div>
                <label class="block text-xs text-slate-400 mb-1.5">Usuario *</label>
                <?php
                $allUsers = (new User())->getAll(0, 200);
                ?>
                <select name="user_id" required
                        class="w-full bg-slate-900 border border-slate-600 rounded-lg px-3 py-2 text-sm
                               focus:outline-none focus:border-brand transition-colors">
                    <option value="">— Seleccionar —</option>
                    <?php foreach ($allUsers as $u): ?>
                    <option value="<?= $u['user_id'] ?>"><?= e($u['name']) ?></option>
                    <?php endforeach ?>
                </select>
            </div>
            <div>
                <label class="block text-xs text-slate-400 mb-1.5">Importe (€) *</label>
                <input type="number" name="amount" step="0.01" min="0.01" required
                       class="w-full bg-slate-900 border border-slate-600 rounded-lg px-3 py-2 text-sm
                              focus:outline-none focus:border-brand transition-colors"
                       placeholder="49.99">
            </div>
            <div>
                <label class="block text-xs text-slate-400 mb-1.5">Método</label>
                <select name="payment_method"
                        class="w-full bg-slate-900 border border-slate-600 rounded-lg px-3 py-2 text-sm
                               focus:outline-none focus:border-brand transition-colors">
                    <option value="card">💳 Tarjeta</option>
                    <option value="cash">💵 Efectivo</option>
                    <option value="transfer">🏦 Transferencia</option>
                </select>
            </div>
            <div>
                <label class="block text-xs text-slate-400 mb-1.5">Concepto</label>
                <input type="text" name="description"
                       class="w-full bg-slate-900 border border-slate-600 rounded-lg px-3 py-2 text-sm
                              focus:outline-none focus:border-brand transition-colors"
                       placeholder="Cuota mensual...">
            </div>
        </div>
        <button type="submit"
                class="mt-4 px-5 py-2 bg-brand hover:bg-green-600 text-white text-sm font-medium
                       rounded-lg transition-colors">
            Registrar pago
        </button>
    </form>
</details>
<?php endif ?>

<!-- Tabla de pagos -->
<div class="flex items-center justify-between mb-3">
    <p class="text-sm text-slate-400"><?= count($payments) ?> transacción(es)</p>
</div>

<?php if (empty($payments)): ?>
<div class="text-center py-20 text-slate-500">
    <svg class="w-12 h-12 mx-auto mb-3 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
              d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
    </svg>
    <p class="font-medium">Sin pagos registrados</p>
</div>
<?php else: ?>
<div class="bg-[#1e293b] border border-slate-700 rounded-xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-slate-700 text-left">
                    <th class="px-5 py-3.5 text-xs text-slate-400 font-medium">#</th>
                    <?php if (isAdmin()): ?>
                    <th class="px-5 py-3.5 text-xs text-slate-400 font-medium">Usuario</th>
                    <?php endif ?>
                    <th class="px-5 py-3.5 text-xs text-slate-400 font-medium">Concepto</th>
                    <th class="px-5 py-3.5 text-xs text-slate-400 font-medium">Método</th>
                    <th class="px-5 py-3.5 text-xs text-slate-400 font-medium">Estado</th>
                    <th class="px-5 py-3.5 text-xs text-slate-400 font-medium">Fecha</th>
                    <th class="px-5 py-3.5 text-xs text-slate-400 font-medium text-right">Importe</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($payments as $p): ?>
                <?php [$statusCls, $statusLabel] = $statusLabels[$p['status']] ?? ['bg-slate-700 text-slate-400', $p['status']]; ?>
                <tr class="border-b border-slate-800 hover:bg-slate-800/40 transition-colors">
                    <td class="px-5 py-3.5 text-slate-500 text-xs">#<?= $p['payment_id'] ?></td>
                    <?php if (isAdmin()): ?>
                    <td class="px-5 py-3.5">
                        <div class="flex items-center gap-2">
                            <div class="w-7 h-7 bg-brand/10 rounded-full flex items-center justify-center flex-shrink-0">
                                <span class="text-brand text-xs font-bold">
                                    <?= strtoupper(substr($p['user_name'], 0, 1)) ?>
                                </span>
                            </div>
                            <div>
                                <p class="font-medium text-white text-xs"><?= e($p['user_name']) ?></p>
                                <p class="text-xs text-slate-500"><?= e($p['email']) ?></p>
                            </div>
                        </div>
                    </td>
                    <?php endif ?>
                    <td class="px-5 py-3.5">
                        <span class="font-medium"><?= e($p['description'] ?: '—') ?></span>
                    </td>
                    <td class="px-5 py-3.5 text-slate-400 text-xs">
                        <?= $methodLabels[$p['payment_method']] ?? $p['payment_method'] ?>
                    </td>
                    <td class="px-5 py-3.5">
                        <span class="px-2 py-0.5 rounded-full text-xs <?= $statusCls ?>">
                            <?= $statusLabel ?>
                        </span>
                    </td>
                    <td class="px-5 py-3.5 text-slate-400 text-xs">
                        <?= formatDate($p['payment_date']) ?>
                    </td>
                    <td class="px-5 py-3.5 text-right">
                        <span class="font-bold <?= $p['status'] === 'completed' ? 'text-brand' : 'text-slate-400' ?>">
                            € <?= number_format($p['amount'], 2) ?>
                        </span>
                    </td>
                </tr>
                <?php endforeach ?>
            </tbody>
            <tfoot>
                <tr class="border-t border-slate-700 bg-slate-900/30">
                    <td colspan="<?= isAdmin() ? 6 : 5 ?>" class="px-5 py-3 text-xs text-slate-400 text-right font-medium">
                        Total completado:
                    </td>
                    <td class="px-5 py-3 text-right font-bold text-brand">
                        € <?= number_format($revenue, 2) ?>
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<!-- Pagination -->
<?php if ($pager && $pager['total_pages'] > 1): ?>
<div class="flex justify-center gap-2 mt-6">
    <?php if ($pager['has_prev']): ?>
    <a href="?page=<?= $pager['page'] - 1 ?>"
       class="px-3 py-1.5 bg-slate-800 hover:bg-slate-700 rounded-lg text-sm">← Anterior</a>
    <?php endif ?>
    <span class="px-3 py-1.5 text-sm text-slate-400">
        Página <?= $pager['page'] ?> de <?= $pager['total_pages'] ?>
    </span>
    <?php if ($pager['has_next']): ?>
    <a href="?page=<?= $pager['page'] + 1 ?>"
       class="px-3 py-1.5 bg-slate-800 hover:bg-slate-700 rounded-lg text-sm">Siguiente →</a>
    <?php endif ?>
</div>
<?php endif ?>
<?php endif ?>
