<?php

namespace App\Contracts;

interface RepositorioPropietario
{
    public function buscarPorRancho(int $ranchoId): ?object;
}
