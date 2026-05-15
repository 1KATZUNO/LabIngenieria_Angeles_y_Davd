<?php

namespace App\Contracts;

/**
 * OCP - abstraccion que cierra la modificacion y abre la extension.
 */
interface GeneradorReporte
{
    public function tipo(): string;

    public function generar(int $ranchoId): array;
}
