<?php

namespace App\Domain;

/**
 * LSP - Animal sin peso inicial conocido.
 * NO implementa Pesable: el sistema de tipos impide llamarle agregarRegistroPeso().
 */
class AnimalSinPesoInicial extends AnimalBase
{
    public function promoverAConPeso(float $pesoInicialKg): AnimalConPeso
    {
        return new AnimalConPeso(
            $this->numeroArete,
            $this->nombre,
            $this->razaId,
            $this->ranchoId,
            $pesoInicialKg,
            $this->fechaNacimiento,
        );
    }
}
