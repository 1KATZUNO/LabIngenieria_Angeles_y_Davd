<?php

namespace App\Domain;

final class SolicitudEstimacion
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
