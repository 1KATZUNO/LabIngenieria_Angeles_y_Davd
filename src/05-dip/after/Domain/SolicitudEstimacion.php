<?php

namespace App\Domain;

/**
 * DTO: lo que el servicio de negocio envia al motor de estimacion.
 * No expone detalles de transporte (HTTP/gRPC/cola).
 */
class SolicitudEstimacion
{
    /**
     * @param string[] $urlsFotos
     */
    public function __construct(
        public readonly array $urlsFotos,
        public readonly string $raza,
        public readonly int $edadMeses,
    ) {
    }
}
