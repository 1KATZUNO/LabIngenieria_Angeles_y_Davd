<?php

namespace App\Infrastructure;

use App\Contracts\EstimadorPesoCliente;
use App\Domain\EstimacionPeso;
use App\Domain\SolicitudEstimacion;

/**
 * Implementacion fake para testing: no levanta Flask, retorna valores predecibles.
 * Demuestra que el servicio de alto nivel se puede probar SIN infraestructura.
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
