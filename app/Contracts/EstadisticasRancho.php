<?php

namespace App\Contracts;

interface EstadisticasRancho
{
    public function calcularEstadisticasRancho(int $ranchoId): array;
}
