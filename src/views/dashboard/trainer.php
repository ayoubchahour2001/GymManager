<?php $tName = e($_SESSION['name'] ?? 'Entrenador'); ?>

<!-- Saludo -->
<div class="mb-6">
    <h2 class="text-xl font-bold">Hola, <?= $tName ?> 🏋️</h2>
    <p class="text-slate-400 text-sm mt-1">
        <?= $trainer ? e($trainer['specialization']) : 'Entrenador' ?> · Resumen de tu actividad
    </p>
</div>

<!-- KPIs -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
    <div class="bg-[#1e293b] border border-slate-700 rounded-xl p-5">
        <p class="text-xs text-slate-400 mb-1">Mis clases</p>
        <p class="text-2xl font-bold"><?= count($my_classes) ?></p>
        <p class="text-xs text-brand mt-1"><?= count($upcoming) ?> próximas</p>
    </div>
    <div class="bg-[#1e293b] border border-slate-700 rounded-xl p-5">
        <p class="text-xs text-slate-400 mb-1">Alumnos totales</p>
        <p class="text-2xl font-bold"><?= $total_students ?></p>
        <p class="text-xs text-orange-400 mt-1">Reservas confirmadas</p>
    </div>
    <div class="bg-[#1e293b] border border-slate-700 rounded-xl p-5">
        <p class="text-xs text-slate-400 mb-1">Experiencia</p>
        <p class="text-2xl font-bold"><?= $trainer['experience_years'] ?? 0 ?> años</p>
        <p class="text-xs text-slate-500 mt-1">Especialización</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

    <!-- Mis próximas clases -->
    <div class="bg-[#1e293b] border border-slate-700 rounded-xl p-5">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-sm font-semibold text-slate-300">Mis próximas clases</h3>
            <a href="/classes" class="text-xs text-brand hover:underline">Ver todas →</a>
        </div>
        <?php if (empty($upcoming)): ?>
        <div class="text-center py-8 text-slate-500">
            <p class="text-sm">No tienes clases próximas.</p>
        </div>
        <?php else: ?>
        <div class="space-y-3">
            <?php foreach (array_slice($upcoming, 0, 4) as $c): ?>
            <div class="flex items-center gap-3 p-3 bg-slate-800/50 rounded-lg">
                <div class="w-10 h-10 bg-orange-500/10 rounded-lg flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z"/>
                    </svg>
                </div>
                <div class="min-w-0 flex-1">
                    <p class="text-sm font-medium truncate"><?= e($c['class_name']) ?></p>
                    <p class="text-xs text-slate-400"><?= formatDate($c['schedule']) ?> · <?= e($c['location']) ?></p>
                </div>
                <div class="text-right flex-shrink-0">
                    <p class="text-xs text-brand font-bold"><?= $c['available_spots'] ?> plazas</p>
                    <p class="text-xs text-slate-500"><?= $c['duration_minutes'] ?> min</p>
                </div>
            </div>
            <?php endforeach ?>
        </div>
        <?php endif ?>
    </div>

    <!-- Últimas reservas en mis clases -->
    <div class="bg-[#1e293b] border border-slate-700 rounded-xl p-5">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-sm font-semibold text-slate-300">Últimas reservas en mis clases</h3>
            <a href="/reservations" class="text-xs text-brand hover:underline">Ver todas →</a>
        </div>
        <?php if (empty($recent_books)): ?>
        <p class="text-slate-500 text-sm text-center py-8">Todavía no hay reservas.</p>
        <?php else: ?>
        <div class="space-y-3">
            <?php foreach ($recent_books as $r): ?>
            <div class="flex items-center justify-between py-2 border-b border-slate-800 last:border-0">
                <div class="flex items-center gap-3">
                    <div class="w-7 h-7 bg-brand/10 rounded-full flex items-center justify-center flex-shrink-0">
                        <span class="text-brand text-xs font-bold"><?= strtoupper(substr($r['user_name'], 0, 1)) ?></span>
                    </div>
                    <div>
                        <p class="text-sm font-medium"><?= e($r['user_name']) ?></p>
                        <p class="text-xs text-slate-500"><?= e($r['class_name']) ?></p>
                    </div>
                </div>
                <span class="text-xs text-slate-500"><?= timeAgo($r['reserved_at']) ?></span>
            </div>
            <?php endforeach ?>
        </div>
        <?php endif ?>
    </div>

</div>

<!-- Accesos rápidos -->
<div class="grid grid-cols-2 sm:grid-cols-3 gap-3 mt-6">
    <a href="/classes"
       class="bg-[#1e293b] border border-slate-700 rounded-xl p-4 text-center hover:border-orange-400/40 transition-colors">
        <div class="text-2xl mb-2">🔥</div>
        <p class="text-xs font-medium">Mis Clases</p>
    </a>
    <a href="/reservations"
       class="bg-[#1e293b] border border-slate-700 rounded-xl p-4 text-center hover:border-brand/40 transition-colors">
        <div class="text-2xl mb-2">📋</div>
        <p class="text-xs font-medium">Reservas</p>
    </a>
    <a href="/users/profile"
       class="bg-[#1e293b] border border-slate-700 rounded-xl p-4 text-center hover:border-blue-400/40 transition-colors">
        <div class="text-2xl mb-2">👤</div>
        <p class="text-xs font-medium">Mi Perfil</p>
    </a>
</div>
