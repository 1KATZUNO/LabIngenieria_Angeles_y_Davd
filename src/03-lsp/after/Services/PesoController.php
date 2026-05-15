<?php

namespace App\Http\Controllers;

use App\Domain\Contracts\Pesable;
use App\Domain\RegistroPeso;

/**
 * El controlador ahora tipa contra Pesable, no contra Animal.
 * Es imposible (en tiempo de compilacion/PHPStan) pasarle un AnimalSinPesoInicial.
 */
class PesoController
{
    public function registrarPeso(Pesable $animal, float $pesoKg): void
    {
        $animal->agregarRegistroPeso(new RegistroPeso($pesoKg, new \DateTimeImmutable()));
    }
}
