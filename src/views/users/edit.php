<div class="max-w-xl">
    <?php if (!empty($errors ?? [])): ?>
    <div class="mb-5 p-4 bg-red-500/10 border border-red-500/30 rounded-lg text-red-400 text-sm space-y-1">
        <?php foreach ($errors as $err): ?>
            <p>• <?= e($err) ?></p>
        <?php endforeach ?>
    </div>
    <?php endif ?>

    <form method="POST" action="/users/update"
          class="bg-[#1e293b] border border-slate-700 rounded-xl p-6 space-y-5">
        <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
        <input type="hidden" name="id" value="<?= $user['user_id'] ?>">

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div class="sm:col-span-2">
                <label class="block text-sm text-slate-400 mb-1.5">Nombre *</label>
                <input type="text" name="name" required value="<?= e($user['name']) ?>"
                       class="w-full bg-slate-900 border border-slate-600 rounded-lg px-4 py-2.5 text-sm
                              focus:outline-none focus:border-brand transition-colors">
            </div>

            <div>
                <label class="block text-sm text-slate-400 mb-1.5">Email *</label>
                <input type="email" name="email" required value="<?= e($user['email']) ?>"
                       class="w-full bg-slate-900 border border-slate-600 rounded-lg px-4 py-2.5 text-sm
                              focus:outline-none focus:border-brand transition-colors">
            </div>

            <div>
                <label class="block text-sm text-slate-400 mb-1.5">Teléfono</label>
                <input type="tel" name="phone" value="<?= e($user['phone'] ?? '') ?>"
                       class="w-full bg-slate-900 border border-slate-600 rounded-lg px-4 py-2.5 text-sm
                              focus:outline-none focus:border-brand transition-colors">
            </div>

            <div>
                <label class="block text-sm text-slate-400 mb-1.5">Rol *</label>
                <select name="role_id"
                        class="w-full bg-slate-900 border border-slate-600 rounded-lg px-4 py-2.5 text-sm
                               focus:outline-none focus:border-brand transition-colors">
                    <?php foreach ($roles as $role): ?>
                    <option value="<?= $role['role_id'] ?>"
                        <?= $user['role_id'] == $role['role_id'] ? 'selected' : '' ?>>
                        <?= ucfirst(e($role['role_name'])) ?>
                    </option>
                    <?php endforeach ?>
                </select>
            </div>

            <div>
                <label class="block text-sm text-slate-400 mb-1.5">Estado</label>
                <select name="active"
                        class="w-full bg-slate-900 border border-slate-600 rounded-lg px-4 py-2.5 text-sm
                               focus:outline-none focus:border-brand transition-colors">
                    <option value="1" <?= $user['active'] ? 'selected' : '' ?>>Activo</option>
                    <option value="0" <?= !$user['active'] ? 'selected' : '' ?>>Inactivo</option>
                </select>
            </div>

            <div class="sm:col-span-2 border-t border-slate-700 pt-4">
                <p class="text-xs text-slate-500 mb-3">Dejar en blanco para mantener la contraseña actual.</p>
                <label class="block text-sm text-slate-400 mb-1.5">Nueva contraseña</label>
                <input type="password" name="password" minlength="8"
                       class="w-full bg-slate-900 border border-slate-600 rounded-lg px-4 py-2.5 text-sm
                              focus:outline-none focus:border-brand transition-colors"
                       placeholder="Mínimo 8 caracteres">
            </div>
        </div>

        <div class="flex gap-3 pt-2">
            <button type="submit"
                    class="px-6 py-2.5 bg-brand hover:bg-green-600 text-white text-sm font-medium
                           rounded-lg transition-colors">
                Guardar cambios
            </button>
            <a href="/users"
               class="px-6 py-2.5 bg-slate-700 hover:bg-slate-600 text-sm font-medium rounded-lg transition-colors">
                Cancelar
            </a>
        </div>
    </form>
</div>
