<?php

namespace App\Contracts;

use App\Domain\Animal;

interface LectorAnimal
{
    public function buscarPorArete(string $arete): ?Animal;
    public function listarPorRancho(int $ranchoId): array;
}
