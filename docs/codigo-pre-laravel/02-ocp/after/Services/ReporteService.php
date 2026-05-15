<?php

namespace App\Services;

use App\Contracts\GeneradorReporte;

class ReporteService
{
    /** @var array<string, GeneradorReporte> */
    private array $generadores = [];

    /**
     * @param iterable<GeneradorReporte> $generadores
     */
    public function __construct(iterable $generadores)
    {
        foreach ($generadores as $generador) {
            $this->generadores[$generador->tipo()] = $generador;
        }
    }

    public function generar(string $tipo, int $ranchoId): array
    {
        if (!isset($this->generadores[$tipo])) {
            throw new \InvalidArgumentException("Tipo de reporte desconocido: {$tipo}");
        }

        return $this->generadores[$tipo]->generar($ranchoId);
    }
}
