<?php if (($_GET['payment'] ?? '') === 'ok'): ?>
<div id="paySuccess"
     class="mb-6 rounded-2xl overflow-hidden border border-brand/30"
     style="background: linear-gradient(135deg, rgba(34,197,94,.12) 0%, rgba(34,197,94,.04) 100%)">
    <div class="flex items-center gap-4 px-6 py-5">
        <!-- Icono animado -->
        <div class="w-14 h-14 rounded-full bg-brand/20 border-2 border-brand/40 flex items-center justify-center flex-shrink-0">
            <svg class="w-7 h-7 text-brand" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
            </svg>
        </div>
        <div class="flex-1 min-w-0">
            <p class="text-brand font-bold text-lg leading-tight">¡Pago completado con éxito!</p>
            <p class="text-slate-300 text-sm mt-0.5">
                Reserva confirmada para
                <strong class="text-white"><?= htmlspecialchars($_GET['class'] ?? '') ?></strong>
                — Pago de <strong class="text-brand">€<?= htmlspecialchars($_GET['amount'] ?? '') ?></strong> procesado.
            </p>
        </div>
        <div class="text-right flex-shrink-0 hidden sm:block">
            <p class="text-xs text-slate-500 mb-1">Estado del pago</p>
            <span class="px-3 py-1 bg-brand/20 text-brand text-xs font-bold rounded-full border border-brand/30">
                COMPLETADO
            </span>
        </div>
        <button onclick="document.getElementById('paySuccess').remove()"
                class="ml-2 text-slate-500 hover:text-slate-300 transition-colors flex-shrink-0">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>
    <div class="h-1 bg-brand/20">
        <div class="h-full bg-brand rounded-full" style="width:100%;animation:shrink 5s linear forwards"></div>
    </div>
</div>
<style>
@keyframes shrink { from{width:100%} to{width:0%} }
</style>
<script>setTimeout(()=>{ const el=document.getElementById('paySuccess'); if(el) el.remove(); }, 5000);</script>
<?php endif ?>

<!-- Header -->
<div class="flex items-center justify-between mb-6">
    <p class="text-slate-400 text-sm"><?= count($reservations) ?> reserva(s)</p>
    <a href="/classes"
       class="text-sm text-brand hover:underline flex items-center gap-1">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Reservar clase
    </a>
</div>

<!-- Table -->
<?php if (empty($reservations)): ?>
<div class="text-center py-20 text-slate-500">
    <svg class="w-12 h-12 mx-auto mb-3 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
              d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
    </svg>
    <p class="font-medium">Sin reservas</p>
    <p class="text-sm mt-1">
        <a href="/classes" class="text-brand hover:underline">Explora las clases disponibles</a>
    </p>
</div>
<?php else: ?>
<div class="bg-[#1e293b] border border-slate-700 rounded-xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-slate-700 text-left">
                    <?php if (isAdmin()): ?>
                    <th class="px-5 py-3.5 text-xs text-slate-400 font-medium">Usuario</th>
                    <?php endif ?>
                    <th class="px-5 py-3.5 text-xs text-slate-400 font-medium">Clase</th>
                    <th class="px-5 py-3.5 text-xs text-slate-400 font-medium">Entrenador</th>
                    <th class="px-5 py-3.5 text-xs text-slate-400 font-medium">Fecha</th>
                    <th class="px-5 py-3.5 text-xs text-slate-400 font-medium">Estado</th>
                    <th class="px-5 py-3.5 text-xs text-slate-400 font-medium">Reservado</th>
                    <th class="px-5 py-3.5"></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($reservations as $r): ?>
                <tr class="border-b border-slate-800 hover:bg-slate-800/40 transition-colors">
                    <?php if (isAdmin()): ?>
                    <td class="px-5 py-3.5">
                        <div class="flex items-center gap-2">
                            <div class="w-7 h-7 bg-brand/10 rounded-full flex items-center justify-center flex-shrink-0">
                                <span class="text-brand text-xs font-bold">
                                    <?= strtoupper(substr($r['user_name'], 0, 1)) ?>
                                </span>
                            </div>
                            <div>
                                <p class="font-medium text-white"><?= e($r['user_name']) ?></p>
                                <p class="text-xs text-slate-500"><?= e($r['user_email']) ?></p>
                            </div>
                        </div>
                    </td>
                    <?php endif ?>
                    <td class="px-5 py-3.5 font-medium"><?= e($r['class_name']) ?></td>
                    <td class="px-5 py-3.5 text-slate-400"><?= e($r['trainer_name']) ?></td>
                    <td class="px-5 py-3.5 text-slate-400"><?= formatDate($r['schedule']) ?></td>
                    <td class="px-5 py-3.5">
                        <?php $statusMap = [
                            'confirmed' => ['bg-brand/10 text-brand', 'Confirmada'],
                            'cancelled' => ['bg-red-500/10 text-red-400', 'Cancelada'],
                            'pending'   => ['bg-yellow-500/10 text-yellow-400', 'Pendiente'],
                        ]; [$cls, $label] = $statusMap[$r['status']] ?? ['bg-slate-700 text-slate-400', $r['status']]; ?>
                        <span class="px-2 py-0.5 rounded-full text-xs <?= $cls ?>"><?= $label ?></span>
                    </td>
                    <td class="px-5 py-3.5 text-slate-500 text-xs"><?= timeAgo($r['reserved_at']) ?></td>
                    <td class="px-5 py-3.5">
                        <?php if ($r['status'] === 'confirmed' && strtotime($r['schedule']) > time()): ?>
                        <form method="POST" action="/reservations/cancel"
                              onsubmit="return confirm('¿Cancelar esta reserva?')">
                            <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                            <input type="hidden" name="id" value="<?= $r['reservation_id'] ?>">
                            <button type="submit"
                                    class="text-xs text-red-400 hover:text-red-300 transition-colors">
                                Cancelar
                            </button>
                        </form>
                        <?php endif ?>
                    </td>
                </tr>
                <?php endforeach ?>
            </tbody>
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
