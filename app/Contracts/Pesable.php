<?php

namespace App\Contracts;

use App\Domain\RegistroPesoVo;

/**
 * LSP - Capacidad opcional segregada.
 * Solo los animales con peso inicial conocido la implementan.
 *
 * Cualquier cliente que tipe `Pesable` puede llamar agregarRegistroPeso()
 * con la garantia de que la subclase cumple el contrato.
 */
interface Pesable
{
    public function agregarRegistroPeso(RegistroPesoVo $registro): void;

    /**
     * Retorna null SOLO si hay menos de 2 registros (contrato explicito).
     */
    public function calcularGananciaDiariaPromedio(): ?float;

    /**
     * Retorna un valor en el rango [1.0, 9.0].
     */
    public function calcularIndiceCondicionCorporal(): float;
}
