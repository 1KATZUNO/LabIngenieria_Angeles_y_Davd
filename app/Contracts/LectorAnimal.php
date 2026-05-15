<?php

namespace App\Contracts;

use App\Models\Animal;

interface LectorAnimal
{
    public function buscarPorArete(string $arete): ?Animal;

    /** @return Animal[] */
    public function listarPorRancho(int $ranchoId): array;
}
