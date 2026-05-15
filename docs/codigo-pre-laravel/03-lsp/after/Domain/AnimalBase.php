<?php

namespace App\Domain;

/**
 * Datos comunes a TODOS los animales (con o sin peso conocido).
 * No promete operaciones de pesaje en su contrato.
 */
abstract class AnimalBase
{
    public function __construct(
        protected string $numeroArete,
        protected string $nombre,
        protected int $razaId,
        protected int $ranchoId,
        protected ?\DateTimeImmutable $fechaNacimiento = null,
    ) {
    }

    public function numeroArete(): string
    {
        return $this->numeroArete;
    }

    public function nombre(): string
    {
        return $this->nombre;
    }

    public function razaId(): int
    {
        return $this->razaId;
    }

    public function ranchoId(): int
    {
        return $this->ranchoId;
    }

    public function fechaNacimiento(): ?\DateTimeImmutable
    {
        return $this->fechaNacimiento;
    }
}
