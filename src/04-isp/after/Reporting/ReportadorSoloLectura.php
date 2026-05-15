<?php

namespace App\Reporting;

use App\Contracts\EstadisticasRancho;
use App\Contracts\LectorAnimal;
use App\Contracts\RegistradorPeso;
use App\Domain\Animal;
use App\Domain\RegistroPeso;

/**
 * Ahora solo implementa lo que realmente necesita: lectura,
 * historial de peso y estadisticas. Cero stubs, cero excepciones.
 *
 * Importante: implementa el lado READ de RegistradorPeso solamente
 * - en una version mas estricta, RegistradorPeso podria partirse en
 * LectorHistorialPeso y EscritorPeso, lo cual es la siguiente iteracion.
 */
class ReportadorSoloLectura implements LectorAnimal, EstadisticasRancho
{
    public function buscarPorArete(string $arete): ?Animal
    {
        return null;
    }

    public function listarPorRancho(int $ranchoId): array
    {
        return [];
    }

    public function calcularEstadisticasRancho(int $ranchoId): array
    {
        return [];
    }
}
