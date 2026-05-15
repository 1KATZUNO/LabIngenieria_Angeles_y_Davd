<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lab SOLID - BovWeight CR</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: ui-sans-serif, system-ui, sans-serif; }
        pre { white-space: pre-wrap; word-break: break-word; }
    </style>
</head>
<body class="bg-zinc-950 text-zinc-100 min-h-screen">

<div class="max-w-5xl mx-auto px-6 py-10">

    <header class="border-b border-zinc-800 pb-6 mb-8">
        <h1 class="text-3xl font-bold">Lab — Diagnóstico y Reparación SOLID</h1>
        <p class="text-zinc-400 mt-1">IF7100 · UCR Guanacaste · Prof. Alonso Chavarría · Estudiantes: Ángeles y David</p>
        <p class="text-sm text-zinc-500 mt-3">
            Cada sección dispara un endpoint real del API. El resultado JSON aparece bajo el formulario.
        </p>
    </header>

    {{-- SRP --}}
    <section class="mb-10">
        <h2 class="text-xl font-semibold text-emerald-400">1 · SRP — POST /api/animales</h2>
        <p class="text-sm text-zinc-400 mt-1 mb-3">
            Registra un animal. El servicio delega a <code>NotificadorRegistroEmail</code> y
            <code>GeneradorPdfRegistroAnimal</code> (cada uno con una sola razón para cambiar).
        </p>

        <form data-form data-method="POST" data-url="/api/animales"
              class="bg-zinc-900 rounded-lg p-4 space-y-3 border border-zinc-800">
            <div class="grid grid-cols-2 gap-3">
                <input name="numero_arete" placeholder="numero_arete" value="CR-001"
                       class="bg-zinc-800 px-3 py-2 rounded text-sm">
                <input name="nombre" placeholder="nombre" value="Lupita"
                       class="bg-zinc-800 px-3 py-2 rounded text-sm">
                <input name="peso_inicial_kg" type="number" step="0.01" placeholder="peso_inicial_kg" value="300"
                       class="bg-zinc-800 px-3 py-2 rounded text-sm">
                <input name="rancho_id" type="number" placeholder="rancho_id" value="10"
                       class="bg-zinc-800 px-3 py-2 rounded text-sm">
            </div>
            <button class="bg-emerald-600 hover:bg-emerald-500 px-4 py-2 rounded text-sm font-medium">
                Registrar animal
            </button>
            <pre data-result class="text-xs text-emerald-300 bg-black/40 rounded p-3 mt-2 hidden"></pre>
        </form>
    </section>

    {{-- OCP --}}
    <section class="mb-10">
        <h2 class="text-xl font-semibold text-sky-400">2 · OCP — Reportes</h2>
        <p class="text-sm text-zinc-400 mt-1 mb-3">
            <code>ReporteService</code> no tiene <code>switch</code>. Cada tipo es una clase
            que implementa <code>GeneradorReporte</code>. <code>ReporteResumenMensual</code>
            se agregó sin tocar el servicio.
        </p>

        <div class="flex flex-wrap gap-2">
            <a href="/api/reportes/tipos" target="_blank"
               class="bg-zinc-800 hover:bg-zinc-700 px-3 py-2 rounded text-sm">GET /api/reportes/tipos</a>
            <a href="/api/reportes/inventario/rancho/10" target="_blank"
               class="bg-zinc-800 hover:bg-zinc-700 px-3 py-2 rounded text-sm">GET inventario</a>
            <a href="/api/reportes/resumen_mensual/rancho/10" target="_blank"
               class="bg-zinc-800 hover:bg-zinc-700 px-3 py-2 rounded text-sm">GET resumen_mensual</a>
            <a href="/api/reportes/progreso_peso/rancho/10" target="_blank"
               class="bg-zinc-800 hover:bg-zinc-700 px-3 py-2 rounded text-sm">GET progreso_peso</a>
        </div>
    </section>

    {{-- LSP --}}
    <section class="mb-10">
        <h2 class="text-xl font-semibold text-fuchsia-400">3 · LSP — Sin endpoint</h2>
        <p class="text-sm text-zinc-400 mt-1 mb-3">
            LSP es un cambio de jerarquía: <code>AnimalConPeso</code> implementa <code>Pesable</code>;
            <code>AnimalSinPesoInicial</code> no. El sistema de tipos impide pasarle un animal
            sin peso al <code>PesoController</code>. Se cubre con tests:
        </p>
        <pre class="text-xs text-zinc-300 bg-black/40 rounded p-3">php artisan test --filter=LspPesableTest</pre>
    </section>

    {{-- ISP --}}
    <section class="mb-10">
        <h2 class="text-xl font-semibold text-amber-400">4 · ISP — Sin endpoint</h2>
        <p class="text-sm text-zinc-400 mt-1 mb-3">
            5 interfaces segregadas: <code>LectorAnimal</code>, <code>EscritorAnimal</code>,
            <code>RegistradorPeso</code>, <code>GestorFotografias</code>, <code>EstadisticasRancho</code>.
            <code>ReportadorSoloLectura</code> implementa solo dos. Cero stubs.
        </p>
        <pre class="text-xs text-zinc-300 bg-black/40 rounded p-3">php artisan test --filter=IspInterfacesSegregadasTest</pre>
    </section>

    {{-- DIP --}}
    <section class="mb-10">
        <h2 class="text-xl font-semibold text-rose-400">5 · DIP — POST /api/estimaciones</h2>
        <p class="text-sm text-zinc-400 mt-1 mb-3">
            <code>EstimadorPesoService</code> depende de <code>EstimadorPesoCliente</code>,
            no de HTTP. En producción usa <code>EstimadorPesoHttpCliente</code>; en tests,
            <code>EstimadorPesoFakeCliente</code>.
            <br>
            <span class="text-amber-400">Nota:</span> sin servidor YOLOv8 corriendo este endpoint devuelve 502
            — es lo esperado y demuestra que el servicio de negocio no se entera de la falla.
        </p>

        <form data-form data-method="POST" data-url="/api/estimaciones"
              class="bg-zinc-900 rounded-lg p-4 space-y-3 border border-zinc-800">
            <div class="grid grid-cols-2 gap-3">
                <input name="animal_id" type="number" placeholder="animal_id" value="1"
                       class="bg-zinc-800 px-3 py-2 rounded text-sm">
                <input name="urls_fotos[]" placeholder="url foto" value="https://example.com/a.jpg"
                       class="bg-zinc-800 px-3 py-2 rounded text-sm">
            </div>
            <button class="bg-rose-600 hover:bg-rose-500 px-4 py-2 rounded text-sm font-medium">
                Estimar peso
            </button>
            <pre data-result class="text-xs text-rose-300 bg-black/40 rounded p-3 mt-2 hidden"></pre>
        </form>
    </section>

    <footer class="text-zinc-500 text-xs border-t border-zinc-800 pt-4 mt-12">
        Tests: <code>php artisan test</code> · Rutas: <code>php artisan route:list</code>
    </footer>

</div>

<script>
    document.querySelectorAll('form[data-form]').forEach(form => {
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const url = form.dataset.url;
            const method = form.dataset.method || 'POST';
            const result = form.querySelector('[data-result]');

            const payload = {};
            new FormData(form).forEach((v, k) => {
                if (k.endsWith('[]')) {
                    const key = k.slice(0, -2);
                    payload[key] ??= [];
                    payload[key].push(v);
                } else if (v === '' || v === null) {
                    return;
                } else if (!isNaN(Number(v)) && form.querySelector(`[name="${k}"]`).type === 'number') {
                    payload[k] = Number(v);
                } else {
                    payload[k] = v;
                }
            });

            result.classList.remove('hidden');
            result.textContent = 'Enviando...';

            try {
                const res = await fetch(url, {
                    method,
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify(payload),
                });
                const text = await res.text();
                try {
                    result.textContent = `HTTP ${res.status}\n` + JSON.stringify(JSON.parse(text), null, 2);
                } catch {
                    result.textContent = `HTTP ${res.status}\n` + text;
                }
            } catch (err) {
                result.textContent = 'Error: ' + err.message;
            }
        });
    });
</script>

</body>
</html>
