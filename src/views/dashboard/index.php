<?php
// KPI Cards data
$kpis = [
    [
        'label' => 'Usuarios',
        'value' => number_format($stats['total_users']),
        'icon'  => 'users',
        'color' => 'blue',
    ],
    [
        'label' => 'Clases activas',
        'value' => number_format($stats['total_classes']),
        'icon'  => 'fire',
        'color' => 'orange',
    ],
    [
        'label' => 'Reservas',
        'value' => number_format($stats['total_reservations']),
        'icon'  => 'calendar',
        'color' => 'green',
    ],
    [
        'label' => 'Ingresos totales',
        'value' => '€ ' . number_format($stats['total_revenue'], 2),
        'icon'  => 'currency',
        'color' => 'purple',
    ],
];

$colorMap = [
    'blue'   => 'bg-blue-500/10 text-blue-400',
    'orange' => 'bg-orange-500/10 text-orange-400',
    'green'  => 'bg-brand/10 text-brand',
    'purple' => 'bg-purple-500/10 text-purple-400',
];
?>

<!-- KPI Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-8">
    <?php foreach ($kpis as $kpi): ?>
    <div class="bg-[#1e293b] border border-slate-700 rounded-xl p-5">
        <div class="flex items-center justify-between mb-3">
            <span class="text-sm text-slate-400"><?= $kpi['label'] ?></span>
            <div class="p-2 rounded-lg <?= $colorMap[$kpi['color']] ?>">
                <?= kpiIcon($kpi['icon']) ?>
            </div>
        </div>
        <p class="text-2xl font-bold"><?= $kpi['value'] ?></p>
    </div>
    <?php endforeach ?>
</div>

<!-- Bottom grid -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    <!-- Actividad reciente -->
    <div class="lg:col-span-2 bg-[#1e293b] border border-slate-700 rounded-xl p-5">
        <h2 class="text-sm font-semibold text-slate-300 mb-4">Actividad Reciente</h2>
        <?php if (empty($stats['recent_activity'])): ?>
            <p class="text-slate-500 text-sm py-8 text-center">No hay actividad reciente.</p>
        <?php else: ?>
        <div class="space-y-3">
            <?php foreach ($stats['recent_activity'] as $a): ?>
            <div class="flex items-center justify-between py-2 border-b border-slate-800 last:border-0">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 bg-brand/10 rounded-full flex items-center justify-center flex-shrink-0">
                        <span class="text-brand text-xs font-bold">
                            <?= strtoupper(substr($a['user_name'], 0, 1)) ?>
                        </span>
                    </div>
                    <div>
                        <p class="text-sm font-medium"><?= e($a['user_name']) ?></p>
                        <p class="text-xs text-slate-500">Reservó: <?= e($a['class_name']) ?></p>
                    </div>
                </div>
                <span class="text-xs text-slate-500"><?= timeAgo($a['reserved_at']) ?></span>
            </div>
            <?php endforeach ?>
        </div>
        <?php endif ?>
    </div>

    <!-- Usuarios por rol -->
    <div class="bg-[#1e293b] border border-slate-700 rounded-xl p-5">
        <h2 class="text-sm font-semibold text-slate-300 mb-4">Distribución de Roles</h2>
        <div class="space-y-3">
            <?php
            $roleColors = ['admin' => 'bg-purple-500', 'trainer' => 'bg-orange-400', 'client' => 'bg-brand'];
            $totalUsers = max(1, $stats['total_users']);
            foreach ($stats['users_by_role'] as $r):
                $pct   = round(($r['total'] / $totalUsers) * 100);
                $color = $roleColors[$r['role_name']] ?? 'bg-slate-500';
            ?>
            <div>
                <div class="flex justify-between text-xs mb-1">
                    <span class="text-slate-400 capitalize"><?= e($r['role_name']) ?></span>
                    <span class="text-slate-300"><?= $r['total'] ?> (<?= $pct ?>%)</span>
                </div>
                <div class="h-1.5 bg-slate-700 rounded-full">
                    <div class="h-1.5 <?= $color ?> rounded-full transition-all" style="width:<?= $pct ?>%"></div>
                </div>
            </div>
            <?php endforeach ?>
        </div>
    </div>

</div>

<?php
function kpiIcon(string $name): string {
    $icons = [
        'users'    => '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>',
        'fire'     => '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z"/></svg>',
        'calendar' => '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>',
        'currency' => '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>',
    ];
    return $icons[$name] ?? '';
}
