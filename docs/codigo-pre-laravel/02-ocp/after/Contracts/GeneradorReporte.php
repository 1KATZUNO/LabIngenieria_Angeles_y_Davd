<?php

namespace App\Contracts;

interface GeneradorReporte
{
    /**
     * Identificador unico del tipo de reporte (ej: 'progreso_peso').
     */
    public function tipo(): string;

    /**
     * Genera el reporte para un rancho dado.
     */
    public function generar(int $ranchoId): array;
}
