<?php
// VIOLACION ISP - archivo para diagnostico
// Archivo: app/Contracts/IGestorAnimal.php

namespace App\Contracts;

use App\Domain\Animal;
use App\Domain\RegistroPeso;

/**
 * Interfaz gorda: combina operaciones de escritura Y de lectura.
 * Cualquier implementador que solo necesite leer debe igualmente
 * implementar los metodos de escritura, aunque sea con stubs vacios.
 */
interface IGestorAnimal
{
    // Operaciones de escritura (Command)
    public function crear(array $datos): Animal;
    public function actualizar(int $id, array $datos): Animal;
    public function eliminar(int $id): void;
    public function agregarRegistroPeso(int $animalId, RegistroPeso $registro): void;
    public function asignarFotografia(int $registroId, string $urlFoto): void;

    // Operaciones de lectura (Query)
    public function buscarPorArete(string $arete): ?Animal;
    public function listarPorRancho(int $ranchoId): array;
    public function obtenerHistorialPeso(int $animalId): array;
    public function calcularEstadisticasRancho(int $ranchoId): array;
}

// Implementacion que SOLO necesita leer
class ReportadorSoloLectura implements IGestorAnimal
{
    // Metodos de escritura: STUBS VACIOS (senal de ISP violado)
    public function crear(array $datos): Animal
    {
        throw new \BadMethodCallException('Operacion no soportada: ReportadorSoloLectura es de solo lectura.');
    }
    public function actualizar(int $id, array $datos): Animal
    {
        throw new \BadMethodCallException('Operacion no soportada.');
    }
    public function eliminar(int $id): void
    {
        throw new \BadMethodCallException('Operacion no soportada.');
    }
    public function agregarRegistroPeso(int $animalId, RegistroPeso $registro): void
    {
        throw new \BadMethodCallException('Operacion no soportada.');
    }
    public function asignarFotografia(int $registroId, string $urlFoto): void
    {
        throw new \BadMethodCallException('Operacion no soportada.');
    }

    // Metodos de lectura: implementacion real
    public function buscarPorArete(string $arete): ?Animal { return null; }
    public function listarPorRancho(int $ranchoId): array { return []; }
    public function obtenerHistorialPeso(int $animalId): array { return []; }
    public function calcularEstadisticasRancho(int $ranchoId): array { return []; }
}
