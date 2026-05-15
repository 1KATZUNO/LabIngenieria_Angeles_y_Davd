<?php

namespace App\Services;

use App\Contracts\GeneradorReporte;

/**
 * OCP - el servicio NO tiene un switch.
 * Recibe la lista de generadores y los indexa por su tipo().
 */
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
        if (! isset($this->generadores[$tipo])) {
            throw new \InvalidArgumentException("Tipo de reporte desconocido: {$tipo}");
        }

        return $this->generadores[$tipo]->generar($ranchoId);
    }

    /** @return string[] */
    public function tiposDisponibles(): array
    {
        return array_keys($this->generadores);
    }
}
