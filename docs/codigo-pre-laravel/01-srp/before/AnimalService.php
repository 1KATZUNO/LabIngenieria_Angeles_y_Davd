<?php
// VIOLACION SRP - archivo para diagnostico
// Archivo: app/Services/AnimalService.php

namespace App\Services;

use App\Models\Animal;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Barryvdh\DomPDF\Facade\Pdf;

class AnimalService
{
    /**
     * Registra un animal, notifica al propietario y genera el PDF del registro.
     */
    public function registrar(array $datos): Animal
    {
        // Logica de negocio
        if (empty($datos['numero_arete'])) {
            throw new \InvalidArgumentException('El arete es obligatorio.');
        }
        if ($datos['peso_inicial_kg'] <= 0) {
            throw new \InvalidArgumentException('El peso inicial debe ser positivo.');
        }

        $animal = Animal::create([
            'numero_arete'    => $datos['numero_arete'],
            'nombre'          => $datos['nombre'],
            'raza_id'         => $datos['raza_id'],
            'rancho_id'       => $datos['rancho_id'],
            'peso_inicial_kg' => $datos['peso_inicial_kg'],
            'fecha_nacimiento'=> $datos['fecha_nacimiento'],
        ]);

        // Notificacion por email
        $propietario = DB::table('propietarios')
            ->where('rancho_id', $datos['rancho_id'])->first();

        $cuerpoEmail  = '<h1>Registro exitoso</h1>';
        $cuerpoEmail .= '<p>Animal: ' . $animal->nombre . '</p>';
        $cuerpoEmail .= '<p>Arete: ' . $animal->numero_arete . '</p>';
        $cuerpoEmail .= '<p>Peso inicial: ' . $animal->peso_inicial_kg . ' kg</p>';

        Mail::raw($cuerpoEmail, function ($message) use ($propietario) {
            $message->to($propietario->email)
                    ->subject('BovWeight CR - Nuevo animal registrado');
        });

        // Generacion de PDF del registro
        $pdf = Pdf::loadView('reportes.registro_animal', [
            'animal'      => $animal,
            'propietario' => $propietario,
            'fecha'       => now()->format('d/m/Y H:i'),
        ]);
        $rutaPdf = 'registros/' . $animal->numero_arete . '_' . now()->timestamp . '.pdf';
        $pdf->save(storage_path('app/public/' . $rutaPdf));

        $animal->update(['ruta_pdf_registro' => $rutaPdf]);

        return $animal;
    }
}
