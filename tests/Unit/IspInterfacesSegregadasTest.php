<?php

namespace Tests\Unit;

use App\Contracts\EscritorAnimal;
use App\Contracts\EstadisticasRancho;
use App\Contracts\GestorFotografias;
use App\Contracts\LectorAnimal;
use App\Contracts\RegistradorPeso;
use App\Reporting\ReportadorSoloLectura;
use App\Repositories\GestorAnimalCompleto;
use PHPUnit\Framework\TestCase;

/**
 * ISP - ReportadorSoloLectura SOLO implementa lo que necesita.
 * GestorAnimalCompleto implementa todas las interfaces cuando hace falta.
 */
class IspInterfacesSegregadasTest extends TestCase
{
    public function test_reportador_solo_lectura_implementa_solo_lectura_y_estadisticas(): void
    {
        $reportador = new ReportadorSoloLectura();

        $this->assertInstanceOf(LectorAnimal::class, $reportador);
        $this->assertInstanceOf(EstadisticasRancho::class, $reportador);
        $this->assertNotInstanceOf(EscritorAnimal::class, $reportador);
        $this->assertNotInstanceOf(RegistradorPeso::class, $reportador);
        $this->assertNotInstanceOf(GestorFotografias::class, $reportador);
    }

    public function test_gestor_completo_implementa_todas_las_interfaces(): void
    {
        $gestor = new GestorAnimalCompleto();

        $this->assertInstanceOf(LectorAnimal::class, $gestor);
        $this->assertInstanceOf(EscritorAnimal::class, $gestor);
        $this->assertInstanceOf(RegistradorPeso::class, $gestor);
        $this->assertInstanceOf(GestorFotografias::class, $gestor);
        $this->assertInstanceOf(EstadisticasRancho::class, $gestor);
    }
}
