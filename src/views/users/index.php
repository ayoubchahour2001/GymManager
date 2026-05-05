<div class="flex items-center justify-between mb-6">
    <p class="text-slate-400 text-sm"><?= $pager['total'] ?? 0 ?> usuarios registrados</p>
</div>

<div class="bg-[#1e293b] border border-slate-700 rounded-xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-slate-700 text-left">
                    <th class="px-5 py-3.5 text-xs text-slate-400 font-medium">Usuario</th>
                    <th class="px-5 py-3.5 text-xs text-slate-400 font-medium">Rol</th>
                    <th class="px-5 py-3.5 text-xs text-slate-400 font-medium">Teléfono</th>
                    <th class="px-5 py-3.5 text-xs text-slate-400 font-medium">Estado</th>
                    <th class="px-5 py-3.5 text-xs text-slate-400 font-medium">Registro</th>
                    <th class="px-5 py-3.5"></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $u): ?>
                <tr class="border-b border-slate-800 hover:bg-slate-800/40 transition-colors">
                    <td class="px-5 py-3.5">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-brand/10 rounded-full flex items-center justify-center flex-shrink-0">
                                <span class="text-brand text-xs font-bold">
                                    <?= strtoupper(substr($u['name'], 0, 1)) ?>
                                </span>
                            </div>
                            <div>
                                <p class="font-medium text-white"><?= e($u['name']) ?></p>
                                <p class="text-xs text-slate-500"><?= e($u['email']) ?></p>
                            </div>
                        </div>
                    </td>
                    <td class="px-5 py-3.5">
                        <?php $roleColors = [
                            'admin'   => 'bg-purple-500/10 text-purple-400',
                            'trainer' => 'bg-orange-500/10 text-orange-400',
                            'client'  => 'bg-brand/10 text-brand',
                        ]; ?>
                        <span class="px-2 py-0.5 rounded-full text-xs capitalize
                                     <?= $roleColors[$u['role']] ?? 'bg-slate-700 text-slate-400' ?>">
                            <?= e($u['role']) ?>
                        </span>
                    </td>
                    <td class="px-5 py-3.5 text-slate-400"><?= e($u['phone'] ?: '—') ?></td>
                    <td class="px-5 py-3.5">
                        <span class="px-2 py-0.5 rounded-full text-xs
                                     <?= $u['active'] ? 'bg-brand/10 text-brand' : 'bg-slate-700 text-slate-400' ?>">
                            <?= $u['active'] ? 'Activo' : 'Inactivo' ?>
                        </span>
                    </td>
                    <td class="px-5 py-3.5 text-slate-500 text-xs"><?= formatDate($u['created_at'], 'd/m/Y') ?></td>
                    <td class="px-5 py-3.5">
                        <div class="flex items-center gap-2 justify-end">
                            <a href="/users/edit?id=<?= $u['user_id'] ?>"
                               class="px-3 py-1.5 bg-slate-700 hover:bg-slate-600 rounded-lg text-xs transition-colors">
                                Editar
                            </a>
                            <?php if ($u['user_id'] != currentUserId()): ?>
                            <form method="POST" action="/users/delete"
                                  onsubmit="return confirm('¿Desactivar a <?= e(addslashes($u['name'])) ?>?')">
                                <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                                <input type="hidden" name="id" value="<?= $u['user_id'] ?>">
                                <button type="submit"
                                        class="px-3 py-1.5 bg-red-500/10 hover:bg-red-500/20
                                               text-red-400 rounded-lg text-xs transition-colors">
                                    Desactivar
                                </button>
                            </form>
                            <?php endif ?>
                        </div>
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
