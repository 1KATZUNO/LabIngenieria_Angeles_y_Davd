# Caso 2 - OCP (Open/Closed Principle)

## Problema

`ReporteService::generar()` contenía un `switch` que crecía con cada nuevo tipo de reporte. Agregar `resumen_mensual` o `reporte_veterinario` exigía **abrir y modificar** el archivo, con riesgo de romper los casos existentes.

## Solución aplicada

1. Se definió la interfaz `GeneradorReporte` con `tipo(): string` y `generar(int $ranchoId): array`.
2. Cada tipo de reporte vive en su propia clase (`ReporteProgresoPeso`, `ReporteCondicionCorporal`, `ReporteInventario`).
3. `ReporteService` recibe un **iterable de generadores** por constructor y los indexa por `tipo()`. No conoce los tipos concretos.

### Agregar un nuevo reporte

Solo dos pasos, sin tocar código existente:

1. Crear `ReporteXyz implements GeneradorReporte`.
2. Registrar la clase en el contenedor (en Laravel: `tagged('reportes')` o agregarla al binding del servicio).

Se incluye `ReporteResumenMensual` como prueba de que la extensión funciona sin modificar `ReporteService`.

## Notas técnicas

- En Laravel se puede registrar con `$this->app->tag([...], 'reportes')` y resolver con `tagged('reportes')`.
- Si se requiere lazy loading, se puede inyectar un `Container` en lugar del iterable.
