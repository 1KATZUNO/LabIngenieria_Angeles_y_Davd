<?php

namespace App\Notifications;

use App\Contracts\NotificadorRegistro;
use App\Contracts\RepositorioPropietario;
use App\Models\Animal;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/**
 * SRP - Eje "notificacion" extraido del AnimalService original.
 */
class NotificadorRegistroEmail implements NotificadorRegistro
{
    public function __construct(private RepositorioPropietario $propietarios)
    {
    }

    public function notificar(Animal $animal): void
    {
        $propietario = $this->propietarios->buscarPorRancho($animal->rancho_id);
        if ($propietario === null) {
            return;
        }

        $cuerpo  = '<h1>Registro exitoso</h1>';
        $cuerpo .= '<p>Animal: ' . e($animal->nombre) . '</p>';
        $cuerpo .= '<p>Arete: ' . e($animal->numero_arete) . '</p>';
        $cuerpo .= '<p>Peso inicial: ' . $animal->peso_inicial_kg . ' kg</p>';

        try {
            Mail::html($cuerpo, function ($message) use ($propietario) {
                $message->to($propietario->email ?? null)
                        ->subject('BovWeight CR - Nuevo animal registrado');
            });
        } catch (\Throwable $e) {
            Log::warning('NotificadorRegistroEmail: fallo al enviar email', [
                'animal_id' => $animal->id,
                'error'     => $e->getMessage(),
            ]);
        }
    }
}
