<?php

namespace App\Http\Controllers;

use App\Services\AnimalService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * SRP - Punto unico de entrada al registro.
 */
class AnimalRegistroController extends Controller
{
    public function __construct(private AnimalService $animales)
    {
    }

    public function store(Request $request): JsonResponse
    {
        $datos = $request->validate([
            'numero_arete'     => 'required|string',
            'nombre'           => 'nullable|string',
            'raza_id'          => 'nullable|integer',
            'rancho_id'        => 'nullable|integer',
            'peso_inicial_kg'  => 'required|numeric|min:0.01',
            'fecha_nacimiento' => 'nullable|date',
        ]);

        $animal = $this->animales->registrar($datos);

        return response()->json([
            'id'    => $animal->id,
            'arete' => $animal->numero_arete,
            'pdf'   => $animal->ruta_pdf_registro,
        ], 201);
    }
}
