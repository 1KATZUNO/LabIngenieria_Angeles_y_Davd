<?php

namespace App\Http\Controllers;

use App\Contracts\Pesable;
use App\Domain\RegistroPesoVo;

/**
 * LSP - El controlador tipa contra Pesable, no contra AnimalBase.
 * Es imposible pasarle un AnimalSinPesoInicial: el sistema de tipos
 * lo prohibe en compilacion (o PHPStan/Psalm en static analysis).
 */
class PesoController extends Controller
{
    public function registrarPeso(Pesable $animal, float $pesoKg): void
    {
        $animal->agregarRegistroPeso(new RegistroPesoVo($pesoKg, new \DateTimeImmutable()));
    }
}
