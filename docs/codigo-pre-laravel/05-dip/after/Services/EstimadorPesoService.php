<?php

namespace App\Services;

use App\Contracts\EstimadorPesoCliente;
use App\Domain\SolicitudEstimacion;
use App\Models\Animal;
use App\Models\RegistroPeso;

/**
 * Servicio de ALTO NIVEL: solo logica de negocio.
 * Depende de la abstraccion EstimadorPesoCliente, no de HTTP/Flask/YOLOv8.
 */
class EstimadorPesoService
{
    private const MAX_FOTOS_POR_SESION = 5;

    public function __construct(private EstimadorPesoCliente $cliente)
    {
    }

    public function estimar(int $animalId, array $urlsFotos): RegistroPeso
    {
        $this->validar($urlsFotos);

        $animal = Animal::findOrFail($animalId);

        $estimacion = $this->cliente->estimar(new SolicitudEstimacion(
            urlsFotos: $urlsFotos,
            raza: $animal->raza->nombre,
            edadMeses: $animal->calcularEdadEnMeses(),
        ));

        return RegistroPeso::create([
            'animal_id'            => $animalId,
            'peso_kg'              => $estimacion->pesoKg,
            'confianza_porcentaje' => $estimacion->confianza * 100,
            'metodo_estimacion'    => $estimacion->metodo,
            'fecha'                => now(),
        ]);
    }

    private function validar(array $urlsFotos): void
    {
        if (empty($urlsFotos)) {
            throw new \InvalidArgumentException('Se requiere al menos una fotografia.');
        }
        if (count($urlsFotos) > self::MAX_FOTOS_POR_SESION) {
            throw new \InvalidArgumentException(
                'Maximo ' . self::MAX_FOTOS_POR_SESION . ' fotografias por sesion.'
            );
        }
    }
}
