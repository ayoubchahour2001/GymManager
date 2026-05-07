<?php $isEdit = !empty($trainer['trainer_id']); ?>

<div class="max-w-xl">
    <?php if (!empty($errors ?? [])): ?>
    <div class="mb-5 p-4 bg-red-500/10 border border-red-500/30 rounded-lg text-red-400 text-sm space-y-1">
        <?php foreach ($errors as $err): ?>
            <p>• <?= e($err) ?></p>
        <?php endforeach ?>
    </div>
    <?php endif ?>

    <form method="POST" action="/trainers/<?= $isEdit ? 'update' : 'store' ?>"
          class="bg-[#1e293b] border border-slate-700 rounded-xl p-6 space-y-5">
        <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
        <?php if ($isEdit): ?>
        <input type="hidden" name="id" value="<?= $trainer['trainer_id'] ?>">
        <?php endif ?>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

            <div class="sm:col-span-2">
                <label class="block text-sm text-slate-400 mb-1.5">Nombre completo *</label>
                <input type="text" name="name" required value="<?= e($trainer['name'] ?? '') ?>"
                       class="w-full bg-slate-900 border border-slate-600 rounded-lg px-4 py-2.5 text-sm
                              focus:outline-none focus:border-brand transition-colors">
            </div>

            <div>
                <label class="block text-sm text-slate-400 mb-1.5">Email *</label>
                <input type="email" name="email" required value="<?= e($trainer['email'] ?? '') ?>"
                       class="w-full bg-slate-900 border border-slate-600 rounded-lg px-4 py-2.5 text-sm
                              focus:outline-none focus:border-brand transition-colors">
            </div>

            <div>
                <label class="block text-sm text-slate-400 mb-1.5">Teléfono</label>
                <input type="tel" name="phone" value="<?= e($trainer['phone'] ?? '') ?>"
                       class="w-full bg-slate-900 border border-slate-600 rounded-lg px-4 py-2.5 text-sm
                              focus:outline-none focus:border-brand transition-colors">
            </div>

            <div>
                <label class="block text-sm text-slate-400 mb-1.5">Especialización *</label>
                <input type="text" name="specialization" required
                       value="<?= e($trainer['specialization'] ?? '') ?>"
                       placeholder="Yoga, CrossFit, Spinning..."
                       class="w-full bg-slate-900 border border-slate-600 rounded-lg px-4 py-2.5 text-sm
                              focus:outline-none focus:border-brand transition-colors">
            </div>

            <div>
                <label class="block text-sm text-slate-400 mb-1.5">Años de experiencia</label>
                <input type="number" name="experience_years" min="0" max="50"
                       value="<?= e($trainer['experience_years'] ?? 0) ?>"
                       class="w-full bg-slate-900 border border-slate-600 rounded-lg px-4 py-2.5 text-sm
                              focus:outline-none focus:border-brand transition-colors">
            </div>

            <div class="sm:col-span-2">
                <label class="block text-sm text-slate-400 mb-1.5">Biografía</label>
                <textarea name="bio" rows="3"
                          class="w-full bg-slate-900 border border-slate-600 rounded-lg px-4 py-2.5 text-sm
                                 focus:outline-none focus:border-brand transition-colors resize-none"
                          placeholder="Describe la experiencia del entrenador..."><?= e($trainer['bio'] ?? '') ?></textarea>
            </div>

            <div class="sm:col-span-2 border-t border-slate-700 pt-4">
                <?php if ($isEdit): ?>
                <p class="text-xs text-slate-500 mb-3">Dejar en blanco para mantener la contraseña actual.</p>
                <?php endif ?>
                <label class="block text-sm text-slate-400 mb-1.5">
                    <?= $isEdit ? 'Nueva contraseña' : 'Contraseña *' ?>
                </label>
                <input type="password" name="password" <?= $isEdit ? '' : 'required' ?> minlength="8"
                       class="w-full bg-slate-900 border border-slate-600 rounded-lg px-4 py-2.5 text-sm
                              focus:outline-none focus:border-brand transition-colors"
                       placeholder="Mínimo 8 caracteres">
            </div>

            <?php if ($isEdit): ?>
            <div>
                <label class="block text-sm text-slate-400 mb-1.5">Estado</label>
                <select name="active"
                        class="w-full bg-slate-900 border border-slate-600 rounded-lg px-4 py-2.5 text-sm
                               focus:outline-none focus:border-brand transition-colors">
                    <option value="1" <?= ($trainer['active'] ?? 1) ? 'selected' : '' ?>>Activo</option>
                    <option value="0" <?= !($trainer['active'] ?? 1) ? 'selected' : '' ?>>Inactivo</option>
                </select>
            </div>
            <?php endif ?>
        </div>

        <div class="flex gap-3 pt-2">
            <button type="submit"
                    class="px-6 py-2.5 bg-brand hover:bg-green-600 text-white text-sm font-medium
                           rounded-lg transition-colors">
                <?= $isEdit ? 'Guardar cambios' : 'Crear Entrenador' ?>
            </button>
            <a href="/trainers"
               class="px-6 py-2.5 bg-slate-700 hover:bg-slate-600 text-sm font-medium rounded-lg transition-colors">
                Cancelar
            </a>
        </div>
    </form>
</div>
