<?php

namespace App\Reportes;

use App\Contracts\GeneradorReporte;
use App\Models\Animal;

class ReporteCondicionCorporal implements GeneradorReporte
{
    public function tipo(): string
    {
        return 'condicion_corporal';
    }

    public function generar(int $ranchoId): array
    {
        $animales = Animal::where('rancho_id', $ranchoId)->get();

        return $animales->map(fn($a) => [
            'animal' => $a->nombre,
            'icc'    => $a->calcularIndiceCondicionCorporal(),
        ])->toArray();
    }
}
