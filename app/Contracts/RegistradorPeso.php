<?php

namespace App\Contracts;

use App\Models\RegistroPeso;

interface RegistradorPeso
{
    public function agregarRegistroPeso(int $animalId, RegistroPeso $registro): void;

    /** @return RegistroPeso[] */
    public function obtenerHistorialPeso(int $animalId): array;
}
