<?php

namespace App\Providers;

use App\Contracts\EstimadorPesoCliente;
use App\Contracts\GeneradorPdfRegistro;
use App\Contracts\NotificadorRegistro;
use App\Contracts\RepositorioPropietario;
use App\Infrastructure\EstimadorPesoHttpCliente;
use App\Notifications\NotificadorRegistroEmail;
use App\Pdf\GeneradorPdfRegistroAnimal;
use App\Repositories\RepositorioPropietarioDb;
use App\Reportes\ReporteCondicionCorporal;
use App\Reportes\ReporteInventario;
use App\Reportes\ReporteProgresoPeso;
use App\Reportes\ReporteResumenMensual;
use App\Services\ReporteService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // ── SRP ────────────────────────────────────────────────────
        $this->app->bind(RepositorioPropietario::class, RepositorioPropietarioDb::class);
        $this->app->bind(NotificadorRegistro::class, NotificadorRegistroEmail::class);
        $this->app->bind(GeneradorPdfRegistro::class, GeneradorPdfRegistroAnimal::class);

        // ── OCP ────────────────────────────────────────────────────
        $this->app->tag([
            ReporteProgresoPeso::class,
            ReporteCondicionCorporal::class,
            ReporteInventario::class,
            ReporteResumenMensual::class,
        ], 'reportes');

        $this->app->singleton(ReporteService::class, fn ($app) => new ReporteService(
            $app->tagged('reportes')
        ));

        // ── DIP ────────────────────────────────────────────────────
        // Por defecto: cliente HTTP real. En tests se sobreescribe con EstimadorPesoFakeCliente.
        $this->app->bind(EstimadorPesoCliente::class, fn ($app) => new EstimadorPesoHttpCliente(
            baseUrl: config('services.ml.url', 'http://localhost:5000'),
            timeoutSegundos: 30,
        ));
    }

    public function boot(): void
    {
        //
    }
}
