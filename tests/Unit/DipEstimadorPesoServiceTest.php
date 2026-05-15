<?php

namespace Tests\Unit;

use App\Infrastructure\EstimadorPesoFakeCliente;
use App\Models\Animal;
use App\Services\EstimadorPesoService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * DIP - EstimadorPesoService se prueba con EstimadorPesoFakeCliente.
 * Cero Flask, cero red, cero mocks complejos.
 */
class DipEstimadorPesoServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_lanza_excepcion_si_no_hay_fotos(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        $service = new EstimadorPesoService(new EstimadorPesoFakeCliente());
        $service->estimar(1, []);
    }

    public function test_lanza_excepcion_si_mas_de_5_fotos(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Maximo 5 fotografias');

        $service = new EstimadorPesoService(new EstimadorPesoFakeCliente());
        $service->estimar(1, array_fill(0, 6, 'https://example.com/foto.jpg'));
    }

    public function test_persiste_registro_con_el_resultado_del_cliente(): void
    {
        $animal = Animal::create([
            'numero_arete'    => 'CR-100',
            'peso_inicial_kg' => 100.0,
        ]);

        $service = new EstimadorPesoService(new EstimadorPesoFakeCliente(
            pesoFijo: 420.0,
            confianzaFija: 0.95,
        ));

        $registro = $service->estimar($animal->id, ['https://example.com/foto.jpg']);

        $this->assertSame(420.0, $registro->peso_kg);
        $this->assertSame(95.0,  $registro->confianza_porcentaje);
        $this->assertSame('fake', $registro->metodo_estimacion);
    }
}
