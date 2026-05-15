<?php

namespace App\Domain;

/**
 * LSP - Base abstracta sin contrato de pesaje.
 * Las subclases que CUMPLEN el contrato implementan Pesable; las que no, no.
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

    public function numeroArete(): string                  { return $this->numeroArete; }
    public function nombre(): string                       { return $this->nombre; }
    public function razaId(): int                          { return $this->razaId; }
    public function ranchoId(): int                        { return $this->ranchoId; }
    public function fechaNacimiento(): ?\DateTimeImmutable { return $this->fechaNacimiento; }
}
