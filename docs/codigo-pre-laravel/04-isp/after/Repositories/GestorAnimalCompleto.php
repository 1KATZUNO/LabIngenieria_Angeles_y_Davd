<?php

namespace App\Repositories;

use App\Contracts\EscritorAnimal;
use App\Contracts\EstadisticasRancho;
use App\Contracts\GestorFotografias;
use App\Contracts\LectorAnimal;
use App\Contracts\RegistradorPeso;
use App\Domain\Animal;
use App\Domain\RegistroPeso;

/**
 * Cuando una clase SI necesita todas las capacidades, las compone
 * implementando varias interfaces. Sigue siendo explicito en su contrato.
 */
class GestorAnimalCompleto implements
    LectorAnimal,
    EscritorAnimal,
    RegistradorPeso,
    GestorFotografias,
    EstadisticasRancho
{
    public function buscarPorArete(string $arete): ?Animal { return null; }
    public function listarPorRancho(int $ranchoId): array { return []; }

    public function crear(array $datos): Animal { /* ... */ return new Animal(); }
    public function actualizar(int $id, array $datos): Animal { /* ... */ return new Animal(); }
    public function eliminar(int $id): void { /* ... */ }

    public function agregarRegistroPeso(int $animalId, RegistroPeso $registro): void { /* ... */ }
    public function obtenerHistorialPeso(int $animalId): array { return []; }

    public function asignarFotografia(int $registroId, string $urlFoto): void { /* ... */ }

    public function calcularEstadisticasRancho(int $ranchoId): array { return []; }
}
