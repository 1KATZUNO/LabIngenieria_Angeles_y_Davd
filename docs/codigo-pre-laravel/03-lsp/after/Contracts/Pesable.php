<?php

namespace App\Domain\Contracts;

use App\Domain\RegistroPeso;

/**
 * Capacidad de tener registros de peso.
 * Solo los animales con peso inicial conocido la implementan.
 */
interface Pesable
{
    public function agregarRegistroPeso(RegistroPeso $registro): void;

    /**
     * Retorna null SOLO si hay menos de 2 registros (contrato explicito).
     */
    public function calcularGananciaDiariaPromedio(): ?float;

    /**
     * Retorna un valor en el rango [1.0, 9.0].
     */
    public function calcularIndiceCondicionCorporal(): float;
}
