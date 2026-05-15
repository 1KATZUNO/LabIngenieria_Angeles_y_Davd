<?php

namespace App\Domain;

class RegistroPeso
{
    public function __construct(
        private float $pesoKg,
        private \DateTimeImmutable $fecha,
    ) {
        if ($pesoKg <= 0) {
            throw new \InvalidArgumentException('El peso debe ser positivo.');
        }
    }

    public function pesoKg(): float
    {
        return $this->pesoKg;
    }

    public function fecha(): \DateTimeImmutable
    {
        return $this->fecha;
    }
}
