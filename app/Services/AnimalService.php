<?php

namespace App\Services;

use App\Contracts\GeneradorPdfRegistro;
use App\Contracts\NotificadorRegistro;
use App\Models\Animal;

/**
 * SRP - Caso 1.
 * Una sola razon para cambiar: las reglas de negocio del registro de un animal.
 * La notificacion y la generacion de PDF viven en clases dedicadas.
 */
class AnimalService
{
    public function __construct(
        private NotificadorRegistro $notificador,
        private GeneradorPdfRegistro $generadorPdf,
    ) {
    }

    public function registrar(array $datos): Animal
    {
        $this->validar($datos);

        $animal = Animal::create([
            'numero_arete'    => $datos['numero_arete'],
            'nombre'          => $datos['nombre']         ?? null,
            'raza_id'         => $datos['raza_id']        ?? null,
            'rancho_id'       => $datos['rancho_id']      ?? null,
            'peso_inicial_kg' => $datos['peso_inicial_kg'],
            'fecha_nacimiento'=> $datos['fecha_nacimiento'] ?? null,
        ]);

        $rutaPdf = $this->generadorPdf->generar($animal);
        $animal->update(['ruta_pdf_registro' => $rutaPdf]);

        $this->notificador->notificar($animal);

        return $animal;
    }

    private function validar(array $datos): void
    {
        if (empty($datos['numero_arete'])) {
            throw new \InvalidArgumentException('El arete es obligatorio.');
        }
        if (($datos['peso_inicial_kg'] ?? 0) <= 0) {
            throw new \InvalidArgumentException('El peso inicial debe ser positivo.');
        }
    }
}
