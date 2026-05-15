<?php

namespace App\Domain;

use App\Domain\Contracts\Pesable;

/**
 * Animal con peso inicial conocido. Cumple el contrato Pesable.
 */
class AnimalConPeso extends AnimalBase implements Pesable
{
    /** @var RegistroPeso[] */
    private array $registros = [];

    public function __construct(
        string $numeroArete,
        string $nombre,
        int $razaId,
        int $ranchoId,
        private float $pesoInicialKg,
        ?\DateTimeImmutable $fechaNacimiento = null,
    ) {
        if ($pesoInicialKg <= 0) {
            throw new \InvalidArgumentException('El peso inicial debe ser positivo.');
        }
        parent::__construct($numeroArete, $nombre, $razaId, $ranchoId, $fechaNacimiento);
    }

    public function pesoInicialKg(): float
    {
        return $this->pesoInicialKg;
    }

    public function agregarRegistroPeso(RegistroPeso $registro): void
    {
        $this->registros[] = $registro;
    }

    public function calcularGananciaDiariaPromedio(): ?float
    {
        if (count($this->registros) < 2) {
            return null;
        }
        $primero = $this->registros[0];
        $ultimo  = $this->registros[count($this->registros) - 1];
        $dias = max(1, $primero->fecha()->diff($ultimo->fecha())->days);

        return ($ultimo->pesoKg() - $primero->pesoKg()) / $dias;
    }

    public function calcularIndiceCondicionCorporal(): float
    {
        return 5.0; // calculo real va aqui; mantener rango [1.0, 9.0]
    }
}
