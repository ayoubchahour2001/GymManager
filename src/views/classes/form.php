<?php $isEdit = !empty($class['class_id']); ?>

<div class="max-w-2xl">
    <?php if (!empty($errors ?? [])): ?>
    <div class="mb-5 p-4 bg-red-500/10 border border-red-500/30 rounded-lg text-red-400 text-sm space-y-1">
        <?php foreach ($errors as $err): ?>
            <p>• <?= e($err) ?></p>
        <?php endforeach ?>
    </div>
    <?php endif ?>

    <form method="POST" action="/classes/<?= $isEdit ? 'update' : 'store' ?>"
          class="bg-[#1e293b] border border-slate-700 rounded-xl p-6 space-y-5">
        <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
        <?php if ($isEdit): ?>
        <input type="hidden" name="id" value="<?= $class['class_id'] ?>">
        <?php endif ?>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div class="sm:col-span-2">
                <label class="block text-sm text-slate-400 mb-1.5">Nombre de la clase *</label>
                <input type="text" name="name" required
                       value="<?= e($class['name'] ?? $class['class_name'] ?? '') ?>"
                       class="w-full bg-slate-900 border border-slate-600 rounded-lg px-4 py-2.5 text-sm
                              focus:outline-none focus:border-brand transition-colors"
                       placeholder="Yoga, CrossFit, Spinning...">
            </div>

            <div>
                <label class="block text-sm text-slate-400 mb-1.5">Entrenador *</label>
                <select name="trainer_id" required
                        class="w-full bg-slate-900 border border-slate-600 rounded-lg px-4 py-2.5 text-sm
                               focus:outline-none focus:border-brand transition-colors">
                    <option value="">— Seleccionar —</option>
                    <?php foreach ($trainers as $t): ?>
                    <option value="<?= $t['trainer_id'] ?>"
                        <?= ($class['trainer_id'] ?? 0) == $t['trainer_id'] ? 'selected' : '' ?>>
                        <?= e($t['name']) ?> · <?= e($t['specialization']) ?>
                    </option>
                    <?php endforeach ?>
                </select>
            </div>

            <div>
                <label class="block text-sm text-slate-400 mb-1.5">Fecha y hora *</label>
                <input type="datetime-local" name="schedule" required
                       value="<?= $class ? date('Y-m-d\TH:i', strtotime($class['schedule'] ?? 'now')) : '' ?>"
                       class="w-full bg-slate-900 border border-slate-600 rounded-lg px-4 py-2.5 text-sm
                              focus:outline-none focus:border-brand transition-colors">
            </div>

            <div>
                <label class="block text-sm text-slate-400 mb-1.5">Precio (€) *</label>
                <input type="number" name="price" min="0" step="0.01" required
                       value="<?= e($class['price'] ?? '0.00') ?>"
                       class="w-full bg-slate-900 border border-slate-600 rounded-lg px-4 py-2.5 text-sm
                              focus:outline-none focus:border-brand transition-colors"
                       placeholder="9.99">
            </div>

            <div>
                <label class="block text-sm text-slate-400 mb-1.5">Capacidad *</label>
                <input type="number" name="capacity" min="1" max="200" required
                       value="<?= e($class['capacity'] ?? 20) ?>"
                       class="w-full bg-slate-900 border border-slate-600 rounded-lg px-4 py-2.5 text-sm
                              focus:outline-none focus:border-brand transition-colors">
            </div>

            <div>
                <label class="block text-sm text-slate-400 mb-1.5">Duración (min) *</label>
                <input type="number" name="duration_minutes" min="15" max="240" required
                       value="<?= e($class['duration_minutes'] ?? 60) ?>"
                       class="w-full bg-slate-900 border border-slate-600 rounded-lg px-4 py-2.5 text-sm
                              focus:outline-none focus:border-brand transition-colors">
            </div>

            <div class="sm:col-span-2">
                <label class="block text-sm text-slate-400 mb-1.5">Localización</label>
                <input type="text" name="location"
                       value="<?= e($class['location'] ?? 'Sala Principal') ?>"
                       class="w-full bg-slate-900 border border-slate-600 rounded-lg px-4 py-2.5 text-sm
                              focus:outline-none focus:border-brand transition-colors">
            </div>

            <div class="sm:col-span-2">
                <label class="block text-sm text-slate-400 mb-1.5">Descripción</label>
                <textarea name="description" rows="3"
                          class="w-full bg-slate-900 border border-slate-600 rounded-lg px-4 py-2.5 text-sm
                                 focus:outline-none focus:border-brand transition-colors resize-none"
                          placeholder="Describe la clase..."><?= e($class['description'] ?? '') ?></textarea>
            </div>

            <?php if ($isEdit): ?>
            <div>
                <label class="block text-sm text-slate-400 mb-1.5">Estado</label>
                <select name="active"
                        class="w-full bg-slate-900 border border-slate-600 rounded-lg px-4 py-2.5 text-sm
                               focus:outline-none focus:border-brand transition-colors">
                    <option value="1" <?= ($class['active'] ?? 1) ? 'selected' : '' ?>>Activa</option>
                    <option value="0" <?= !($class['active'] ?? 1) ? 'selected' : '' ?>>Inactiva</option>
                </select>
            </div>
            <?php endif ?>
        </div>

        <div class="flex gap-3 pt-2">
            <button type="submit"
                    class="px-6 py-2.5 bg-brand hover:bg-green-600 text-white text-sm font-medium
                           rounded-lg transition-colors">
                <?= $isEdit ? 'Actualizar Clase' : 'Crear Clase' ?>
            </button>
            <a href="/classes"
               class="px-6 py-2.5 bg-slate-700 hover:bg-slate-600 text-sm font-medium
                      rounded-lg transition-colors">
                Cancelar
            </a>
        </div>
    </form>
</div>
