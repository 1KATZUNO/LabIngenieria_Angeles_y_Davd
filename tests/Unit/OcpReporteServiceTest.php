<?php

namespace Tests\Unit;

use App\Contracts\GeneradorReporte;
use App\Services\ReporteService;
use PHPUnit\Framework\TestCase;

/**
 * OCP - ReporteService NO tiene switch.
 * Agregar un tipo nuevo no modifica este test ni el servicio.
 */
class OcpReporteServiceTest extends TestCase
{
    public function test_delega_en_el_generador_segun_tipo(): void
    {
        $service = new ReporteService([
            $this->generadorFake('progreso_peso', ['x' => 1]),
            $this->generadorFake('inventario',    ['x' => 2]),
        ]);

        $this->assertSame(['x' => 1], $service->generar('progreso_peso', 10));
        $this->assertSame(['x' => 2], $service->generar('inventario',    10));
    }

    public function test_tipo_desconocido_lanza_excepcion(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        (new ReporteService([]))->generar('inexistente', 10);
    }

    public function test_agregar_nuevo_tipo_no_modifica_el_servicio(): void
    {
        $service = new ReporteService([
            $this->generadorFake('viejo',  ['v' => 1]),
            $this->generadorFake('nuevo',  ['v' => 2]),
        ]);

        $this->assertSame(['nuevo', 'viejo'], $this->sortValues($service->tiposDisponibles()));
        $this->assertSame(['v' => 2], $service->generar('nuevo', 10));
    }

    private function generadorFake(string $tipo, array $resultado): GeneradorReporte
    {
        return new class($tipo, $resultado) implements GeneradorReporte {
            public function __construct(private string $tipoFake, private array $r) {}
            public function tipo(): string { return $this->tipoFake; }
            public function generar(int $ranchoId): array { return $this->r; }
        };
    }

    private function sortValues(array $arr): array
    {
        sort($arr);
        return $arr;
    }
}
