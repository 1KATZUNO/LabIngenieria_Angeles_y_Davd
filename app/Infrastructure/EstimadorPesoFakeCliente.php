<?php

namespace App\Infrastructure;

use App\Contracts\EstimadorPesoCliente;
use App\Domain\EstimacionPeso;
use App\Domain\SolicitudEstimacion;

/**
 * Implementacion fake para tests.
 * Demuestra que EstimadorPesoService se puede probar SIN levantar Flask.
 */
class EstimadorPesoFakeCliente implements EstimadorPesoCliente
{
    public function __construct(
        private float $pesoFijo = 350.0,
        private float $confianzaFija = 0.92,
    ) {
    }

    public function estimar(SolicitudEstimacion $solicitud): EstimacionPeso
    {
        return new EstimacionPeso(
            pesoKg: $this->pesoFijo,
            confianza: $this->confianzaFija,
            metodo: 'fake',
        );
    }
}
