<?php

namespace App\Reporting;

use App\Contracts\EstadisticasRancho;
use App\Contracts\LectorAnimal;
use App\Models\Animal;

/**
 * ISP - Solo implementa lo que necesita: lectura + estadisticas.
 * Cero stubs, cero BadMethodCallException.
 */
class ReportadorSoloLectura implements LectorAnimal, EstadisticasRancho
{
    public function buscarPorArete(string $arete): ?Animal
    {
        return Animal::where('numero_arete', $arete)->first();
    }

    public function listarPorRancho(int $ranchoId): array
    {
        return Animal::where('rancho_id', $ranchoId)->get()->all();
    }

    public function calcularEstadisticasRancho(int $ranchoId): array
    {
        $animales = Animal::where('rancho_id', $ranchoId)->get();

        return [
            'rancho_id'      => $ranchoId,
            'total_animales' => $animales->count(),
        ];
    }
}
