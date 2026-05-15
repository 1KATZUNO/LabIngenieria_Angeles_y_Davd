<?php

namespace App\Reportes;

use App\Contracts\GeneradorReporte;
use App\Models\Animal;

/**
 * Demostracion OCP: este reporte se agrego DESPUES sin tocar ReporteService.
 */
class ReporteResumenMensual implements GeneradorReporte
{
    public function tipo(): string
    {
        return 'resumen_mensual';
    }

    public function generar(int $ranchoId): array
    {
        $animales = Animal::where('rancho_id', $ranchoId)
            ->with(['registrosPeso' => fn ($q) => $q->whereMonth('fecha', now()->month)])
            ->get();

        return [
            'rancho_id'       => $ranchoId,
            'periodo'         => now()->format('Y-m'),
            'total_animales'  => $animales->count(),
            'pesajes_del_mes' => $animales->sum(fn ($a) => $a->registrosPeso->count()),
        ];
    }
}
