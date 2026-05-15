<?php

namespace App\Pdf;

use App\Contracts\GeneradorPdfRegistro;
use App\Contracts\RepositorioPropietario;
use App\Models\Animal;
use Barryvdh\DomPDF\Facade\Pdf;

class GeneradorPdfRegistroAnimal implements GeneradorPdfRegistro
{
    public function __construct(
        private RepositorioPropietario $propietarios,
        private string $rutaBase = 'registros',
    ) {
    }

    public function generar(Animal $animal): string
    {
        $propietario = $this->propietarios->buscarPorRancho($animal->rancho_id);

        $pdf = Pdf::loadView('reportes.registro_animal', [
            'animal'      => $animal,
            'propietario' => $propietario,
            'fecha'       => now()->format('d/m/Y H:i'),
        ]);

        $ruta = $this->rutaBase . '/' . $animal->numero_arete . '_' . now()->timestamp . '.pdf';
        $pdf->save(storage_path('app/public/' . $ruta));

        return $ruta;
    }
}
