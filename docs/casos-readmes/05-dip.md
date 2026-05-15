# Caso 5 - DIP (Dependency Inversion Principle)

## Problema

`EstimadorPesoService` (alto nivel) dependía directamente de:

- La **facade** `Http::` de Laravel (detalle de infraestructura).
- La **URL concreta** `http://localhost:5000` hardcodeada.
- El **formato de respuesta** específico del microservicio Flask/YOLOv8 (`estimated_weight_kg`, `confidence`).

Consecuencias:
- Imposible escribir un test unitario sin levantar Flask.
- Migrar de Flask a FastAPI o de HTTP a gRPC forzaba editar la lógica de negocio.
- La cadena `'yolov8'` vivía en código de negocio.

## Solución aplicada

Se introdujo la abstracción `EstimadorPesoCliente`, con DTOs (`SolicitudEstimacion`, `EstimacionPeso`) en el dominio:

```
EstimadorPesoService  ──depende──▶  EstimadorPesoCliente  ◀──implementa──  EstimadorPesoHttpCliente
   (alto nivel)            (abstraccion)                     (bajo nivel, infraestructura)
                                                  ◀──implementa──  EstimadorPesoFakeCliente
                                                                                  (testing)
```

- El servicio de negocio recibe `EstimadorPesoCliente` por constructor.
- `EstimadorPesoHttpCliente` recibe la URL por constructor (ya no hardcodeada) y traduce HTTP ↔ DTOs.
- `EstimadorPesoFakeCliente` permite tests sin red.

## Test unitario, en 1 paso

```php
$service = new EstimadorPesoService(new EstimadorPesoFakeCliente(pesoFijo: 420.0));
$registro = $service->estimar($animalId, ['https://...']);
$this->assertEquals(420.0, $registro->peso_kg);
```

Sin Flask, sin red, sin mock HTTP complejo.
