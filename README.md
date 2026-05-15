# Lab — Diagnóstico y Reparación SOLID

**Curso:** IF7100 — Ingeniería del Software I
**Profesor:** Lic. Alonso Chavarría Cubero
**Sede:** UCR — Guanacaste
**Estudiantes:** Ángeles y David

Repositorio con las correcciones del lab. Para cada uno de los 5 principios SOLID hay un archivo defectuoso (`before/`) y la versión corregida (`after/`) acompañada de un `README.md` que explica el cambio.

## Estructura

```
.
├── README.md
├── docs/
│   └── fichas-analisis.md       # Las 5 fichas de análisis completas
└── src/
    ├── 01-srp/
    │   ├── README.md            # Explicación del refactor
    │   ├── before/AnimalService.php
    │   └── after/               # Service + Notificador + GeneradorPdf + Repos
    ├── 02-ocp/
    │   ├── README.md
    │   ├── before/ReporteService.php
    │   └── after/               # GeneradorReporte + 4 implementaciones
    ├── 03-lsp/
    │   ├── README.md
    │   ├── before/AnimalSinPeso.php
    │   └── after/               # AnimalBase + AnimalConPeso/SinPesoInicial + Pesable
    ├── 04-isp/
    │   ├── README.md
    │   ├── before/IGestorAnimal.php
    │   └── after/               # 5 interfaces segregadas + 2 implementaciones
    └── 05-dip/
        ├── README.md
        ├── before/EstimadorPesoService.php
        └── after/               # EstimadorPesoCliente + DTOs + 2 implementaciones
```

## Resumen de los 5 casos

| # | Principio | Síntoma | Solución |
|---|-----------|---------|----------|
| 1 | **SRP** | Una clase hace registro + email + PDF | Separar en `AnimalService`, `NotificadorRegistroEmail`, `GeneradorPdfRegistroAnimal` |
| 2 | **OCP** | `switch` que crece con cada nuevo reporte | Interfaz `GeneradorReporte` + registro de implementaciones |
| 3 | **LSP** | `AnimalSinPeso` lanza excepción en métodos heredados | Reemplazar herencia rota por interfaz `Pesable` |
| 4 | **ISP** | Interfaz con 9 métodos; 5 stubs en `ReportadorSoloLectura` | Descomponer en 5 interfaces cohesivas |
| 5 | **DIP** | Servicio de negocio hardcodea URL Flask + facade HTTP | Interfaz `EstimadorPesoCliente` + DTOs + adaptador HTTP |

## Cómo leer cada caso

1. Abrir `src/0X-yyy/README.md` para entender el problema y la solución.
2. Comparar `before/` con `after/`.
3. Las fichas de análisis (3 preguntas por caso) están todas juntas en [`docs/fichas-analisis.md`](docs/fichas-analisis.md).

## Convenciones del repo

- **PHP 8.1+** (usa `readonly`, `enum`, named arguments).
- **Sin framework asumido** más allá de los `use` originales del lab (Laravel facades). Los archivos `after/` reemplazan las facades por dependencias inyectadas.
- **Commits Conventional Commits**.
