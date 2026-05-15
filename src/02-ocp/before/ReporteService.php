<?php
// VIOLACION OCP - archivo para diagnostico
// Archivo: app/Services/ReporteService.php

namespace App\Services;

use App\Models\Animal;

class ReporteService
{
    /**
     * Genera el reporte solicitado segun el tipo indicado.
     * PROBLEMA: agregar un nuevo tipo requiere modificar este metodo.
     */
    public function generar(string $tipo, int $ranchoId): array
    {
        switch ($tipo) {
            case 'progreso_peso':
                return $this->generarReporteProgresoPeso($ranchoId);

            case 'condicion_corporal':
                return $this->generarReporteCondicionCorporal($ranchoId);

            case 'inventario':
                return $this->generarReporteInventario($ranchoId);

            // Si manana necesitamos 'resumen_mensual' o 'reporte_veterinario'
            // TENEMOS QUE ABRIR ESTE ARCHIVO Y MODIFICARLO.
            // Cada modificacion es un riesgo para los casos ya existentes.

            default:
                throw new \InvalidArgumentException("Tipo de reporte desconocido: {$tipo}");
        }
    }

    private function generarReporteProgresoPeso(int $ranchoId): array
    {
        $animales = Animal::where('rancho_id', $ranchoId)->with('registrosPeso')->get();
        return $animales->map(fn($a) => [
            'animal'  => $a->nombre,
            'arete'   => $a->numero_arete,
            'gdp_kg'  => $a->calcularGananciaDiariaPromedio(),
        ])->toArray();
    }

    private function generarReporteCondicionCorporal(int $ranchoId): array
    {
        $animales = Animal::where('rancho_id', $ranchoId)->get();
        return $animales->map(fn($a) => [
            'animal' => $a->nombre,
            'icc'    => $a->calcularIndiceCondicionCorporal(),
        ])->toArray();
    }

    private function generarReporteInventario(int $ranchoId): array
    {
        return Animal::where('rancho_id', $ranchoId)
            ->select('nombre', 'numero_arete', 'raza_id', 'sexo')
            ->get()->toArray();
    }
}
