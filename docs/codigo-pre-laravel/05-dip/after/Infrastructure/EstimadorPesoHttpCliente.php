<?php

namespace App\Infrastructure;

use App\Contracts\EstimadorPesoCliente;
use App\Domain\EstimacionPeso;
use App\Domain\SolicitudEstimacion;
use Illuminate\Http\Client\Factory as HttpFactory;

/**
 * Adaptador de bajo nivel: traduce la abstraccion a una llamada HTTP/Flask.
 * Si manana se migra a gRPC o FastAPI, solo cambia ESTE archivo.
 */
class EstimadorPesoHttpCliente implements EstimadorPesoCliente
{
    public function __construct(
        private HttpFactory $http,
        private string $baseUrl,
        private int $timeoutSegundos = 30,
    ) {
    }

    public function estimar(SolicitudEstimacion $solicitud): EstimacionPeso
    {
        $respuesta = $this->http
            ->timeout($this->timeoutSegundos)
            ->post(rtrim($this->baseUrl, '/') . '/estimate', [
                'image_urls' => $solicitud->urlsFotos,
                'breed'      => $solicitud->raza,
                'age_months' => $solicitud->edadMeses,
            ]);

        if (!$respuesta->successful()) {
            throw new \RuntimeException('El servicio de estimacion ML no respondio correctamente.');
        }

        $datos = $respuesta->json();

        return new EstimacionPeso(
            pesoKg: (float) $datos['estimated_weight_kg'],
            confianza: (float) $datos['confidence'],
            metodo: 'yolov8',
        );
    }
}
