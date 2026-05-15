<?php

namespace App\Infrastructure;

use App\Contracts\EstimadorPesoCliente;
use App\Domain\EstimacionPeso;
use App\Domain\SolicitudEstimacion;
use Illuminate\Support\Facades\Http;

/**
 * DIP - Adaptador de bajo nivel: HTTP a Flask/YOLOv8.
 * Es el UNICO punto del codigo que conoce el transporte y el formato del servicio.
 */
class EstimadorPesoHttpCliente implements EstimadorPesoCliente
{
    public function __construct(
        private string $baseUrl,
        private int $timeoutSegundos = 30,
    ) {
    }

    public function estimar(SolicitudEstimacion $solicitud): EstimacionPeso
    {
        $resp = Http::timeout($this->timeoutSegundos)
            ->post(rtrim($this->baseUrl, '/') . '/estimate', [
                'image_urls' => $solicitud->urlsFotos,
                'breed'      => $solicitud->raza,
                'age_months' => $solicitud->edadMeses,
            ]);

        if (! $resp->successful()) {
            throw new \RuntimeException('El servicio de estimacion ML no respondio correctamente.');
        }

        $datos = $resp->json();

        return new EstimacionPeso(
            pesoKg: (float) $datos['estimated_weight_kg'],
            confianza: (float) $datos['confidence'],
            metodo: 'yolov8',
        );
    }
}
