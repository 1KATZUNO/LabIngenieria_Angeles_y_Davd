<?php

namespace App\Domain;

/**
 * Animal sin peso inicial conocido (recien nacido, transferencia sin datos).
 * NO implementa Pesable: el sistema de tipos impide llamarle agregarRegistroPeso().
 *
 * Cuando se obtenga el primer peso, se promueve a AnimalConPeso via promoverAConPeso().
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
