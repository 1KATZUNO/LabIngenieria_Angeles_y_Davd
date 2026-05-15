<?php

namespace App\Http\Controllers;

use App\Services\ReporteService;
use Illuminate\Http\JsonResponse;

class ReporteController extends Controller
{
    public function __construct(private ReporteService $reportes)
    {
    }

    public function generar(string $tipo, int $ranchoId): JsonResponse
    {
        try {
            $data = $this->reportes->generar($tipo, $ranchoId);
        } catch (\InvalidArgumentException $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }

        return response()->json([
            'tipo'      => $tipo,
            'rancho_id' => $ranchoId,
            'reporte'   => $data,
        ]);
    }

    public function tiposDisponibles(): JsonResponse
    {
        return response()->json([
            'tipos' => $this->reportes->tiposDisponibles(),
        ]);
    }
}
