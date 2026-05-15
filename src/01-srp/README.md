# Caso 1 - SRP (Single Responsibility Principle)

## Problema

`AnimalService::registrar()` mezclaba **tres ejes de cambio** en una sola clase:

1. **Lógica de negocio** (validación + persistencia del animal).
2. **Notificación** (armado de HTML + envío por email).
3. **Generación de PDF** (template + guardado en disco).

Cambiar la plantilla del PDF rompía los tests de pesaje. Cambiar la librería de email forzaba modificar el servicio de negocio. Imposible mockear persistencia sin arrastrar email y PDF.

## Solución aplicada

Se separó en **cuatro clases**, cada una con una sola razón de cambio:

| Clase | Razón de cambio |
|-------|-----------------|
| `AnimalService` | Reglas de negocio del registro |
| `NotificadorRegistroEmail` | Formato y envío del email |
| `GeneradorPdfRegistroAnimal` | Plantilla y almacenamiento del PDF |
| `RepositorioPropietarioDb` | Acceso a la tabla `propietarios` |

`AnimalService` recibe las dependencias por **constructor injection** contra **interfaces** (`NotificadorRegistro`, `GeneradorPdfRegistro`). Esto permite:

- Testear la validación del arete con mocks triviales (`NotificadorRegistro` y `GeneradorPdfRegistro` ambos no-op).
- Cambiar el motor de email o de PDF sin tocar la lógica de negocio.
- Reutilizar `NotificadorRegistroEmail` en otros flujos (transferencia, baja, etc.).
