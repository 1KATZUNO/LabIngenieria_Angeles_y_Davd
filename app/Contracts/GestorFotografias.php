<?php

namespace App\Contracts;

interface GestorFotografias
{
    public function asignarFotografia(int $registroId, string $urlFoto): void;
}
