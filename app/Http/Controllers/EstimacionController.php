<?php

namespace App\Http\Controllers;

use App\Services\EstimadorPesoService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EstimacionController extends Controller
{
    public function __construct(private EstimadorPesoService $estimador)
    {
    }

    public function estimar(Request $request): JsonResponse
    {
        $datos = $request->validate([
            'animal_id'    => 'required|integer|exists:animales,id',
            'urls_fotos'   => 'required|array|min:1|max:5',
            'urls_fotos.*' => 'string|url',
        ]);

        try {
            $registro = $this->estimador->estimar(
                animalId: $datos['animal_id'],
                urlsFotos: $datos['urls_fotos'],
            );
        } catch (\RuntimeException $e) {
            return response()->json(['error' => $e->getMessage()], 502);
        }

        return response()->json([
            'id'        => $registro->id,
            'animal_id' => $registro->animal_id,
            'peso_kg'   => $registro->peso_kg,
            'metodo'    => $registro->metodo_estimacion,
        ], 201);
    }
}
