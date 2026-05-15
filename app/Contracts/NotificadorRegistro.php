<?php

namespace App\Contracts;

use App\Models\Animal;

/**
 * SRP - Eje "notificacion".
 */
interface NotificadorRegistro
{
    public function notificar(Animal $animal): void;
}
