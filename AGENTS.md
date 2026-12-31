# AGENTS.md

## Formato del proyecto
- Aplicación Laravel 11 / PHP 8.2 con vistas Blade y JS/CSS vanilla compilados con Vite; no hay una aplicación de framework frontend a pesar de las dependencias `lit`/Alpine.
- Este CRM es una capa central de administración y analítica sobre múltiples bases de datos de buckets: cada `Bucket` apunta a su propia base de datos, y los usuarios pueden trabajar en uno o más buckets.
- Los cambios administrativos pueden pertenecer solo a la base de datos central de la aplicación o requerir replicación en una o más bases de datos de buckets; verifica el alcance deseado antes de modificar flujos de asignación de usuarios/buckets.
- Las rutas principales de la aplicación están en `routes/web.php`; las rutas de cuentas/blacklist con alcance de bucket están separadas en `routes/accounts.php` y solo se cargan dentro del grupo de middleware `auth` + `bucket.connection`.
- Las áreas de funcionalidad están mayormente emparejadas entre `app/Http/Controllers/*`, `resources/views/*` y `resources/js/modules/*` (users, employees, roles, buckets, telephony-servers, blacklist, accounts).

## Comandos
- Instalar/actualizar dependencias: `composer install` y `npm install`.
- Stack completo de desarrollo: `composer run dev` inicia `php artisan serve`, el listener de colas, Pail logs y Vite de forma concurrente.
- Pruebas de backend: `php artisan test`; pruebas enfocadas: `php artisan test tests/Feature/Auth/AuthenticationTest.php --filter="users can authenticate"`.
- Formateo de PHP con Laravel Pint: `vendor/bin/pint` (no hay `pint.json` en el repositorio; aplican los valores por defecto).
- Compilación frontend: `npm run build`; solo el servidor dev de Vite: `npm run dev`.

## Precauciones de verificación actuales
- `npm run build` compila correctamente (verificado el 2026-09). Si vuelve a fallar antes de empaquetar, revisar primero `vite.config.js`, que debe listar únicamente entradas que existan.
- `php artisan view:cache` compila las 108 vistas correctamente (verificado el 2026-09). Las vistas usan los componentes propios `oca-*` (`oca-primary-button`, `oca-text-input`, `oca-modal-dialog`); no existen los componentes de Breeze `primary-button`, `text-input` ni `modal`, por lo que no se deben usar `<x-primary-button>`, `<x-text-input>` ni `<x-modal>` en vistas nuevas.
- `php artisan test` falla actualmente contra la conexión configurada de SQL Server: el `UserFactory` por omisión no incluye los campos no nulos `active`/`authorized`, y `/` redirige al login mientras `tests/Feature/ExampleTest.php` espera 200.
- Las líneas de entorno de pruebas con sqlite en `phpunit.xml` están comentadas, por lo que las pruebas usan la configuración de la base de datos de la aplicación salvo que se cambie explícitamente.

## Contexto de base de datos y buckets
- Las tablas normales de la aplicación usan la conexión por defecto de Laravel; los datos del bucket se seleccionan dinámicamente en `database.connections.bucket_connection` mediante `App\Services\ConfigDatabaseService` usando el campo `database` de `App\Models\Bucket`.
- El middleware `bucket.connection` (`App\Http\Middleware\ConfigureBucketConnection`) configura `App\Support\BucketContext`; el código bajo `/accounts/{bucket}/...` y las rutas de blacklist/códigos de resultado por bucket deben usar `BucketContext::db()` o `DB::connection('bucket_connection')`.
- La configuración base de la conexión de bucket vive en `config/credentials.php`, no en `.env`; cambiarla requiere revisar `ConfigDatabaseService` y `BucketsController::verifydatabase`.
- El dashboard soporta métricas globales entre buckets y métricas por bucket; las vistas por bucket deben inicializar/usar `bucket_connection`, mientras que las vistas globales pueden necesitar iterar o agregar datos de múltiples buckets.

## Assets del frontend
- `vite.config.js` declara muchos puntos de entrada individuales de JS/CSS, y las archivos Blade también llaman `@vite(...)`; al agregar o eliminar módulos JS, mantén sincronizada tanto la referencia en Blade como la lista de inputs de Vite.
- `resources/views/layouts/main.blade.php` carga el global `resources/js/app.js` y `resources/js/layout.js`; los módulos específicos de cada página se agregan normalmente en el `@section('scripts')` de cada página.
- Tailwind solo escanea las vistas Blade/de storage framework (`tailwind.config.js`), no archivos JS, por lo que las clases construidas únicamente en cadenas de JS pueden purgarse.
- De forma prioritaria, todo lo que pueda renderizarse en Blade debe renderizarse en Blade. Utilizar JavaScript únicamente cuando sea necesario para interacción, ordenamiento dinámico, gráficos o comportamiento que no pueda resolverse server-side.

## Autenticación y permisos
- El login usa un único campo `login` que puede ser nombre de usuario o correo electrónico (`App\Http\Requests\Auth\LoginRequest`), y requiere que `users.authorized` sea verdadero después de `Auth::attempt`.
- Los permisos de rutas usan el alias personalizado de middleware `permission` en `bootstrap/app.php`; las validaciones en Blade usan la directiva personalizada `@permission` de `App\Providers\AppServiceProvider`.


# CRM de Cobranza — Contexto del Proyecto

## 1. Objetivo

Este proyecto es la modernización de un CRM de cobranza para una empresa dedicada a la recuperación de cartera vencida/castigada.

El sistema anterior está desarrollado en VB.NET / .NET Framework con WinForms.

La nueva plataforma está siendo desarrollada principalmente con Laravel 11 y mantiene compatibilidad con las bases de datos existentes de cobranza.

El sistema administra múltiples carteras o `Buckets`. Cada Bucket representa una unidad operativa de cobranza y actualmente puede tener su propia base de datos SQL Server.

---

## 2. Stack actual

- Laravel 11
- PHP
- SQL Server
- Blade
- JavaScript
- ApexCharts
- Arquitectura basada en Services, Repositories, DTOs y Analytics

Evitar introducir frameworks, librerías o patrones adicionales sin que exista una necesidad concreta.

---

## 3. Principios del proyecto

### 3.1 No romper funcionalidad existente

El sistema ya tiene módulos funcionando.

Antes de modificar arquitectura, modelos o nombres:

1. Revisar la implementación actual.
2. Revisar los usos existentes.
3. Mantener compatibilidad.
4. Refactorizar únicamente cuando exista un beneficio concreto.

No realizar refactors únicamente por estética.

### 3.2 Desarrollo incremental

Se trabaja paso a paso:

1. Definir funcionalidad.
2. Confirmar estructura real de BD.
3. Crear Repository.
4. Crear DTO.
5. Crear Service.
6. Validar datos.
7. Integrar Controller.
8. Integrar Blade/JavaScript.
9. Continuar con la siguiente funcionalidad.

Evitar implementar varias capas o funcionalidades futuras de forma anticipada.

### 3.3 Convenciones Laravel

Para validaciones se utiliza preferentemente:

```php
$validator = Validator::make($request->all(), [
    // reglas
]);

if ($validator->fails()) {
    // respuesta
}

$data = $validator->validated();
```

Preferir este patrón sobre:

```php
$request->validate(...);
```

cuando se modifique código existente.

---

# 4. Arquitectura de usuarios

La arquitectura actual es:

```text
User = identidad / autenticación / autorización
Employee = información laboral opcional
Role / Permission = capacidades
User <-> Bucket = asignación operativa
```

## Relaciones

Un `User` puede existir sin `Employee`.

Un `Employee` puede existir sin `User`.

La relación conceptual es:

```text
User 0..1 <-> 0..1 Employee
```

Los Buckets se asignan a `User`, NO a `Employee`.

```text
User N:M Bucket
```

La antigua entidad `Adviser` fue eliminada.

No volver a introducir una entidad `Adviser`.

El concepto de asesor dentro del sistema corresponde a un `User` que tiene una asignación a un Bucket.

---

# 5. Roles y permisos

Actualmente existen roles como:

- Administrador
- Gerencia
- Supervisor

Tablas principales:

```text
roles
role_user
permissions
permission_role
```

El modelo `User` dispone de:

```php
roles()
hasRole()
hasPermission()
```

Existe middleware:

```text
permission
```

para proteger rutas según permisos.

---

# 6. Buckets

`Bucket` representa una cartera/unidad operativa.

Actualmente cada Bucket puede apuntar a una base SQL Server diferente.

La conexión dinámica se realiza mediante:

```text
ConfigDatabaseService
```

y las consultas de la base del Bucket utilizan:

```php
DB::connection('bucket_connection')
```

No asumir que la base central y la base del Bucket son la misma.

---

# 7. Asignación User <-> Bucket

La tabla de relación es:

```text
user_bucket_assignments
```

Su estructura conceptual actual es:

```text
id
user_id
bucket_id
bucket_user_id
assignment_type
status
created_at
updated_at
```

## IMPORTANTE

El campo correcto es:

```text
bucket_user_id
```

No utilizar:

```text
external_user_id
```

El campo `active` fue eliminado de esta relación.

Se utiliza:

```text
status
```

Las constantes actuales son:

```php
public const TYPE_EXISTING_USER = 1;
public const TYPE_CREATED_BY_CRM = 2;

public const STATUS_ACTIVE = 1;
public const STATUS_INACTIVE = 2;
```

`bucket_user_id` representa el identificador que el User tiene dentro de la base física del Bucket.

Ejemplo:

```text
users.id = 37

user_bucket_assignments:
    user_id        = 37
    bucket_id      = 5
    bucket_user_id = 125
```

Dentro de la base del Bucket:

```text
GESTIONTELEFONICA.GESTOR = 125
CONVENIOS.GESTOR = 125
```

Por tanto, la relación es:

```text
GESTOR
   ↓
bucket_user_id
   ↓
User
```

Esta relación es fundamental para Analytics.

---

# 8. Employee

Existe módulo `Employee`, pero actualmente es secundario.

La asociación `User <-> Employee` ya funciona.

No continuar desarrollando historial laboral, movimientos de empleados u otras funcionalidades de RH salvo que sea solicitado explícitamente.

---

# 9. Arquitectura Analytics

Actualmente existe:

```text
app/Analytics/
├── Aggregators/
├── Calculators/
├── Criteria/
├── DTOs/
├── Enums/
├── Presenters/
├── Registry/
├── Repositories/
├── Services/
└── Support/
```

Los componentes específicos de Analytics deben permanecer dentro de:

```text
app/Analytics
```

No moverlos a los Repositories o Services generales sin una razón concreta.

---

# 10. Criteria de Analytics

Existe:

```text
app/Analytics/Criteria/UserAnalyticsCriteriaDTO.php
```

con:

```php
final readonly class UserAnalyticsCriteriaDTO
{
    public function __construct(
        public CarbonImmutable $dateFrom,
        public CarbonImmutable $dateTo
    ) {}
}
```

Aunque el nombre contiene `User`, actualmente también se reutiliza para Analytics del Bucket.

No renombrarlo por ahora.

---

# 11. Dashboard

El dashboard tiene dos modos.

## Dashboard general

Ruta conceptual:

```text
/dashboard
```

Muestra información consolidada de todos los Buckets.

Parte actual:

```php
if (!$bucket) {

    $metrics = BucketMetric::selectRaw(
        'count(*) as buckets,
         sum(accounts) as accounts,
         sum(current_balance) as current_balance'
    )->first();

    $users = User::where('active', true)->count();

    $buckets = $this->getUserBucketAssignments(Auth::user());

    return view('dashboard.general', compact('metrics', 'buckets'))
        ->with(['users' => $users]);
}
```

## Dashboard de Bucket

La misma entrada recibe opcionalmente un Bucket:

```text
/dashboard/{bucket?}
```

Cuando existe Bucket se muestra el dashboard individual.

El selector de Bucket utiliza los Buckets asignados al usuario autenticado.

---

# 12. Buckets disponibles para el usuario

Existe:

```php
private function getUserBucketAssignments(User $user)
```

Su finalidad es obtener los Buckets que puede seleccionar el usuario.

Debe considerar:

```text
user_bucket_assignments.status = STATUS_ACTIVE
buckets.active = true
```

No permitir acceder a un Bucket simplemente conociendo su ID.

El Bucket solicitado debe pertenecer a las asignaciones disponibles para el User.

---

# 13. Periodos del dashboard

Actualmente el dashboard trabaja principalmente por mes.

Desde una fecha de referencia:

```php
$date = Carbon::parse($request->date);

$start = $date->copy()->startOfMonth();
$end = $date->copy()->endOfMonth();
```

Después se construye:

```php
$filter = new UserAnalyticsCriteriaDTO(
    dateFrom: CarbonImmutable::instance($start),
    dateTo: CarbonImmutable::instance($end),
);
```

No introducir otro sistema de fechas sin necesidad.

---

# 14. Primera línea del dashboard de Bucket

## Estado: IMPLEMENTADA Y FUNCIONANDO

Actualmente muestra cinco KPIs:

1. Usuarios activos
2. Cuentas asignadas
3. Saldo representado
4. Cuentas gestionadas
5. Cuentas sin gestión

Arquitectura:

```text
DashboardController
        ↓
BucketAnalyticsService
        ↓
BucketSummaryRepository
        ↓
BD del Bucket
```

DTO:

```text
BucketSummaryDTO
```

---

# 15. Definición de KPIs generales

## 15.1 Usuarios activos

Fuente: base central.

Debe cumplir:

```text
user_bucket_assignments.bucket_id = bucket
user_bucket_assignments.status = STATUS_ACTIVE
users.active = 1
users.authorized = 1
```

Este indicador representa estado actual y no depende del periodo seleccionado.

---

## 15.2 Cuentas asignadas

Fuente:

```text
CLIENTES
```

Condición:

```text
ESTATUS = 'NORMAL'
```

Conceptualmente:

```sql
SELECT COUNT(*)
FROM CLIENTES
WHERE ESTATUS = 'NORMAL';
```

---

## 15.3 Saldo representado

Fuente:

```text
CLIENTES.SALDOACTUAL
```

Solo se consideran cuentas:

```text
ESTATUS = 'NORMAL'
```

Conceptualmente:

```sql
SELECT SUM(SALDOACTUAL)
FROM CLIENTES
WHERE ESTATUS = 'NORMAL';
```

---

## 15.4 Cuentas gestionadas

Fuente:

```text
GESTIONTELEFONICA
```

Se cuentan cuentas distintas que tuvieron gestión durante el periodo:

```sql
COUNT(DISTINCT CUENTA)
```

filtrando:

```text
FECHAGESTION BETWEEN dateFrom AND dateTo
```

---

## 15.5 Cuentas sin gestión

Son cuentas activas de `CLIENTES` que no tienen gestión dentro del periodo seleccionado.

Se utiliza conceptualmente:

```sql
NOT EXISTS
```

contra:

```text
GESTIONTELEFONICA
```

También se calculan:

```text
% cobertura de gestión
% cuentas sin gestión
```

a partir de las cuentas asignadas.

---

# 16. Segunda línea del dashboard

## Estado: IMPLEMENTADA Y FUNCIONANDO

Se implementaron dos visualizaciones:

```text
┌─────────────────────────────────────┐
│ Actividad por asesor                │
│                                     │
│ Cuentas trabajadas + Restantes      │
└─────────────────────────────────────┘

┌─────────────────────────────────────┐
│ Ranking de convenios                │
│                                     │
│ Convenios + Monto negociado         │
└─────────────────────────────────────┘
```

---

# 17. Gráfica 1 — Actividad por asesor

Compara, por asesor:

```text
Cuentas trabajadas
+
Gestiones restantes
```

Fuente:

```text
GESTIONTELEFONICA
```

Consulta conceptual:

```sql
SELECT
    GESTOR,
    COUNT(*) AS gestiones,
    COUNT(DISTINCT CUENTA) AS cuentas_trabajadas
FROM GESTIONTELEFONICA
WHERE FECHAGESTION BETWEEN ? AND ?
GROUP BY GESTOR
ORDER BY gestiones DESC;
```

La gráfica es de columnas apiladas y muestra a todos los asesores.

Cada asesor tendrá:

```text
Asesor
├── Cuentas trabajadas
└── Gestiones restantes
```

Reglas de presentación:

```text
- Orden: managements DESC y, en empate, workedAccounts DESC.
- El eje X muestra todos los asesores, sin recorte a los primeros 10.
- Los porcentajes de etiquetas y tooltip se calculan sobre el total de
  TODOS los asesores, no solo sobre los visibles.
- Controles de ApexCharts: selección/zoom, zoom in, zoom out, pan y reset.
- Los datos (categorías, series y totales) los prepara
  ApexStackedBarChartPresenter; resources/js/dashboard-bucket.js únicamente
  inyecta las opciones visuales de ApexCharts.
```

---

# 18. Ranking de convenios

La segunda visualización será un ranking de:

```text
Número de convenios por asesor
```

y junto a cada asesor se mostrará:

```text
Monto negociado
```

El criterio de ordenamiento es:

```text
Monto negociado DESC
```

Decisión: el ranking se ordena por **monto negociado**. El número de convenios
se muestra junto al monto como información complementaria y solo actúa como
desempate (`convenios DESC`).

El orden se aplica en `DashboardController` con
`$agreements->sortByDesc('negotiatedAmount')` y el Repository ordena por
`monto_negociado DESC, convenios DESC`.

Ejemplo conceptual:

```text
1. Juan Pérez       42 convenios      $485,000
2. María López      37 convenios      $412,000
3. Pedro García     31 convenios      $365,000
```

---

# 19. Tabla CONVENIOS

La estructura real es:

```sql
CREATE TABLE [dbo].[CONVENIOS](
    [CLIENTE] [int] NOT NULL,
    [NUMERO] [tinyint] NOT NULL,
    [SALDO] [money] NOT NULL,
    [IMPORTE] [money] NOT NULL,
    [PLAZO] [tinyint] NOT NULL,
    [REALIZADOS] [tinyint] NOT NULL,
    [FECHA] [datetime] NOT NULL,
    [DATE1ERPAGO] [datetime] NOT NULL,
    [GESTOR] [int] NOT NULL,
    [ESTATUS] [varchar](2) NOT NULL,
    [ESTATUSNEGOCIACION] [varchar](25) NULL,

    CONSTRAINT [PK_CONVEN] PRIMARY KEY CLUSTERED
    (
        [CLIENTE] ASC,
        [NUMERO] ASC
    )
)
```

Para Analytics actualmente se utiliza:

```text
GESTOR   → asesor
FECHA    → fecha del convenio
IMPORTE  → monto negociado
```

Consulta conceptual:

```sql
SELECT
    GESTOR,
    COUNT(*) AS convenios,
    SUM(IMPORTE) AS monto_negociado
FROM CONVENIOS
WHERE FECHA BETWEEN ? AND ?
GROUP BY GESTOR
ORDER BY monto_negociado DESC, convenios DESC;
```

No asumir todavía el significado exacto de:

```text
REALIZADOS
ESTATUS
ESTATUSNEGOCIACION
```

para cumplimiento/incumplimiento sin definir previamente la regla de negocio.

---

# 20. Analytics por asesor implementado

Se creó:

```text
app/Analytics/
├── DTOs/
│   ├── BucketAdvisorActivityDTO.php
│   └── BucketAdvisorAgreementDTO.php
│
├── Repositories/
│   └── BucketAdvisorRepository.php
│
└── Services/
    └── BucketAdvisorAnalyticsService.php
```

---

# 21. BucketAdvisorActivityDTO

Contiene:

```text
userId
name
workedAccounts
managements
```

Conceptualmente:

```php
final readonly class BucketAdvisorActivityDTO
{
    public function __construct(
        public int $userId,
        public string $name,
        public int $workedAccounts,
        public int $managements,
    ) {}
}
```

---

# 22. BucketAdvisorAgreementDTO

Contiene:

```text
userId
name
agreements
negotiatedAmount
```

Conceptualmente:

```php
final readonly class BucketAdvisorAgreementDTO
{
    public function __construct(
        public int $userId,
        public string $name,
        public int $agreements,
        public float $negotiatedAmount,
    ) {}
}
```

---

# 23. BucketAdvisorRepository

Tiene dos responsabilidades actuales.

## getActivity()

Consulta:

```text
GESTIONTELEFONICA
```

y devuelve por `GESTOR`:

```text
gestiones
cuentas_trabajadas
```

Implementación actual/conceptual:

```php
public function getActivity(
    UserAnalyticsCriteriaDTO $filter
): Collection {
    return DB::connection('bucket_connection')
        ->table('GESTIONTELEFONICA')
        ->whereBetween(
            'FECHAGESTION',
            [
                $filter->dateFrom,
                $filter->dateTo
            ]
        )
        ->selectRaw('
            GESTOR,
            COUNT(*) AS gestiones,
            COUNT(DISTINCT CUENTA) AS cuentas_trabajadas
        ')
        ->groupBy('GESTOR')
        ->orderByDesc('gestiones')
        ->get();
}
```

## getAgreements()

Consulta:

```text
CONVENIOS
```

y devuelve por `GESTOR`:

```text
convenios
monto_negociado
```

Implementación actual/conceptual:

```php
public function getAgreements(
    UserAnalyticsCriteriaDTO $filter
): Collection {
    return DB::connection('bucket_connection')
        ->table('CONVENIOS')
        ->whereBetween(
            'FECHA',
            [
                $filter->dateFrom,
                $filter->dateTo
            ]
        )
        ->selectRaw('
            GESTOR,
            COUNT(*) AS convenios,
            SUM(IMPORTE) AS monto_negociado
        ')
        ->groupBy('GESTOR')
        ->orderByDesc('monto_negociado')
        ->orderByDesc('convenios')
        ->get();
}
```

El Repository trabaja con identificadores `GESTOR`.

No debe resolver Users centrales.

---

# 24. BucketAdvisorAnalyticsService

El Service transforma:

```text
GESTOR
   ↓
UserBucketAssignment.bucket_user_id
   ↓
User
```

y devuelve DTOs listos para presentación.

Métodos actuales:

```php
public function getActivity(
    Bucket $bucket,
    UserAnalyticsCriteriaDTO $filter
): Collection
```

y:

```php
public function getAgreements(
    Bucket $bucket,
    UserAnalyticsCriteriaDTO $filter
): Collection
```

Las asignaciones se obtienen mediante:

```php
UserBucketAssignment::query()
    ->where('bucket_id', $bucket->id)
    ->where(
        'status',
        UserBucketAssignment::STATUS_ACTIVE
    )
    ->with('user')
    ->get()
    ->keyBy('bucket_user_id');
```

Esto permite convertir:

```text
GESTOR = 125
```

en:

```text
bucket_user_id = 125
        ↓
user_id = 37
        ↓
User
        ↓
"Juan Pérez"
```

La vista no debe conocer el significado de `GESTOR`.

---

# 25. Estado actual de la segunda línea

## IMPLEMENTADA: DATOS Y PRESENTACIÓN

El Controller obtiene ambos conjuntos de datos:

```php
$activity = $this->bucketAdvisorAnalyticsService->getActivity(
    $bucketModel,
    $filter
);

$activityChart = $this->apexStackedBarChartPresenter->present($activity);

$agreements = $this->bucketAdvisorAnalyticsService->getAgreements(
    $bucketModel,
    $filter
);
```

`$agreements` llega directo al Blade, donde se renderiza con `@forelse`.
`$activity` se presenta en el Controller y llega al Blade como `$activityChart`
(únicamente ese payload alimenta la gráfica).

Ejemplo conceptual de `$activity`:

```text
Juan Pérez
    workedAccounts = 320
    managements = 980

María López
    workedAccounts = 290
    managements = 870
```

Ejemplo conceptual de `$agreements`:

```text
Juan Pérez
    agreements = 42
    negotiatedAmount = 485000

María López
    agreements = 37
    negotiatedAmount = 412000
```

Ambas visualizaciones ya están implementadas y funcionando: la gráfica en
`resources/js/dashboard-bucket.js` a partir del payload del Presenter, y el
ranking en `resources/views/dashboard/bucket.blade.php` con `@forelse`.

---

# 26. Presenters de gráficas existentes

El proyecto ya dispone de:

```text
app/Analytics/Presenters/
├── Apex/
│   ├── ApexAreaChartPresenter.php
│   ├── ApexStackedBarChartPresenter.php
│   └── BaseApexPresenter.php
│
└── Contracts/
    └── ChartPresenter.php
```

Revisar estos archivos antes de crear una gráfica nueva.

`ApexStackedBarChartPresenter` no implementa `ChartPresenter` porque ese
contrato está pensado para series temporales (puntos con fecha), mientras que
la actividad por asesor es un eje categórico de asesores.

NO crear una configuración paralela de ApexCharts directamente en Blade sin revisar primero el patrón existente.

La intención es mantener:

```text
Repository
    ↓
Service
    ↓
DTO
    ↓
Presenter
    ↓
Blade
    ↓
ApexCharts
```

---

# 27. Indicadores solicitados por negocio

Los indicadores requeridos son:

1. Convenios por asesor
2. Monto negociado por asesor
3. Monto de incumplimiento por asesor
4. Porcentaje de cumplimiento por asesor
5. Porcentaje de incumplimiento por asesor
6. Cuentas trabajadas por asesor
7. Porcentaje de cuentas trabajadas por asesor que aporta al día
8. Recuperación por asesor
9. Recuperación por asesor de producto
   - Tarjeta Visa
   - Departamental
10. Recuperación general por zonas
11. Recuperación general por producto
12. Tiempo muerto por asesor

---

# 28. Indicadores que dependen de pagos

Actualmente todavía no existe una asignación suficientemente confiable de los pagos realizados por los clientes hacia el asesor responsable.

Por este motivo NO implementar todavía como definitivos:

```text
4. Porcentaje de cumplimiento por asesor
5. Porcentaje de incumplimiento por asesor
8. Recuperación por asesor
9. Recuperación por asesor/producto
```

Los indicadores relacionados con recuperación deben esperar a que exista una relación confiable:

```text
Pago
 ↓
Cuenta
 ↓
Asesor
 ↓
Bucket
```

No inferir esta relación de forma provisional.

Los indicadores:

```text
10. Recuperación general por zonas
11. Recuperación general por producto
```

también deben revisarse antes de implementarlos si el concepto de "recuperación" depende de pagos.

---

# 29. Indicador 3 — Monto de incumplimiento

Todavía está pendiente de definición exacta.

Aunque `CONVENIOS` contiene:

```text
REALIZADOS
ESTATUS
ESTATUSNEGOCIACION
DATE1ERPAGO
```

no se ha establecido todavía la regla de negocio exacta para determinar:

```text
monto incumplido
```

No implementar este cálculo hasta confirmar la regla.

---

# 30. Indicador 7 — Cuentas que aportan al día

Está pendiente definir exactamente:

```text
"Porcentaje de cuentas trabajadas por asesor que aporta al día"
```

Si "aporta" significa que la cuenta realizó un pago durante el día, entonces este indicador también depende del módulo de pagos.

No asumir su definición.

---

# 31. Tiempo muerto por asesor

Indicador pendiente.

Puede calcularse potencialmente a partir de:

```text
GESTIONTELEFONICA.FECHAGESTION
```

analizando los intervalos entre gestiones consecutivas de un asesor.

Sin embargo, antes de implementarlo se debe definir:

- horario laboral considerado;
- umbral mínimo para considerar un intervalo como tiempo muerto;
- comida/descansos;
- inicio y fin de jornada;
- qué ocurre si no existen gestiones durante periodos prolongados.

No definirlo simplemente como:

```text
última gestión - primera gestión
```

porque eso mide amplitud de actividad, no tiempo muerto.

---

# 32. Decisiones importantes

## NO convertir BucketSummaryDTO en un DTO gigante

`BucketSummaryDTO` debe permanecer enfocado en los KPIs generales del Bucket.

Actualmente:

```text
BucketSummaryDTO
├── activeUsers
├── assignedAccounts
├── representedBalance
├── managedAccounts
└── unmanagedAccounts
```

Los datos por asesor deben mantenerse separados:

```text
BucketAdvisorActivityDTO
├── userId
├── name
├── workedAccounts
└── managements
```

y:

```text
BucketAdvisorAgreementDTO
├── userId
├── name
├── agreements
└── negotiatedAmount
```

---

# 33. Separación de responsabilidades

Mantener:

```text
Repository
    = obtiene información de BD

Service
    = aplica lógica y orquesta fuentes

DTO
    = transporta información

Presenter
    = transforma Analytics a formato visual

Controller
    = coordina request/response

Blade
    = presenta información
```

Evitar consultas SQL directamente desde Blade o JavaScript.

Evitar introducir lógica de negocio compleja dentro del Controller.

---

# 34. Base central vs base del Bucket

Siempre tener presente que existen dos contextos de datos.

## Base central

```text
users
buckets
user_bucket_assignments
roles
permissions
employees
```

## Base del Bucket

Entre otras:

```text
CLIENTES
GESTIONTELEFONICA
CONVENIOS
CODIGOSRESULTADO
```

La unión conceptual entre ambos mundos para asesores es:

```text
BASE CENTRAL

user_bucket_assignments.bucket_user_id
                 │
                 │
                 ▼
             GESTOR
                 ▲
                 │
                 │
BASE BUCKET

GESTIONTELEFONICA.GESTOR
CONVENIOS.GESTOR
```

No intentar hacer joins SQL directos entre bases salvo que exista una razón explícita.

La unión actualmente se realiza en la capa Service.

---

# 35. Próximo paso inmediato

La segunda línea del dashboard ya está implementada y funcionando:

```text
GRÁFICA 1
Actividad por asesor
Cuentas trabajadas + Gestiones restantes
(columns apiladas, Presenter, controles de zoom)

VISUALIZACIÓN 2
Ranking de convenios por asesor
Monto negociado DESC + Número de convenios
```

El siguiente paso NO es crear más consultas para estas dos visualizaciones.

El siguiente paso es avanzar sobre los indicadores pendientes de §27,
comenzando por los que no dependen de pagos:

```text
1. Convenios por asesor                     (ya disponible)
2. Monto negociado por asesor               (ya disponible)
6. Cuentas trabajadas por asesor            (ya disponible)
```

Los indicadores 3, 4, 5, 7, 8, 9, 10 y 11 permanecen bloqueados hasta
definir la regla de negocio o contar con atribución confiable de pagos
(§28, §29 y §30).

---

# 36. Estado resumido del proyecto

## Terminado

- Arquitectura `User / Employee`.
- Roles y permisos.
- Relación `User <-> Bucket`.
- Corrección a `bucket_user_id`.
- Eliminación de `active` de `user_bucket_assignments`.
- Dashboard general existente.
- Selector de Bucket.
- Dashboard individual por Bucket.
- Primera línea de KPIs del Bucket.
- `BucketSummaryDTO`.
- `BucketSummaryRepository`.
- `BucketAnalyticsService`.
- Consulta de actividad por asesor.
- Consulta de convenios por asesor.
- Mapeo `GESTOR -> bucket_user_id -> User`.
- `BucketAdvisorActivityDTO`.
- `BucketAdvisorAgreementDTO`.
- `BucketAdvisorRepository`.
- `BucketAdvisorAnalyticsService`.
- `$activity` se presenta con `ApexStackedBarChartPresenter` y llega al Blade como `$activityChart`.
- `$agreements` llega correctamente al Blade.
- Gráfica de actividad por asesor (columnas apiladas, todos los asesores, porcentajes sobre totales globales).
- Controles de ApexCharts: zoom in, zoom out, selección y reset.
- Ranking de convenios ordenado por monto negociado, renderizado en Blade.
- Navegación de mes anterior/siguiente en el dashboard individual (`?date=YYYY-MM-01`).

## Pendiente

- Monto de incumplimiento.
- Tiempo muerto.
- Definición de "aporta al día".
- Asignación correcta de pagos a asesores.
- Cumplimiento/incumplimiento.
- Recuperación por asesor.
- Recuperación por producto.
- Recuperación por zona.

---

# 37. Instrucciones para Claude Code / OpenCode / Agentes

Al continuar trabajando sobre este proyecto:

1. No rediseñar módulos que ya funcionan sin solicitarlo.
2. No renombrar tablas o campos existentes basándose únicamente en convenciones.
3. SQL Server es la fuente real. Confirmar esquemas antes de asumir columnas.
4. Mantener `bucket_user_id`.
5. No volver a introducir `external_user_id`.
6. No volver a introducir la entidad `Adviser`.
7. `User` es la entidad operativa para los asesores.
8. `Employee` contiene información laboral opcional.
9. Los Buckets se asignan a `User`, no a `Employee`.
10. No mezclar consultas de la BD central y la BD del Bucket sin entender la conexión dinámica.
11. Mantener Analytics dentro de `app/Analytics`.
12. Reutilizar DTOs, Calculators, Aggregators y Presenters existentes cuando tenga sentido.
13. No sobrearquitectar.
14. Implementar de forma incremental.
15. Mantener compatibilidad con Laravel 11.
16. Revisar las convenciones existentes del proyecto antes de introducir otras.
17. Antes de crear nuevos Presenters Apex, revisar los Presenters existentes.
18. No implementar indicadores basados en pagos hasta que la atribución `Pago -> Asesor` sea confiable.
19. No asumir reglas de negocio para incumplimiento.
20. No asumir reglas de negocio para tiempo muerto.
21. No colocar consultas SQL en Blade.
22. No colocar lógica de negocio compleja en Controllers.
23. Los Repositories obtienen datos.
24. Los Services orquestan y aplican lógica.
25. Los DTOs transportan información.
26. Los Presenters preparan información para visualización.
27. Los Controllers coordinan request/response.
28. Blade presenta la información.
29. Antes de modificar una funcionalidad existente, revisar dónde se utiliza.
30. Priorizar cambios pequeños, verificables y compatibles con lo ya implementado.

---

# 38. Punto exacto para continuar

La segunda línea del dashboard está terminada.

Qué existe hoy:

```text
ApexStackedBarChartPresenter  →  window.dashboardActivityChart  →  dashboard-bucket.js
$agreements (ordenado por monto negociado)  →  bucket.blade.php (@forelse)
```

Archivos involucrados:

```text
app/Analytics/Presenters/Apex/ApexStackedBarChartPresenter.php
app/Http/Controllers/DashboardController.php
resources/views/dashboard/bucket.blade.php
resources/js/dashboard-bucket.js
```

El siguiente trabajo NO es modificar estas dos visualizaciones, salvo que se
solicite un ajuste puntual.

El siguiente trabajo es continuar con los indicadores pendientes de §27,
respetando las restricciones de negocio:

```text
Bloqueados por definición de negocio
--------------------
Monto de incumplimiento (§29)
Porcentaje de cumplimiento / incumplimiento (§28)
"Aporta al día" (§30)
Tiempo muerto (§31)

Bloqueados por atribución de pagos
--------------------
Recuperación por asesor / producto / zona (§28)
```

Antes de cada indicador: confirmar la regla de negocio y la estructura real
de las tablas en SQL Server.
