<?php $canManage = isAdmin() || isTrainer(); ?>

<!-- Header -->
<div class="flex items-center justify-between mb-6">
    <p class="text-slate-400 text-sm"><?= count($classes) ?> clases disponibles</p>
    <?php if ($canManage): ?>
    <a href="/classes/create"
       class="flex items-center gap-2 bg-brand hover:bg-brand-dark text-white text-sm
              font-medium px-4 py-2 rounded-lg transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Nueva Clase
    </a>
    <?php endif ?>
</div>

<!-- Cards Grid -->
<?php if (empty($classes)): ?>
<div class="text-center py-20 text-slate-500">
    <svg class="w-12 h-12 mx-auto mb-3 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
              d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
    </svg>
    <p class="font-medium">No hay clases disponibles</p>
    <p class="text-sm mt-1">Vuelve más tarde o contacta con el administrador.</p>
</div>
<?php else: ?>
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
    <?php foreach ($classes as $c):
        $spots   = (int)$c['available_spots'];
        $full    = $spots <= 0;
        $hasRes  = $userReservations[$c['class_id']] ?? false;
        $past    = strtotime($c['schedule']) < time();
    ?>
    <div class="bg-[#1e293b] border border-slate-700 rounded-xl overflow-hidden flex flex-col">
        <!-- Color band -->
        <div class="h-1 <?= $full ? 'bg-red-500' : 'bg-brand' ?>"></div>

        <div class="p-5 flex-1 flex flex-col">
            <div class="flex items-start justify-between mb-3">
                <h3 class="font-semibold text-base"><?= e($c['class_name']) ?></h3>
                <div class="flex items-center gap-1.5 ml-2 flex-shrink-0">
                    <span class="text-xs font-bold <?= ($c['price'] ?? 0) > 0 ? 'text-brand' : 'text-slate-400' ?>">
                        <?= ($c['price'] ?? 0) > 0 ? '€' . number_format($c['price'], 2) : 'Gratis' ?>
                    </span>
                    <span class="text-xs px-2 py-0.5 rounded-full
                                 <?= $full ? 'bg-red-500/10 text-red-400' : 'bg-brand/10 text-brand' ?>">
                        <?= $full ? 'Completa' : $spots . ' plazas' ?>
                    </span>
                </div>
            </div>

            <p class="text-sm text-slate-400 mb-4 flex-1 line-clamp-2">
                <?= e($c['description'] ?: 'Sin descripción.') ?>
            </p>

            <div class="space-y-1.5 text-xs text-slate-500 mb-4">
                <div class="flex items-center gap-2">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    <?= e($c['trainer_name']) ?> · <?= e($c['specialization']) ?>
                </div>
                <div class="flex items-center gap-2">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <?= formatDate($c['schedule']) ?>
                </div>
                <div class="flex items-center gap-2">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                    </svg>
                    <?= e($c['location']) ?> · <?= $c['duration_minutes'] ?> min
                </div>
            </div>

            <!-- Capacity bar -->
            <?php $pct = min(100, round(($c['reservations_count'] / max(1, $c['capacity'])) * 100)); ?>
            <div class="mb-4">
                <div class="flex justify-between text-xs text-slate-500 mb-1">
                    <span><?= $c['reservations_count'] ?>/<?= $c['capacity'] ?> inscritos</span>
                    <span><?= $pct ?>%</span>
                </div>
                <div class="h-1 bg-slate-700 rounded-full">
                    <div class="h-1 rounded-full transition-all <?= $pct >= 100 ? 'bg-red-500' : 'bg-brand' ?>"
                         style="width:<?= $pct ?>%"></div>
                </div>
            </div>

            <!-- Actions -->
            <div class="flex gap-2">
                <?php if ($hasRes): ?>
                    <span class="flex-1 text-center text-xs py-2 bg-brand/10 text-brand rounded-lg">
                        ✓ Reservado
                    </span>
                <?php elseif ($full || $past): ?>
                    <span class="flex-1 text-center text-xs py-2 bg-slate-700 text-slate-500 rounded-lg">
                        <?= $past ? 'Finalizada' : 'Sin plazas' ?>
                    </span>
                <?php else: ?>
                    <?php if (($c['price'] ?? 0) > 0): ?>
                        <a href="/checkout?class_id=<?= $c['class_id'] ?>"
                           class="flex-1 flex items-center justify-center gap-1.5 bg-brand
                                  hover:bg-green-600 text-white text-xs font-medium
                                  py-2 rounded-lg transition-colors">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                            </svg>
                            Pagar · €<?= number_format($c['price'], 2) ?>
                        </a>
                    <?php else: ?>
                        <form method="POST" action="/reservations/store" class="flex-1">
                            <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                            <input type="hidden" name="class_id" value="<?= $c['class_id'] ?>">
                            <button type="submit"
                                    class="w-full bg-brand hover:bg-green-600 text-white text-xs font-medium
                                           py-2 rounded-lg transition-colors">
                                Reservar Gratis
                            </button>
                        </form>
                    <?php endif ?>
                <?php endif ?>

                <?php if ($canManage): ?>
                <a href="/classes/edit?id=<?= $c['class_id'] ?>"
                   class="px-3 py-2 bg-slate-700 hover:bg-slate-600 rounded-lg transition-colors">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                </a>
                <form method="POST" action="/classes/delete"
                      onsubmit="return confirm('¿Eliminar esta clase?')">
                    <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                    <input type="hidden" name="id" value="<?= $c['class_id'] ?>">
                    <button type="submit"
                            class="px-3 py-2 bg-red-500/10 hover:bg-red-500/20 text-red-400 rounded-lg transition-colors">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                    </button>
                </form>
                <?php endif ?>
            </div>
        </div>
    </div>
    <?php endforeach ?>
</div>
<?php endif ?>

<!-- Pagination -->
<?php if ($pager && $pager['total_pages'] > 1): ?>
<div class="flex justify-center gap-2 mt-8">
    <?php if ($pager['has_prev']): ?>
    <a href="?page=<?= $pager['page'] - 1 ?>"
       class="px-3 py-1.5 bg-slate-800 hover:bg-slate-700 rounded-lg text-sm transition-colors">
        ← Anterior
    </a>
    <?php endif ?>
    <span class="px-3 py-1.5 text-sm text-slate-400">
        Página <?= $pager['page'] ?> de <?= $pager['total_pages'] ?>
    </span>
    <?php if ($pager['has_next']): ?>
    <a href="?page=<?= $pager['page'] + 1 ?>"
       class="px-3 py-1.5 bg-slate-800 hover:bg-slate-700 rounded-lg text-sm transition-colors">
        Siguiente →
    </a>
    <?php endif ?>
</div>
<?php endif ?>
