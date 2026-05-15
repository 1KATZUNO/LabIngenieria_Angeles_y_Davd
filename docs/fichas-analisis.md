# Fichas de Análisis — Lab: Diagnóstico y Reparación SOLID

> Curso: IF7100 — Ingeniería del Software I
> Estudiantes: Ángeles y David
> Profesor: Lic. Alonso Chavarría Cubero
> UCR — Sede Guanacaste

Para cada caso se completa la ficha **antes** de implementar la corrección.

---

## Caso 1 — SRP — `AnimalService.php`

**1. ¿Cuántos 'actores' distintos tienen razones para pedir cambios a esta clase?**

Tres actores:

1. **Equipo de negocio / producto** — cambia reglas de validación o el modelo de datos del registro (ej. agregar campo `chip_rfid`).
2. **Equipo de comunicaciones / marketing** — cambia el copy, la plantilla HTML o la lista de destinatarios del email.
3. **Equipo de reportes / cumplimiento** — cambia el formato del PDF, los campos visibles o la ruta de almacenamiento.

**2. Nombre los ejes de cambio:**

- **Eje 1:** Lógica de negocio del registro (validación + persistencia del animal).
- **Eje 2:** Notificación al propietario (formato y canal del email).
- **Eje 3:** Generación y almacenamiento del PDF del registro.

**3. Si tuviéramos que escribir una prueba unitaria para la validación del arete, ¿qué dependencias habría que mockear?**

Hoy, **todas** las dependencias externas para probar una sola línea de validación:
`DB`, `Mail`, `Pdf` (DomPDF), `Animal::create`, `storage_path()`, `now()`. Es imposible aislar la validación sin levantar Laravel completo. Tras el refactor: cero mocks — la validación se ejecuta antes de tocar cualquier colaborador.

---

## Caso 2 — OCP — `ReporteService.php`

**1. ¿Cuántos archivos habría que modificar para agregar el tipo `resumen_mensual`?**

En la versión original: **un archivo** (`ReporteService.php`), pero con riesgo de romper los tres tipos existentes — cualquier bug en el `switch` afecta a todos.

Tras el refactor: **un archivo nuevo** (`ReporteResumenMensual.php`) + registro en el contenedor. Cero modificaciones a código existente.

**2. ¿Qué abstracción (interfaz o clase base) permitiría agregar nuevos tipos sin tocar `ReporteService`?**

Una interfaz `GeneradorReporte` con dos métodos:

- `tipo(): string` — identificador del tipo de reporte.
- `generar(int $ranchoId): array` — produce el reporte.

Cada tipo concreto implementa la interfaz.

**3. ¿Cómo debería `ReporteService` recibir el generador correcto? (constructor injection, factory, service locator...)**

**Constructor injection con un `iterable<GeneradorReporte>`**. En el constructor se indexan los generadores por `tipo()`. En Laravel se registran con `tagged('reportes')`. Esto es preferible a un factory + switch (volvería al problema original) o a un service locator (oculta dependencias).

---

## Caso 3 — LSP — `AnimalSinPeso.php`

**1. ¿Cuál es el contrato que `Animal` promete con `agregarRegistroPeso()`?**

El contrato es: "dado un `RegistroPeso` válido, el animal lo agrega a su historial. **No lanza excepciones por la naturaleza del animal**; solo por argumentos inválidos." `AnimalSinPeso` rompe esto al lanzar `LogicException` siempre.

Igualmente `calcularGananciaDiariaPromedio()` promete `null` **solo si hay < 2 registros**, y `calcularIndiceCondicionCorporal()` promete un valor en `[1.0, 9.0]`.

**2. Si el problema es que `AnimalSinPeso` no puede tener registros de peso, ¿debería heredar de `Animal`? ¿Cuál es la alternativa de diseño?**

**No**. Si una subclase no puede cumplir el contrato del padre, **no debería heredar**. La alternativa es **separar la capacidad** en una interfaz: solo los animales que pueden tener registros de peso la implementan.

**3. Proponga una jerarquía de clases alternativa que no viole LSP.**

```
AnimalBase (abstracta)
  ├── AnimalConPeso       implements Pesable
  └── AnimalSinPesoInicial  (NO implementa Pesable)

interface Pesable {
  agregarRegistroPeso(RegistroPeso): void
  calcularGananciaDiariaPromedio(): ?float
  calcularIndiceCondicionCorporal(): float  // [1.0, 9.0]
}
```

El controlador tipa contra `Pesable`, no contra `AnimalBase`. El compilador/PHPStan impide pasarle un `AnimalSinPesoInicial`. Cuando se obtiene el primer peso, se llama `promoverAConPeso(float): AnimalConPeso`.

---

## Caso 4 — ISP — `IGestorAnimal.php`

**1. Cuente los métodos de `IGestorAnimal` que `ReportadorSoloLectura` implementa con stubs. ¿Cuántos?**

**Cinco stubs** que lanzan `BadMethodCallException`:

1. `crear()`
2. `actualizar()`
3. `eliminar()`
4. `agregarRegistroPeso()`
5. `asignarFotografia()`

(de 9 métodos totales en la interfaz)

**2. Si añadimos un método `actualizarRaza(int $id, int $razaId)` a `IGestorAnimal`, ¿cuántos archivos habría que tocar?**

Mínimo **dos**: la interfaz + `ReportadorSoloLectura` (forzado a agregar otro stub) + cualquier otra implementación que exista, aunque no tenga nada que ver con razas. En la práctica: tantos archivos como implementaciones haya. Con la interfaz segregada solo se toca `EscritorAnimal` y sus implementadores reales.

**3. ¿En cuántas interfaces más cohesivas descompondría `IGestorAnimal`? Proponga los nombres.**

**Cinco interfaces** organizadas por responsabilidad:

| Interfaz | Métodos |
|----------|---------|
| `LectorAnimal` | `buscarPorArete`, `listarPorRancho` |
| `EscritorAnimal` | `crear`, `actualizar`, `eliminar` |
| `RegistradorPeso` | `agregarRegistroPeso`, `obtenerHistorialPeso` |
| `GestorFotografias` | `asignarFotografia` |
| `EstadisticasRancho` | `calcularEstadisticasRancho` |

`ReportadorSoloLectura` implementa solo `LectorAnimal` + `EstadisticasRancho`. `GestorAnimalCompleto` puede implementarlas todas si lo necesita.

---

## Caso 5 — DIP — `EstimadorPesoService.php`

**1. Identifique el módulo de alto nivel y el módulo de bajo nivel en este código.**

- **Alto nivel:** `EstimadorPesoService` (política de negocio: validar fotos, orquestar estimación, persistir el registro).
- **Bajo nivel:** El cliente HTTP de Laravel (`Http::`) más la URL `http://localhost:5000` del microservicio Flask/YOLOv8.

El alto nivel está acoplado directamente al bajo nivel: viola DIP.

**2. ¿Cuántos pasos se necesitarían para escribir un test unitario de `estimar()` sin levantar Flask?**

En el código original: **muchos** y frágiles — instalar `Http::fake()` de Laravel, mockear la respuesta JSON exacta, levantar el modelo Eloquent, mockear `RegistroPeso::create`, etc. Cualquier cambio del microservicio invalida el test.

Tras el refactor: **un paso**. Inyectar `EstimadorPesoFakeCliente` con valores prefijados:

```php
$service = new EstimadorPesoService(new EstimadorPesoFakeCliente(pesoFijo: 420.0));
```

**3. Proponga el nombre de la interfaz (abstracción) que debería interponerse entre `EstimadorPesoService` y el cliente HTTP.**

`EstimadorPesoCliente` (en `App\Contracts`). Recibe un `SolicitudEstimacion` (DTO de entrada) y devuelve un `EstimacionPeso` (DTO de salida). Las implementaciones concretas (`EstimadorPesoHttpCliente`, `EstimadorPesoGrpcCliente`, `EstimadorPesoFakeCliente`) viven en infraestructura.
