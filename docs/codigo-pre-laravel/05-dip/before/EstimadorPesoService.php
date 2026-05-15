<?php
// VIOLACION DIP - archivo para diagnostico
// Archivo: app/Services/EstimadorPesoService.php

namespace App\Services;

use App\Models\Animal;
use App\Models\RegistroPeso;
use Illuminate\Support\Facades\Http;

class EstimadorPesoService
{
    // Dependencia concreta directamente hardcodeada
    private string $mlServiceUrl = 'http://localhost:5000';

    /**
     * Coordina la estimacion de peso: valida, llama al ML, persiste.
     * PROBLEMA: depende directamente del cliente HTTP y de la URL concreta
     * del microservicio Flask/Python. Es logica de negocio + detalle de infraestructura.
     */
    public function estimar(int $animalId, array $urlsFotos): RegistroPeso
    {
        // Validacion (logica de negocio)
        if (empty($urlsFotos)) {
            throw new \InvalidArgumentException('Se requiere al menos una fotografia.');
        }
        if (count($urlsFotos) > 5) {
            throw new \InvalidArgumentException('Maximo 5 fotografias por sesion.');
        }

        $animal = Animal::findOrFail($animalId);

        // Llamada directa al microservicio ML
        // Esta dependencia concreta hace IMPOSIBLE el testing sin Flask real.
        $respuesta = Http::timeout(30)
            ->post($this->mlServiceUrl . '/estimate', [
                'image_urls' => $urlsFotos,
                'breed'      => $animal->raza->nombre,
                'age_months' => $animal->calcularEdadEnMeses(),
            ]);

        if (!$respuesta->successful()) {
            throw new \RuntimeException('El servicio de estimacion ML no respondio correctamente.');
        }

        $datos = $respuesta->json();

        // Persistencia del resultado
        $registro = RegistroPeso::create([
            'animal_id'            => $animalId,
            'peso_kg'              => $datos['estimated_weight_kg'],
            'confianza_porcentaje' => $datos['confidence'] * 100,
            'metodo_estimacion'    => 'yolov8',
            'fecha'                => now(),
        ]);

        return $registro;
    }
}
