<div class="flex items-center justify-between mb-6">
    <p class="text-slate-400 text-sm"><?= count($trainers) ?> entrenador(es)</p>
    <a href="/trainers/create"
       class="flex items-center gap-2 bg-brand hover:bg-green-600 text-white text-sm
              font-medium px-4 py-2 rounded-lg transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Nuevo Entrenador
    </a>
</div>

<?php if (empty($trainers)): ?>
<div class="text-center py-20 text-slate-500">
    <svg class="w-12 h-12 mx-auto mb-3 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
              d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
    </svg>
    <p class="font-medium">No hay entrenadores</p>
    <p class="text-sm mt-1">Crea el primer entrenador para poder asignar clases.</p>
    <a href="/trainers/create"
       class="inline-block mt-4 px-4 py-2 bg-brand text-white text-sm rounded-lg hover:bg-green-600">
        Crear entrenador
    </a>
</div>
<?php else: ?>
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
    <?php foreach ($trainers as $t): ?>
    <div class="bg-[#1e293b] border border-slate-700 rounded-xl p-5 flex flex-col gap-4
                hover:border-slate-600 transition-colors">
        <div class="flex items-center gap-3">
            <div class="w-12 h-12 bg-brand/10 rounded-full flex items-center justify-center flex-shrink-0">
                <span class="text-brand text-lg font-bold">
                    <?= strtoupper(substr($t['name'], 0, 1)) ?>
                </span>
            </div>
            <div class="min-w-0">
                <p class="font-semibold truncate"><?= e($t['name']) ?></p>
                <p class="text-xs text-slate-500 truncate"><?= e($t['email']) ?></p>
            </div>
            <span class="ml-auto flex-shrink-0 px-2 py-0.5 rounded-full text-xs
                         <?= $t['active'] ? 'bg-brand/10 text-brand' : 'bg-slate-700 text-slate-400' ?>">
                <?= $t['active'] ? 'Activo' : 'Inactivo' ?>
            </span>
        </div>

        <div class="space-y-1.5 text-sm text-slate-400">
            <div class="flex items-center gap-2">
                <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                </svg>
                <?= e($t['specialization']) ?>
            </div>
            <div class="flex items-center gap-2">
                <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <?= $t['experience_years'] ?> años de experiencia
            </div>
            <div class="flex items-center gap-2">
                <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z"/>
                </svg>
                <?= $t['class_count'] ?> clase(s) activa(s)
            </div>
        </div>

        <?php if ($t['bio']): ?>
        <p class="text-xs text-slate-500 line-clamp-2"><?= e($t['bio']) ?></p>
        <?php endif ?>

        <div class="flex gap-2 pt-1 border-t border-slate-800">
            <a href="/trainers/edit?id=<?= $t['trainer_id'] ?>"
               class="flex-1 text-center py-1.5 bg-slate-700 hover:bg-slate-600 text-sm rounded-lg transition-colors">
                Editar
            </a>
            <?php if ($t['active']): ?>
            <form method="POST" action="/trainers/delete"
                  onsubmit="return confirm('¿Desactivar a <?= e(addslashes($t['name'])) ?>?')">
                <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                <input type="hidden" name="id" value="<?= $t['trainer_id'] ?>">
                <button type="submit"
                        class="px-3 py-1.5 bg-red-500/10 hover:bg-red-500/20 text-red-400 rounded-lg text-sm transition-colors">
                    Desactivar
                </button>
            </form>
            <?php endif ?>
        </div>
    </div>
    <?php endforeach ?>
</div>
<?php endif ?>
