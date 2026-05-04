<?php
$content = ''; ob_start();
?>
<div class="bg-[#1e293b] rounded-2xl border border-slate-700 p-8">
    <h2 class="text-xl font-semibold mb-6">Iniciar Sesión</h2>

    <?php if (!empty($errors ?? [])): ?>
    <div class="mb-4 p-3 bg-red-500/10 border border-red-500/30 rounded-lg text-red-400 text-sm space-y-1">
        <?php foreach ($errors as $err): ?>
            <p>• <?= e($err) ?></p>
        <?php endforeach ?>
    </div>
    <?php endif ?>

    <form method="POST" action="/auth/login" class="space-y-4">
        <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">

        <div>
            <label class="block text-sm text-slate-400 mb-1.5">Email</label>
            <input type="email" name="email" value="<?= e($email ?? '') ?>" required
                   class="w-full bg-slate-900 border border-slate-600 rounded-lg px-4 py-2.5 text-sm
                          focus:outline-none focus:border-[#22c55e] transition-colors"
                   placeholder="admin@gymmanager.com">
        </div>

        <div>
            <label class="block text-sm text-slate-400 mb-1.5">Contraseña</label>
            <input type="password" name="password" required
                   class="w-full bg-slate-900 border border-slate-600 rounded-lg px-4 py-2.5 text-sm
                          focus:outline-none focus:border-[#22c55e] transition-colors"
                   placeholder="••••••••">
        </div>

        <button type="submit"
                class="w-full bg-[#22c55e] hover:bg-[#16a34a] text-white font-medium py-2.5
                       rounded-lg transition-colors text-sm">
            Entrar
        </button>
    </form>

    <p class="text-center text-sm text-slate-500 mt-6">
        ¿No tienes cuenta?
        <a href="/auth/register" class="text-[#22c55e] hover:underline">Regístrate</a>
    </p>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/auth.php';
