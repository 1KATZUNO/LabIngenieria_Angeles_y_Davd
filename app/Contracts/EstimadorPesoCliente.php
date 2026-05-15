<?php

namespace App\Contracts;

use App\Domain\EstimacionPeso;
use App\Domain\SolicitudEstimacion;

/**
 * DIP - Abstraccion entre el servicio de negocio y el motor ML.
 * El alto nivel depende SOLO de esta interfaz.
 */
interface EstimadorPesoCliente
{
    /**
     * @throws \RuntimeException si el motor falla.
     */
    public function estimar(SolicitudEstimacion $solicitud): EstimacionPeso;
}
