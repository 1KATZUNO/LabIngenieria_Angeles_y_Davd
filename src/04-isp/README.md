# Caso 4 - ISP (Interface Segregation Principle)

## Problema

`IGestorAnimal` agrupaba **9 métodos** que mezclaban escritura, lectura, fotografías y estadísticas. `ReportadorSoloLectura` solo necesitaba 4 (lectura/estadísticas), pero estaba obligada a implementar **5 stubs que lanzaban `BadMethodCallException`**.

Cualquier método agregado a la interfaz forzaba a tocar `ReportadorSoloLectura` aunque no tuviera nada que ver con reportes.

## Solución aplicada

Se descompuso la interfaz gorda en **cinco interfaces cohesivas**:

| Interfaz | Responsabilidad |
|----------|-----------------|
| `LectorAnimal` | Búsqueda y listado |
| `EscritorAnimal` | CRUD de animales |
| `RegistradorPeso` | Registro e historial de peso |
| `GestorFotografias` | Asociar fotos a registros |
| `EstadisticasRancho` | Métricas agregadas |

- `ReportadorSoloLectura` implementa **solo** `LectorAnimal` + `EstadisticasRancho`. Cero stubs.
- `GestorAnimalCompleto` (ejemplo) implementa las cinco cuando hace falta todo.

## Beneficio

- Agregar `actualizarRaza(int $id, int $razaId)` toca solo `EscritorAnimal` y sus implementadores reales. `ReportadorSoloLectura` ni se entera.
- Los tests de cada interfaz son independientes.
- El contrato de cada clase describe **exactamente** lo que sabe hacer.
