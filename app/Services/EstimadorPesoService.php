<?php

namespace App\Services;

use App\Contracts\EstimadorPesoCliente;
use App\Domain\SolicitudEstimacion;
use App\Models\Animal;
use App\Models\RegistroPeso;

/**
 * DIP - Servicio de ALTO NIVEL.
 * Solo logica de negocio. NO conoce HTTP, Flask, YOLOv8 ni nada de infraestructura.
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
            raza: 'unknown',
            edadMeses: 0,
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
