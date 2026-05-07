<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'Gym Manager') ?> — Gym Manager</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
      tailwind.config = {
        theme: {
          extend: {
            colors: {
              brand: { DEFAULT: '#22c55e', dark: '#16a34a', light: '#4ade80' },
              surface: { DEFAULT: '#1e293b', card: '#0f172a', border: '#334155' }
            }
          }
        }
      }
    </script>
    <link rel="stylesheet" href="/assets/css/app.css">
</head>
<body class="bg-[#0f172a] text-slate-100 min-h-screen flex">

<!-- â”€â”€ SIDEBAR â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ -->
<aside id="sidebar"
       class="fixed inset-y-0 left-0 z-50 w-64 bg-[#1e293b] border-r border-slate-700
              transform -translate-x-full lg:translate-x-0 transition-transform duration-300">

    <div class="flex items-center gap-3 px-6 py-5 border-b border-slate-700">
        <div class="w-8 h-8 bg-brand rounded-lg flex items-center justify-center">
            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M13 10V3L4 14h7v7l9-11h-7z"/>
            </svg>
        </div>
        <span class="font-bold text-lg tracking-tight">Gym<span class="text-brand">Manager</span></span>
    </div>

    <?php $currentPage = $page ?? ""; $role = $_SESSION["role"] ?? "client"; ?>

    <nav class="px-4 py-4 space-y-1">
        <?php
        if ($role === 'admin') {
            $navItems = [
                ['href' => '/dashboard',    'icon' => 'grid',     'label' => 'Dashboard',     'match' => 'dashboard'],
                ['href' => '/classes',      'icon' => 'fire',     'label' => 'Clases',        'match' => 'classes'],
                ['href' => '/reservations', 'icon' => 'calendar', 'label' => 'Reservas',      'match' => 'reservations'],
                ['href' => '/payments',     'icon' => 'payment',  'label' => 'Pagos',         'match' => 'payments'],
                ['href' => '/trainers',     'icon' => 'trainer',  'label' => 'Entrenadores',  'match' => 'trainers'],
                ['href' => '/users',        'icon' => 'users',    'label' => 'Usuarios',      'match' => 'users'],
            ];
        } elseif ($role === 'trainer') {
            $navItems = [
                ['href' => '/dashboard',    'icon' => 'grid',     'label' => 'Mi Panel',      'match' => 'dashboard'],
                ['href' => '/classes',      'icon' => 'fire',     'label' => 'Clases',        'match' => 'classes'],
                ['href' => '/reservations', 'icon' => 'calendar', 'label' => 'Reservas',      'match' => 'reservations'],
            ];
        } else {
            $navItems = [
                ['href' => '/dashboard',    'icon' => 'grid',     'label' => 'Mi Panel',      'match' => 'dashboard'],
                ['href' => '/classes',      'icon' => 'fire',     'label' => 'Clases',        'match' => 'classes'],
                ['href' => '/reservations', 'icon' => 'calendar', 'label' => 'Mis Reservas',  'match' => 'reservations'],
                ['href' => '/payments',     'icon' => 'payment',  'label' => 'Mis Pagos',     'match' => 'payments'],
            ];
        }
        ?>
        <?php foreach ($navItems as $item): ?>
            <?php $active = str_starts_with($currentPage, $item['match']); ?>
            <a href="<?= $item['href'] ?>"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors
                      <?= $active
                          ? 'bg-brand text-white'
                          : 'text-slate-400 hover:bg-slate-700 hover:text-white' ?>">
                <?= navIcon($item['icon']) ?>
                <?= $item['label'] ?>
            </a>
        <?php endforeach ?>

        <div class="pt-4 border-t border-slate-700 mt-4">
            <a href="/users/profile"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium
                      text-slate-400 hover:bg-slate-700 hover:text-white transition-colors">
                <?= navIcon('user') ?>
                Mi Perfil
            </a>
            <a href="/auth/logout"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium
                      text-slate-400 hover:bg-red-900/40 hover:text-red-400 transition-colors">
                <?= navIcon('logout') ?>
                Cerrar Sesión
            </a>
        </div>
    </nav>

    <div class="absolute bottom-4 left-4 right-4">
        <div class="bg-slate-900 rounded-lg px-3 py-2.5 flex items-center gap-3">
            <div class="w-8 h-8 bg-brand/20 rounded-full flex items-center justify-center flex-shrink-0">
                <span class="text-brand text-xs font-bold">
                    <?= strtoupper(substr($_SESSION['name'] ?? 'U', 0, 1)) ?>
                </span>
            </div>
            <div class="min-w-0">
                <p class="text-xs font-medium text-white truncate"><?= e($_SESSION['name'] ?? '') ?></p>
                <p class="text-xs text-slate-500 capitalize"><?= e($_SESSION['role'] ?? '') ?></p>
            </div>
        </div>
    </div>
</aside>

<!-- ── OVERLAY MÓVIL ─────────────────────────────── -->
<div id="overlay" class="fixed inset-0 bg-black/60 z-40 lg:hidden hidden"
     onclick="toggleSidebar()"></div>

<!-- â”€â”€ MAIN CONTENT â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ -->
<div class="flex-1 lg:ml-64 flex flex-col min-h-screen">

    <!-- Header -->
    <header class="sticky top-0 z-30 bg-[#0f172a]/80 backdrop-blur border-b border-slate-800
                   flex items-center justify-between px-6 py-4">
        <div class="flex items-center gap-4">
            <button onclick="toggleSidebar()"
                    class="lg:hidden p-2 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
            <h1 class="text-lg font-semibold"><?= e($title ?? '') ?></h1>
        </div>
        <span class="text-xs text-slate-500"><?= date('d M Y') ?></span>
    </header>

    <!-- Flash messages -->
    <?php $flash = getFlash(); if ($flash): ?>
    <div id="flash-msg"
         class="mx-6 mt-4 px-4 py-3 rounded-lg flex items-center gap-3 text-sm
                <?= $flash['type'] === 'success'
                    ? 'bg-brand/10 border border-brand/30 text-brand'
                    : 'bg-red-500/10 border border-red-500/30 text-red-400' ?>">
        <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
            <?= $flash['type'] === 'success'
                ? '<path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>'
                : '<path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>'
            ?>
        </svg>
        <?= e($flash['message']) ?>
        <button onclick="this.parentElement.remove()" class="ml-auto opacity-60 hover:opacity-100">âœ•</button>
    </div>
    <?php endif ?>

    <!-- Page content -->
    <main class="flex-1 px-6 py-6">
        <?php view($page, get_defined_vars()) ?>
    </main>

    <footer class="px-6 py-4 text-center text-xs text-slate-600 border-t border-slate-800">
        Gym Manager &copy; <?= date('Y') ?> &mdash; MF0492_3
    </footer>
</div>

<script src="/assets/js/app.js"></script>
</body>
</html>

<?php
function navIcon(string $name): string {
    $icons = [
        'grid'     => '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>',
        'fire'     => '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z"/></svg>',
        'calendar' => '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>',
        'users'    => '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>',
        'user'     => '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>',
        'logout'   => '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>',
        'payment'  => '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>',
        'trainer'  => '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>',
    ];
    return $icons[$name] ?? '';
}
