<?php

namespace App\Repositories;

use App\Contracts\EscritorAnimal;
use App\Contracts\EstadisticasRancho;
use App\Contracts\GestorFotografias;
use App\Contracts\LectorAnimal;
use App\Contracts\RegistradorPeso;
use App\Models\Animal;
use App\Models\RegistroPeso;

/**
 * ISP - Cuando una clase SI necesita todas las capacidades,
 * implementa varias interfaces (composicion explicita en el `implements`).
 */
class GestorAnimalCompleto implements
    LectorAnimal,
    EscritorAnimal,
    RegistradorPeso,
    GestorFotografias,
    EstadisticasRancho
{
    public function buscarPorArete(string $arete): ?Animal
    {
        return Animal::where('numero_arete', $arete)->first();
    }

    public function listarPorRancho(int $ranchoId): array
    {
        return Animal::where('rancho_id', $ranchoId)->get()->all();
    }

    public function crear(array $datos): Animal
    {
        return Animal::create($datos);
    }

    public function actualizar(int $id, array $datos): Animal
    {
        $animal = Animal::findOrFail($id);
        $animal->update($datos);

        return $animal;
    }

    public function eliminar(int $id): void
    {
        Animal::destroy($id);
    }

    public function agregarRegistroPeso(int $animalId, RegistroPeso $registro): void
    {
        $registro->animal_id = $animalId;
        $registro->save();
    }

    public function obtenerHistorialPeso(int $animalId): array
    {
        return RegistroPeso::where('animal_id', $animalId)
            ->orderBy('fecha')
            ->get()
            ->all();
    }

    public function asignarFotografia(int $registroId, string $urlFoto): void
    {
        RegistroPeso::where('id', $registroId)->update(['url_foto' => $urlFoto]);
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
