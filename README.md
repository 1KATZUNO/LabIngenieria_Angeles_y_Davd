# Lab — Diagnóstico y Reparación SOLID

**Curso:** IF7100 — Ingeniería del Software I
**Profesor:** Lic. Alonso Chavarría Cubero
**Sede:** UCR — Guanacaste
**Estudiantes:** Ángeles y David

Proyecto **Laravel 11** que corrige los 5 archivos defectuosos del lab (uno por principio SOLID) sobre el dominio de BovWeight CR.

## Stack

- **PHP** 8.3+
- **Laravel** 11.x
- **PHPUnit** 11
- **SQLite** por defecto (cero configuración para correr migraciones y tests)

## Cómo correr el proyecto

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
php artisan serve
```

## Cómo correr los tests

```bash
php artisan test
```

## Rutas API expuestas

| Método | Ruta | Principio demostrado |
|--------|------|----------------------|
| `POST` | `/api/animales` | **SRP** — `AnimalService` delega a `Notificador*` y `GeneradorPdf*` |
| `GET`  | `/api/reportes/tipos` | **OCP** — lista tipos registrados sin tocar `ReporteService` |
| `GET`  | `/api/reportes/{tipo}/rancho/{ranchoId}` | **OCP** — despacha al `GeneradorReporte` correcto |
| `POST` | `/api/estimaciones` | **DIP** — usa `EstimadorPesoCliente` (HTTP en prod, Fake en tests) |

## Los 5 casos SOLID

| # | Principio | Archivos clave en `app/` | README detallado |
|---|-----------|--------------------------|------------------|
| 1 | **SRP** | `Services/AnimalService.php`, `Notifications/NotificadorRegistroEmail.php`, `Pdf/GeneradorPdfRegistroAnimal.php`, `Repositories/RepositorioPropietarioDb.php` | [01-srp.md](docs/casos-readmes/01-srp.md) |
| 2 | **OCP** | `Contracts/GeneradorReporte.php`, `Services/ReporteService.php`, `Reportes/*` (4 implementaciones) | [02-ocp.md](docs/casos-readmes/02-ocp.md) |
| 3 | **LSP** | `Contracts/Pesable.php`, `Domain/AnimalBase.php`, `Domain/AnimalConPeso.php`, `Domain/AnimalSinPesoInicial.php` | [03-lsp.md](docs/casos-readmes/03-lsp.md) |
| 4 | **ISP** | `Contracts/{Lector,Escritor,Registrador,Gestor,Estadisticas}*.php`, `Reporting/ReportadorSoloLectura.php`, `Repositories/GestorAnimalCompleto.php` | [04-isp.md](docs/casos-readmes/04-isp.md) |
| 5 | **DIP** | `Contracts/EstimadorPesoCliente.php`, `Domain/{Solicitud,Estimacion}*.php`, `Services/EstimadorPesoService.php`, `Infrastructure/EstimadorPeso{Http,Fake}Cliente.php` | [05-dip.md](docs/casos-readmes/05-dip.md) |

## Fichas de análisis

Las 5 fichas (3 preguntas por caso, completadas antes de implementar la corrección) están en [`docs/fichas-analisis.md`](docs/fichas-analisis.md).

## Estructura

```
.
├── app/
│   ├── Contracts/              # 12 interfaces (Notificador, Pdf, Pesable, ISP×5, ...)
│   ├── Domain/                 # AnimalBase, AnimalConPeso, AnimalSinPesoInicial,
│   │                           # SolicitudEstimacion, EstimacionPeso, RegistroPesoVo
│   ├── Services/               # AnimalService, ReporteService, EstimadorPesoService
│   ├── Notifications/          # NotificadorRegistroEmail
│   ├── Pdf/                    # GeneradorPdfRegistroAnimal
│   ├── Reportes/               # 4 implementaciones de GeneradorReporte
│   ├── Reporting/              # ReportadorSoloLectura
│   ├── Repositories/           # RepositorioPropietarioDb, GestorAnimalCompleto
│   ├── Infrastructure/         # EstimadorPesoHttpCliente, EstimadorPesoFakeCliente
│   ├── Http/Controllers/       # AnimalRegistro, Reporte, Peso, Estimacion
│   ├── Models/                 # Animal, RegistroPeso (Eloquent)
│   └── Providers/              # AppServiceProvider (bindings de SRP, OCP, DIP)
├── routes/api.php              # 4 endpoints
├── database/migrations/        # animales, registros_peso, propietarios
├── tests/Unit/                 # 1 test por principio (SRP/OCP/LSP/ISP/DIP)
└── docs/
    ├── fichas-analisis.md      # Las 5 fichas
    ├── casos-readmes/          # README detallado por principio
    └── codigo-pre-laravel/     # Codigo original (before/after) sin scaffold
```

## Tests incluidos

| Archivo | Principio | Qué cubre |
|---------|-----------|-----------|
| `tests/Unit/SrpAnimalServiceTest.php` | SRP | Aislamiento: el servicio se prueba mockeando notificador y generador PDF |
| `tests/Unit/OcpReporteServiceTest.php` | OCP | Despacho dinámico sin switch; agregar tipo no modifica el servicio |
| `tests/Unit/LspPesableTest.php` | LSP | `AnimalConPeso` cumple `Pesable`; `AnimalSinPesoInicial` NO lo implementa |
| `tests/Unit/IspInterfacesSegregadasTest.php` | ISP | `ReportadorSoloLectura` implementa solo lo que necesita |
| `tests/Unit/DipEstimadorPesoServiceTest.php` | DIP | `EstimadorPesoService` se testea con `EstimadorPesoFakeCliente` (sin red) |
