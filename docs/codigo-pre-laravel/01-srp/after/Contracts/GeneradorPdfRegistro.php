<?php

namespace App\Contracts;

use App\Models\Animal;

interface GeneradorPdfRegistro
{
    public function generar(Animal $animal): string;
}
