<?php

namespace App\Repositories;

use App\Contracts\RepositorioPropietario;
use Illuminate\Database\ConnectionInterface;

class RepositorioPropietarioDb implements RepositorioPropietario
{
    public function __construct(private ConnectionInterface $db)
    {
    }

    public function buscarPorRancho(int $ranchoId): ?object
    {
        return $this->db->table('propietarios')
            ->where('rancho_id', $ranchoId)
            ->first();
    }
}
