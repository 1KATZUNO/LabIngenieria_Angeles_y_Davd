<?php

namespace App\Domain;

/**
 * Value Object usado por el dominio LSP (Pesable).
 * NOTA: no confundir con el Eloquent Model App\Models\RegistroPeso.
 */
final class RegistroPesoVo
{
    public function __construct(
        public readonly float $pesoKg,
        public readonly \DateTimeImmutable $fecha,
    ) {
        if ($pesoKg <= 0) {
            throw new \InvalidArgumentException('El peso debe ser positivo.');
        }
    }
}
