<?php

namespace App\Contracts;

use App\Models\Animal;

interface NotificadorRegistro
{
    public function notificar(Animal $animal): void;
}
