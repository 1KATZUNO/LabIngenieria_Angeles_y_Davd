<?php

namespace App\Contracts;

use App\Models\Animal;

/**
 * SRP - Eje "generacion de PDF".
 */
interface GeneradorPdfRegistro
{
    public function generar(Animal $animal): string;
}
