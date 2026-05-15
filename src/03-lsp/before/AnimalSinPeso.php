<?php
// VIOLACION LSP - archivo para diagnostico
// Archivo: app/Domain/AnimalSinPeso.php

namespace App\Domain;

use App\Domain\RegistroPeso;

/**
 * Representa un animal recien nacido cuyo peso aun no ha sido medido.
 * PROBLEMA: sobrescribe agregarRegistroPeso() lanzando una excepcion,
 * lo que rompe el contrato prometido por Animal (su clase padre).
 */
class AnimalSinPeso extends Animal
{
    /**
     * @throws \LogicException SIEMPRE - rompe el contrato de Animal.
     */
    public function agregarRegistroPeso(RegistroPeso $registro): void
    {
        throw new \LogicException(
            'No se puede agregar un registro de peso a un animal sin peso inicial conocido.'
        );
    }

    public function calcularGananciaDiariaPromedio(): ?float
    {
        return null; // El padre espera float|null solo si hay < 2 registros,
                     // pero esta subclase SIEMPRE retorna null.
    }

    public function calcularIndiceCondicionCorporal(): float
    {
        return -1.0; // -1 no es un valor valido (rango: 1-9). Contrato violado.
    }
}

// Codigo cliente que revela el problema:
// public function registrarPeso(Animal $animal, array $datos): void {
//     $registro = new RegistroPeso(...);
//     $animal->agregarRegistroPeso($registro); // BOOM si es AnimalSinPeso
// }
