<div class="max-w-3xl mx-auto">
<div class="grid grid-cols-1 md:grid-cols-5 gap-6">

    <!-- Formulario tarjeta -->
    <div class="md:col-span-3">
        <div class="bg-[#1e293b] border border-slate-700 rounded-xl p-6">
            <h2 class="text-base font-semibold mb-5 flex items-center gap-2">
                <svg class="w-4 h-4 text-brand" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                </svg>
                Datos de pago
            </h2>

            <!-- Tarjeta visual -->
            <div class="relative h-44 rounded-2xl p-5 mb-6 overflow-hidden select-none"
                 id="cardVisual"
                 style="background: linear-gradient(135deg, #1e3a5f 0%, #0f2240 50%, #1a1a2e 100%);
                        box-shadow: 0 20px 60px rgba(0,0,0,.5);">
                <div class="absolute inset-0 opacity-10"
                     style="background: repeating-linear-gradient(45deg,transparent,transparent 10px,rgba(255,255,255,.05) 10px,rgba(255,255,255,.05) 20px)">
                </div>
                <!-- Chip -->
                <div class="w-10 h-7 rounded-md mb-4"
                     style="background: linear-gradient(135deg, #d4a017, #f0c040);"></div>
                <!-- Número -->
                <p class="font-mono text-lg tracking-widest text-white/90 mb-3" id="cardNumDisplay">
                    •••• •••• •••• ••••
                </p>
                <div class="flex justify-between items-end">
                    <div>
                        <p class="text-xs text-white/40 mb-0.5">TITULAR</p>
                        <p class="text-sm font-medium text-white/80 uppercase tracking-wide" id="cardNameDisplay">
                            NOMBRE TITULAR
                        </p>
                    </div>
                    <div class="text-right">
                        <p class="text-xs text-white/40 mb-0.5">VENCE</p>
                        <p class="text-sm font-medium text-white/80" id="cardExpDisplay">MM/AA</p>
                    </div>
                </div>
                <!-- Logo visa simulado -->
                <div class="absolute top-5 right-5 flex gap-1">
                    <div class="w-7 h-7 rounded-full bg-red-500 opacity-80"></div>
                    <div class="w-7 h-7 rounded-full bg-yellow-400 opacity-80 -ml-3"></div>
                </div>
            </div>

            <form method="POST" action="/checkout/process" id="checkoutForm">
                <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                <input type="hidden" name="class_id" value="<?= $class['class_id'] ?>">

                <div class="space-y-4">
                    <div>
                        <label class="block text-xs text-slate-400 mb-1.5">Número de tarjeta</label>
                        <input type="text" name="card_number" id="cardNumber"
                               maxlength="19" placeholder="1234 5678 9012 3456" required
                               class="w-full bg-slate-900 border border-slate-600 rounded-lg px-4 py-3
                                      font-mono text-sm focus:outline-none focus:border-brand transition-colors
                                      tracking-widest">
                    </div>

                    <div>
                        <label class="block text-xs text-slate-400 mb-1.5">Nombre del titular</label>
                        <input type="text" name="card_name" id="cardName"
                               placeholder="JUAN GARCIA" required
                               class="w-full bg-slate-900 border border-slate-600 rounded-lg px-4 py-3
                                      text-sm focus:outline-none focus:border-brand transition-colors uppercase">
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs text-slate-400 mb-1.5">Fecha de vencimiento</label>
                            <input type="text" name="card_expiry" id="cardExpiry"
                                   maxlength="5" placeholder="MM/AA" required
                                   class="w-full bg-slate-900 border border-slate-600 rounded-lg px-4 py-3
                                          font-mono text-sm focus:outline-none focus:border-brand transition-colors
                                          tracking-widest">
                        </div>
                        <div>
                            <label class="block text-xs text-slate-400 mb-1.5">CVV</label>
                            <input type="password" name="card_cvv" id="cardCvv"
                                   maxlength="4" placeholder="•••" required
                                   class="w-full bg-slate-900 border border-slate-600 rounded-lg px-4 py-3
                                          font-mono text-sm focus:outline-none focus:border-brand transition-colors
                                          tracking-widest">
                        </div>
                    </div>
                </div>

                <!-- Métodos aceptados -->
                <div class="flex items-center gap-2 mt-4 mb-5">
                    <span class="text-xs text-slate-500">Aceptamos:</span>
                    <span class="px-2 py-0.5 bg-blue-600/20 border border-blue-500/30 rounded text-xs text-blue-400 font-bold">VISA</span>
                    <span class="px-2 py-0.5 bg-red-600/20 border border-red-500/30 rounded text-xs text-red-400 font-bold">MC</span>
                    <span class="px-2 py-0.5 bg-slate-600/40 border border-slate-500/30 rounded text-xs text-slate-400 font-bold">AMEX</span>
                    <div class="flex items-center gap-1 ml-auto text-xs text-slate-500">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                        Pago seguro
                    </div>
                </div>

                <button type="submit" id="payBtn"
                        class="w-full py-3.5 bg-brand hover:bg-green-600 text-white font-semibold
                               rounded-xl transition-all text-sm flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                    Pagar € <?= number_format((float)$class['price'], 2) ?>
                </button>

                <a href="/classes"
                   class="block text-center mt-3 text-sm text-slate-500 hover:text-slate-300 transition-colors">
                    ← Cancelar y volver
                </a>
            </form>
        </div>
    </div>

    <!-- Resumen del pedido -->
    <div class="md:col-span-2 space-y-4">
        <div class="bg-[#1e293b] border border-slate-700 rounded-xl p-5">
            <h3 class="text-sm font-semibold mb-4 text-slate-300">Resumen del pedido</h3>

            <div class="flex items-start gap-3 pb-4 border-b border-slate-700">
                <div class="w-10 h-10 bg-brand/10 rounded-lg flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-brand" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z"/>
                    </svg>
                </div>
                <div class="min-w-0">
                    <p class="font-medium text-sm"><?= e($class['class_name']) ?></p>
                    <p class="text-xs text-slate-500 mt-0.5">
                        <?= formatDate($class['schedule']) ?>
                    </p>
                    <p class="text-xs text-slate-500">
                        <?= e($class['location']) ?> · <?= $class['duration_minutes'] ?> min
                    </p>
                </div>
            </div>

            <div class="py-3 border-b border-slate-700 space-y-2 text-sm">
                <div class="flex justify-between text-slate-400">
                    <span>Entrenador</span>
                    <span><?= e($class['trainer_name']) ?></span>
                </div>
                <div class="flex justify-between text-slate-400">
                    <span>Plazas disponibles</span>
                    <span class="text-brand"><?= $class['available_spots'] ?></span>
                </div>
                <div class="flex justify-between text-slate-400">
                    <span>Precio clase</span>
                    <span>€ <?= number_format((float)$class['price'], 2) ?></span>
                </div>
            </div>

            <div class="pt-3 flex justify-between items-center">
                <span class="font-semibold">Total</span>
                <span class="text-xl font-bold text-brand">€ <?= number_format((float)$class['price'], 2) ?></span>
            </div>
        </div>

        <!-- Info seguridad -->
        <div class="bg-brand/5 border border-brand/20 rounded-xl p-4">
            <div class="flex items-start gap-3">
                <svg class="w-4 h-4 text-brand mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                </svg>
                <div class="text-xs text-slate-400 leading-relaxed">
                    Pago simulado para demostración. Los datos de tarjeta no se almacenan.
                </div>
            </div>
        </div>
    </div>

</div>
</div>

<script>
// ── Tarjeta interactiva ────────────────────────────────────
const numInput  = document.getElementById('cardNumber');
const nameInput = document.getElementById('cardName');
const expInput  = document.getElementById('cardExpiry');

const numDisplay  = document.getElementById('cardNumDisplay');
const nameDisplay = document.getElementById('cardNameDisplay');
const expDisplay  = document.getElementById('cardExpDisplay');

numInput.addEventListener('input', e => {
    let v = e.target.value.replace(/\D/g, '').slice(0, 16);
    e.target.value = v.replace(/(.{4})/g, '$1 ').trim();
    numDisplay.textContent = (v + '0000000000000000').slice(0,16)
        .replace(/(.{4})/g, '$1 ').trim().replace(/\d/g, (d,i) => i < v.length ? d : '•');
});

nameInput.addEventListener('input', e => {
    nameDisplay.textContent = e.target.value.toUpperCase() || 'NOMBRE TITULAR';
});

expInput.addEventListener('input', e => {
    let v = e.target.value.replace(/\D/g, '').slice(0, 4);
    if (v.length >= 2) v = v.slice(0,2) + '/' + v.slice(2);
    e.target.value = v;
    expDisplay.textContent = v || 'MM/AA';
});

// ── Submit con animación ───────────────────────────────────
document.getElementById('checkoutForm').addEventListener('submit', function(e) {
    const btn = document.getElementById('payBtn');
    btn.innerHTML = '<svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg> Procesando...';
    btn.disabled = true;
});
</script>
