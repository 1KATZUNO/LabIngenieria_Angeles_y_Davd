<?php

namespace Tests\Unit;

use App\Contracts\Pesable;
use App\Domain\AnimalConPeso;
use App\Domain\AnimalSinPesoInicial;
use App\Domain\RegistroPesoVo;
use PHPUnit\Framework\TestCase;

/**
 * LSP - AnimalConPeso cumple Pesable; AnimalSinPesoInicial no lo implementa.
 */
class LspPesableTest extends TestCase
{
    public function test_animal_con_peso_cumple_el_contrato_pesable(): void
    {
        $animal = new AnimalConPeso('CR-001', 'Lupita', 1, 10, 300.0);

        $this->assertInstanceOf(Pesable::class, $animal);

        // Sin registros aun: GDP debe ser null por contrato (< 2 registros).
        $this->assertNull($animal->calcularGananciaDiariaPromedio());

        // ICC en rango [1.0, 9.0] por contrato.
        $icc = $animal->calcularIndiceCondicionCorporal();
        $this->assertGreaterThanOrEqual(1.0, $icc);
        $this->assertLessThanOrEqual(9.0, $icc);
    }

    public function test_gdp_se_calcula_con_dos_o_mas_registros(): void
    {
        $animal = new AnimalConPeso('CR-002', 'Toro', 1, 10, 300.0);

        $animal->agregarRegistroPeso(new RegistroPesoVo(300.0, new \DateTimeImmutable('2026-01-01')));
        $animal->agregarRegistroPeso(new RegistroPesoVo(330.0, new \DateTimeImmutable('2026-01-11')));

        $this->assertEqualsWithDelta(3.0, $animal->calcularGananciaDiariaPromedio(), 0.01);
    }

    public function test_animal_sin_peso_NO_implementa_pesable(): void
    {
        $sinPeso = new AnimalSinPesoInicial('CR-003', 'Recien Nacido', 1, 10);

        $this->assertNotInstanceOf(Pesable::class, $sinPeso);
    }

    public function test_promover_a_con_peso_devuelve_pesable(): void
    {
        $sinPeso = new AnimalSinPesoInicial('CR-004', 'Crecido', 1, 10);
        $conPeso = $sinPeso->promoverAConPeso(150.0);

        $this->assertInstanceOf(AnimalConPeso::class, $conPeso);
        $this->assertInstanceOf(Pesable::class, $conPeso);
        $this->assertSame(150.0, $conPeso->pesoInicialKg());
    }
}
