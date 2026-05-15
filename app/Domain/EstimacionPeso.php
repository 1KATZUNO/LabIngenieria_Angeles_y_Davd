<?php

namespace App\Domain;

final class EstimacionPeso
{
    public function __construct(
        public readonly float $pesoKg,
        public readonly float $confianza, // 0.0 - 1.0
        public readonly string $metodo,
    ) {
        if ($pesoKg <= 0) {
            throw new \InvalidArgumentException('El peso estimado debe ser positivo.');
        }
        if ($confianza < 0.0 || $confianza > 1.0) {
            throw new \InvalidArgumentException('La confianza debe estar en [0.0, 1.0].');
        }
    }
}
