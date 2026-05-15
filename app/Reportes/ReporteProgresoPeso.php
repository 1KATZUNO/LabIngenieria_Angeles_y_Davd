<?php

namespace App\Reportes;

use App\Contracts\GeneradorReporte;
use App\Models\Animal;

class ReporteProgresoPeso implements GeneradorReporte
{
    public function tipo(): string
    {
        return 'progreso_peso';
    }

    public function generar(int $ranchoId): array
    {
        return Animal::where('rancho_id', $ranchoId)
            ->with('registrosPeso')
            ->get()
            ->map(fn ($a) => [
                'animal' => $a->nombre,
                'arete'  => $a->numero_arete,
                'pesajes_count' => $a->registrosPeso->count(),
            ])
            ->all();
    }
}
