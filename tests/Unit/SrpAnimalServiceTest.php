<?php

namespace Tests\Unit;

use App\Contracts\GeneradorPdfRegistro;
use App\Contracts\NotificadorRegistro;
use App\Models\Animal;
use App\Services\AnimalService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * SRP - El servicio se puede probar AISLANDO sus colaboradores.
 * Sin la separacion en clases (notificador, generador PDF), seria imposible.
 */
class SrpAnimalServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_registrar_lanza_excepcion_si_falta_el_arete(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('arete es obligatorio');

        $this->servicio()->registrar(['peso_inicial_kg' => 300.0]);
    }

    public function test_registrar_lanza_excepcion_si_peso_no_positivo(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        $this->servicio()->registrar([
            'numero_arete'    => 'CR-001',
            'peso_inicial_kg' => 0,
        ]);
    }

    public function test_registrar_persiste_y_notifica_y_genera_pdf(): void
    {
        $notificador = $this->notificadorSpy();
        $generadorPdf = $this->generadorPdfSpy();

        $servicio = new AnimalService($notificador, $generadorPdf);
        $animal = $servicio->registrar([
            'numero_arete'    => 'CR-002',
            'nombre'          => 'Lupita',
            'rancho_id'       => 10,
            'peso_inicial_kg' => 320.5,
        ]);

        $this->assertInstanceOf(Animal::class, $animal);
        $this->assertDatabaseHas('animales', ['numero_arete' => 'CR-002']);
        $this->assertSame(1, $notificador->llamadas);
        $this->assertSame(1, $generadorPdf->llamadas);
    }

    private function servicio(): AnimalService
    {
        return new AnimalService($this->notificadorSpy(), $this->generadorPdfSpy());
    }

    private function notificadorSpy(): NotificadorRegistro
    {
        return new class implements NotificadorRegistro {
            public int $llamadas = 0;
            public function notificar(Animal $animal): void { $this->llamadas++; }
        };
    }

    private function generadorPdfSpy(): GeneradorPdfRegistro
    {
        return new class implements GeneradorPdfRegistro {
            public int $llamadas = 0;
            public function generar(Animal $animal): string
            {
                $this->llamadas++;
                return 'fake/' . $animal->numero_arete . '.pdf';
            }
        };
    }
}
