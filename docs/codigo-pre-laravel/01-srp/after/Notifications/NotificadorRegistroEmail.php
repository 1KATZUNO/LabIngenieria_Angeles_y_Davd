<?php

namespace App\Notifications;

use App\Contracts\NotificadorRegistro;
use App\Contracts\RepositorioPropietario;
use App\Models\Animal;
use Illuminate\Contracts\Mail\Mailer;

class NotificadorRegistroEmail implements NotificadorRegistro
{
    public function __construct(
        private Mailer $mailer,
        private RepositorioPropietario $propietarios,
    ) {
    }

    public function notificar(Animal $animal): void
    {
        $propietario = $this->propietarios->buscarPorRancho($animal->rancho_id);
        if ($propietario === null) {
            return;
        }

        $cuerpo  = '<h1>Registro exitoso</h1>';
        $cuerpo .= '<p>Animal: ' . htmlspecialchars($animal->nombre) . '</p>';
        $cuerpo .= '<p>Arete: ' . htmlspecialchars($animal->numero_arete) . '</p>';
        $cuerpo .= '<p>Peso inicial: ' . $animal->peso_inicial_kg . ' kg</p>';

        $this->mailer->html($cuerpo, function ($message) use ($propietario) {
            $message->to($propietario->email)
                    ->subject('BovWeight CR - Nuevo animal registrado');
        });
    }
}
