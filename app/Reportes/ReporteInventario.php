<?php

namespace App\Reportes;

use App\Contracts\GeneradorReporte;
use App\Models\Animal;

class ReporteInventario implements GeneradorReporte
{
    public function tipo(): string
    {
        return 'inventario';
    }

    public function generar(int $ranchoId): array
    {
        return Animal::where('rancho_id', $ranchoId)
            ->get(['id', 'nombre', 'numero_arete', 'raza_id'])
            ->toArray();
    }
}
