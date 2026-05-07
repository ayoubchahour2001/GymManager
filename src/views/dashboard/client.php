<?php $name = e($_SESSION['name'] ?? 'Cliente'); ?>

<!-- Saludo -->
<div class="mb-6">
    <h2 class="text-xl font-bold">Hola, <?= $name ?> 👋</h2>
    <p class="text-slate-400 text-sm mt-1">Aquí tienes un resumen de tu actividad.</p>
</div>

<!-- KPIs -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
    <div class="bg-[#1e293b] border border-slate-700 rounded-xl p-5">
        <p class="text-xs text-slate-400 mb-1">Mis reservas</p>
        <p class="text-2xl font-bold"><?= count($my_reservations) ?></p>
        <p class="text-xs text-brand mt-1">Total acumuladas</p>
    </div>
    <div class="bg-[#1e293b] border border-slate-700 rounded-xl p-5">
        <p class="text-xs text-slate-400 mb-1">Próximas clases</p>
        <p class="text-2xl font-bold"><?= count($upcoming_classes) ?></p>
        <p class="text-xs text-blue-400 mt-1">Confirmadas</p>
    </div>
    <div class="bg-[#1e293b] border border-slate-700 rounded-xl p-5">
        <p class="text-xs text-slate-400 mb-1">Total pagado</p>
        <p class="text-2xl font-bold">
            € <?= number_format(array_sum(array_column($my_payments, 'amount')), 2) ?>
        </p>
        <p class="text-xs text-purple-400 mt-1"><?= count($my_payments) ?> pago(s)</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

    <!-- Próximas clases reservadas -->
    <div class="bg-[#1e293b] border border-slate-700 rounded-xl p-5">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-sm font-semibold text-slate-300">Mis próximas clases</h3>
            <a href="/reservations" class="text-xs text-brand hover:underline">Ver todas →</a>
        </div>
        <?php if (empty($upcoming_classes)): ?>
        <div class="text-center py-8 text-slate-500">
            <p class="text-sm">No tienes clases próximas.</p>
            <a href="/classes" class="text-brand text-xs hover:underline mt-1 block">Explorar clases →</a>
        </div>
        <?php else: ?>
        <div class="space-y-3">
            <?php foreach ($upcoming_classes as $r): ?>
            <div class="flex items-center gap-3 p-3 bg-slate-800/50 rounded-lg">
                <div class="w-10 h-10 bg-brand/10 rounded-lg flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-brand" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div class="min-w-0">
                    <p class="text-sm font-medium truncate"><?= e($r['class_name']) ?></p>
                    <p class="text-xs text-slate-400"><?= formatDate($r['schedule']) ?> · <?= e($r['trainer_name']) ?></p>
                </div>
                <span class="ml-auto text-xs px-2 py-0.5 bg-brand/10 text-brand rounded-full flex-shrink-0">Confirmada</span>
            </div>
            <?php endforeach ?>
        </div>
        <?php endif ?>
    </div>

    <!-- Clases disponibles -->
    <div class="bg-[#1e293b] border border-slate-700 rounded-xl p-5">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-sm font-semibold text-slate-300">Clases disponibles</h3>
            <a href="/classes" class="text-xs text-brand hover:underline">Ver todas →</a>
        </div>
        <?php if (empty($available_classes)): ?>
        <p class="text-slate-500 text-sm text-center py-8">No hay clases disponibles.</p>
        <?php else: ?>
        <div class="space-y-2">
            <?php foreach (array_slice($available_classes, 0, 5) as $c): ?>
            <div class="flex items-center justify-between py-2 border-b border-slate-800 last:border-0">
                <div>
                    <p class="text-sm font-medium"><?= e($c['class_name']) ?></p>
                    <p class="text-xs text-slate-500"><?= formatDate($c['schedule']) ?></p>
                </div>
                <div class="text-right">
                    <p class="text-sm font-bold <?= (float)$c['price'] > 0 ? 'text-brand' : 'text-slate-400' ?>">
                        <?= (float)$c['price'] > 0 ? '€' . number_format((float)$c['price'], 2) : 'Gratis' ?>
                    </p>
                    <p class="text-xs text-slate-500"><?= $c['available_spots'] ?> plazas</p>
                </div>
            </div>
            <?php endforeach ?>
        </div>
        <?php endif ?>
    </div>

</div>

<!-- Accesos rápidos -->
<div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mt-6">
    <a href="/classes"
       class="bg-[#1e293b] border border-slate-700 rounded-xl p-4 text-center hover:border-brand/40 transition-colors">
        <div class="text-2xl mb-2">🔥</div>
        <p class="text-xs font-medium">Explorar Clases</p>
    </a>
    <a href="/reservations"
       class="bg-[#1e293b] border border-slate-700 rounded-xl p-4 text-center hover:border-brand/40 transition-colors">
        <div class="text-2xl mb-2">📅</div>
        <p class="text-xs font-medium">Mis Reservas</p>
    </a>
    <a href="/payments"
       class="bg-[#1e293b] border border-slate-700 rounded-xl p-4 text-center hover:border-brand/40 transition-colors">
        <div class="text-2xl mb-2">💳</div>
        <p class="text-xs font-medium">Mis Pagos</p>
    </a>
    <a href="/users/profile"
       class="bg-[#1e293b] border border-slate-700 rounded-xl p-4 text-center hover:border-brand/40 transition-colors">
        <div class="text-2xl mb-2">👤</div>
        <p class="text-xs font-medium">Mi Perfil</p>
    </a>
</div>
