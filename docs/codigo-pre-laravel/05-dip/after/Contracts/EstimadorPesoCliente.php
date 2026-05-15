<?php

namespace App\Contracts;

use App\Domain\EstimacionPeso;
use App\Domain\SolicitudEstimacion;

/**
 * Abstraccion entre el servicio de negocio y el motor de estimacion ML.
 * El servicio de alto nivel depende SOLO de esta interfaz - no conoce
 * HTTP, Flask, YOLOv8, ni la URL del microservicio.
 */
interface EstimadorPesoCliente
{
    /**
     * @throws \RuntimeException si el motor de estimacion falla.
     */
    public function estimar(SolicitudEstimacion $solicitud): EstimacionPeso;
}
