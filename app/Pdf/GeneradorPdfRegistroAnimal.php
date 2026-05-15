<?php

namespace App\Pdf;

use App\Contracts\GeneradorPdfRegistro;
use App\Contracts\RepositorioPropietario;
use App\Models\Animal;
use Illuminate\Support\Facades\Storage;

/**
 * SRP - Eje "generacion de PDF" extraido del AnimalService original.
 *
 * Para mantener el lab independiente de paquetes externos (barryvdh/dompdf),
 * el "PDF" se simula como un archivo de texto. La estructura del patron es la
 * misma que con DomPDF: una unica clase con su propia razon para cambiar.
 */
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

        $contenido = "BovWeight CR - Registro de Animal\n";
        $contenido .= "Fecha: " . now()->format('d/m/Y H:i') . "\n";
        $contenido .= "Arete: {$animal->numero_arete}\n";
        $contenido .= "Nombre: {$animal->nombre}\n";
        $contenido .= "Peso inicial: {$animal->peso_inicial_kg} kg\n";
        if ($propietario) {
            $contenido .= "Propietario: " . ($propietario->nombre ?? 'N/D') . "\n";
        }

        $ruta = $this->rutaBase . '/' . $animal->numero_arete . '_' . now()->timestamp . '.pdf';
        Storage::disk('local')->put($ruta, $contenido);

        return $ruta;
    }
}
