<?php
$content = ''; ob_start();
?>
<div class="bg-[#1e293b] rounded-2xl border border-slate-700 p-8">
    <h2 class="text-xl font-semibold mb-6">Crear Cuenta</h2>

    <?php if (!empty($errors ?? [])): ?>
    <div class="mb-4 p-3 bg-red-500/10 border border-red-500/30 rounded-lg text-red-400 text-sm space-y-1">
        <?php foreach ($errors as $err): ?>
            <p>• <?= e($err) ?></p>
        <?php endforeach ?>
    </div>
    <?php endif ?>

    <form method="POST" action="/auth/register" class="space-y-4">
        <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">

        <!-- Tipo de cuenta -->
        <div>
            <label class="block text-sm text-slate-400 mb-2">Tipo de cuenta</label>
            <div class="grid grid-cols-2 gap-3">
                <label class="cursor-pointer">
                    <input type="radio" name="role" value="client" class="sr-only"
                           <?= (($role ?? 'client') !== 'trainer') ? 'checked' : '' ?>>
                    <div class="role-card flex items-center gap-3 px-4 py-3 rounded-xl border-2 transition-all
                                <?= (($role ?? 'client') !== 'trainer') ? 'border-[#22c55e] bg-[#22c55e]/10' : 'border-slate-600' ?>">
                        <span class="text-2xl">🙋</span>
                        <div>
                            <p class="text-sm font-semibold text-white">Cliente</p>
                            <p class="text-xs text-slate-400">Reserva clases</p>
                        </div>
                    </div>
                </label>
                <label class="cursor-pointer">
                    <input type="radio" name="role" value="trainer" class="sr-only"
                           <?= (($role ?? '') === 'trainer') ? 'checked' : '' ?>>
                    <div class="role-card flex items-center gap-3 px-4 py-3 rounded-xl border-2 transition-all
                                <?= (($role ?? '') === 'trainer') ? 'border-[#22c55e] bg-[#22c55e]/10' : 'border-slate-600' ?>">
                        <span class="text-2xl">🏋️</span>
                        <div>
                            <p class="text-sm font-semibold text-white">Entrenador</p>
                            <p class="text-xs text-slate-400">Gestiona clases</p>
                        </div>
                    </div>
                </label>
            </div>
        </div>

        <div>
            <label class="block text-sm text-slate-400 mb-1.5">Nombre completo</label>
            <input type="text" name="name" value="<?= e($name ?? '') ?>" required
                   class="w-full bg-slate-900 border border-slate-600 rounded-lg px-4 py-2.5 text-sm
                          focus:outline-none focus:border-[#22c55e] transition-colors"
                   placeholder="Juan García">
        </div>

        <div>
            <label class="block text-sm text-slate-400 mb-1.5">Email</label>
            <input type="email" name="email" value="<?= e($email ?? '') ?>" required
                   class="w-full bg-slate-900 border border-slate-600 rounded-lg px-4 py-2.5 text-sm
                          focus:outline-none focus:border-[#22c55e] transition-colors"
                   placeholder="tu@email.com">
        </div>

        <div>
            <label class="block text-sm text-slate-400 mb-1.5">Teléfono <span class="text-slate-600">(opcional)</span></label>
            <input type="tel" name="phone" value="<?= e($phone ?? '') ?>"
                   class="w-full bg-slate-900 border border-slate-600 rounded-lg px-4 py-2.5 text-sm
                          focus:outline-none focus:border-[#22c55e] transition-colors"
                   placeholder="+34 600 000 000">
        </div>

        <!-- Campos solo para entrenador -->
        <div id="trainerFields" class="<?= (($role ?? '') === 'trainer') ? '' : 'hidden' ?> space-y-4">
            <div>
                <label class="block text-sm text-slate-400 mb-1.5">Especialización</label>
                <input type="text" name="specialization" value="<?= e($specialization ?? '') ?>"
                       class="w-full bg-slate-900 border border-slate-600 rounded-lg px-4 py-2.5 text-sm
                              focus:outline-none focus:border-[#22c55e] transition-colors"
                       placeholder="Ej: Yoga, CrossFit, Pilates...">
            </div>
            <div>
                <label class="block text-sm text-slate-400 mb-1.5">Años de experiencia</label>
                <input type="number" name="experience_years" value="<?= e($experience_years ?? '0') ?>"
                       min="0" max="50"
                       class="w-full bg-slate-900 border border-slate-600 rounded-lg px-4 py-2.5 text-sm
                              focus:outline-none focus:border-[#22c55e] transition-colors">
            </div>
        </div>

        <div>
            <label class="block text-sm text-slate-400 mb-1.5">Contraseña</label>
            <input type="password" name="password" required minlength="8"
                   class="w-full bg-slate-900 border border-slate-600 rounded-lg px-4 py-2.5 text-sm
                          focus:outline-none focus:border-[#22c55e] transition-colors"
                   placeholder="Mínimo 8 caracteres">
        </div>

        <div>
            <label class="block text-sm text-slate-400 mb-1.5">Confirmar contraseña</label>
            <input type="password" name="password_confirm" required
                   class="w-full bg-slate-900 border border-slate-600 rounded-lg px-4 py-2.5 text-sm
                          focus:outline-none focus:border-[#22c55e] transition-colors"
                   placeholder="Repite tu contraseña">
        </div>

        <button type="submit"
                class="w-full bg-[#22c55e] hover:bg-[#16a34a] text-white font-medium py-2.5
                       rounded-lg transition-colors text-sm">
            Crear Cuenta
        </button>
    </form>

    <p class="text-center text-sm text-slate-500 mt-6">
        ¿Ya tienes cuenta?
        <a href="/auth/login" class="text-[#22c55e] hover:underline">Inicia sesión</a>
    </p>
</div>
<script>
(function(){
    const radios = document.querySelectorAll('input[name="role"]');
    const cards  = document.querySelectorAll('.role-card');
    const extra  = document.getElementById('trainerFields');
    function update(){
        const val = document.querySelector('input[name="role"]:checked')?.value;
        cards.forEach((c,i)=>{
            const on = radios[i].checked;
            c.classList.toggle('border-[#22c55e]', on);
            c.classList.toggle('bg-[#22c55e]/10',  on);
            c.classList.toggle('border-slate-600', !on);
        });
        extra.classList.toggle('hidden', val !== 'trainer');
    }
    radios.forEach(r => r.addEventListener('change', update));
})();
</script>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/auth.php';
