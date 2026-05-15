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
        return Animal::where('rancho_id', $ranchoId)
            ->get()
            ->map(fn ($a) => [
                'animal' => $a->nombre,
                'icc'    => 5.0, // calculo real iria aqui
            ])
            ->all();
    }
}
