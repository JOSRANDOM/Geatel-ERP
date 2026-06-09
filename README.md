# Geatel ERP — Prueba Técnica Laravel Senior

ERP SaaS multi-tenant con aislamiento total de datos por base de datos MySQL independiente, arquitectura modular y RBAC real por tenant.

**Stack:** Laravel 13 · PHP 8.3 · Vue 3 · Inertia.js · MySQL 8 · nwidart/laravel-modules · Bootstrap 5

---

## Índice

1. [Requisitos](#requisitos)
2. [Levantar con Docker (recomendado)](#levantar-con-docker-recomendado)
3. [Levantar en local sin Docker](#levantar-en-local-sin-docker)
4. [Acceso y credenciales demo](#acceso-y-credenciales-demo)
5. [Arquitectura modular](#arquitectura-modular)
6. [Ciclo de vida de conexiones y migraciones](#ciclo-de-vida-de-conexiones-y-migraciones)
7. [Sistema RBAC](#sistema-rbac)
8. [Comando demo:seed](#comando-demoseed)
9. [Decisiones técnicas](#decisiones-técnicas)
10. [Comandos disponibles](#comandos-disponibles)

---

## Requisitos

### Con Docker
- [Docker Desktop](https://www.docker.com/products/docker-desktop/) 24+
- Node.js 18+ y npm (solo para compilar assets en el host)

### Sin Docker
- PHP 8.3+ con extensiones: `pdo_mysql`, `mbstring`, `bcmath`, `exif`, `pcntl`
- Composer 2+
- Node.js 18+ y npm
- MySQL 8.0 corriendo localmente

---

## Levantar con Docker (recomendado)

### Paso 1 — Clonar el repositorio

```bash
git clone <repo-url> geatel-erp
cd geatel-erp
```

### Paso 2 — Configurar variables de entorno

```bash
cp .env.example .env
```

Abrir `.env` y verificar que estas variables estén correctas para Docker:

```env
DB_CONNECTION=mysql
DB_HOST=mysql          # nombre del servicio en docker-compose
DB_PORT=3306
DB_DATABASE=geatel_central
DB_USERNAME=root
DB_PASSWORD=secret     # debe coincidir con MYSQL_ROOT_PASSWORD en docker-compose
```

### Paso 3 — Setup automático (primera vez)

```bash
make setup
```

Este comando hace todo de una vez:
1. Genera la `APP_KEY`
2. Levanta el contenedor MySQL y espera a que esté listo
3. Ejecuta las migraciones de la BD central (`geatel_central`)
4. Ejecuta `demo:seed` → crea 2 empresas demo con roles, usuarios y productos
5. Instala dependencias npm y compila los assets

> **Si no tienes `make`**, ejecuta los pasos manualmente:
> ```bash
> docker compose run --rm app php artisan key:generate
> docker compose up -d mysql
> # esperar ~5 segundos para que MySQL inicie
> docker compose run --rm app php artisan migrate --path=Modules/Central/database/migrations --force
> docker compose run --rm app php artisan demo:seed
> npm install && npm run build
> ```

### Paso 4 — Levantar la aplicación

**Modo desarrollo** (con hot-reload de Vite):
```bash
make dev
```

**Modo producción:**
```bash
make up
```

### Paso 5 — Abrir en el navegador

| Servicio | URL |
|----------|-----|
| Aplicación | http://localhost:8000 |
| Vite HMR (solo dev) | http://localhost:5173 |

---

## Levantar en local sin Docker

### Paso 1 — Clonar el repositorio

```bash
git clone <repo-url> geatel-erp
cd geatel-erp
```

### Paso 2 — Instalar dependencias PHP

```bash
composer install
```

### Paso 3 — Variables de entorno

```bash
cp .env.example .env
```

Editar `.env` con los datos de tu MySQL local:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=geatel_central
DB_USERNAME=root        # tu usuario de MySQL
DB_PASSWORD=            # tu contraseña de MySQL
```

> **Importante:** La base de datos `geatel_central` se crea automáticamente con la migración del siguiente paso. No hace falta crearla manualmente.

### Paso 4 — Generar clave de aplicación

```bash
php artisan key:generate
```

### Paso 5 — Crear la base de datos central y migrar

```bash
# Crear la BD central manualmente en MySQL:
mysql -u root -p -e "CREATE DATABASE IF NOT EXISTS geatel_central CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# Ejecutar la migración del módulo Central:
php artisan migrate --path=Modules/Central/database/migrations --force
```

### Paso 6 — Sembrar datos de demo

```bash
php artisan demo:seed
```

Esto crea 2 empresas demo, cada una con su propia base de datos, roles, usuarios y productos listos para probar.

### Paso 7 — Compilar assets

```bash
npm install
npm run build
```

### Paso 8 — Levantar servidor

Abrir **dos terminales**:

```bash
# Terminal 1 — servidor PHP
php artisan serve
# → http://localhost:8000

# Terminal 2 — Vite con hot-reload (opcional)
npm run dev
```

---

## Acceso y credenciales demo

Al finalizar el setup, el proyecto incluye **2 empresas demo** listas para explorar.

### Flujo de acceso

1. Ir a **http://localhost:8000**
2. Verás el listado de empresas — hacer clic en **Ingresar** en cualquiera
3. En el Dashboard, hacer clic en **"Cambiar a"** junto a cualquier usuario para activar su sesión

### Credenciales por empresa

#### Acme Corporation
| Rol | Email | Contraseña | Permisos |
|-----|-------|------------|---------|
| Administrador | `admin@acme.com` | `password` | Todo |
| Visor | `visor@acme-corporation.com` | `password` | Solo ver productos |

#### Beta Industries
| Rol | Email | Contraseña | Permisos |
|-----|-------|------------|---------|
| Administrador | `admin@beta.com` | `password` | Todo |
| Visor | `visor@beta-industries.com` | `password` | Solo ver productos |

### Qué puedes probar

- **Con Administrador:** crear/editar/eliminar productos, roles y usuarios
- **Con Visor:** solo puede ver el listado de productos; las demás acciones retornan 403
- **Cambiar de empresa:** desde el navbar, clic en el nombre de la empresa para ver el dropdown con todas las empresas
- **Crear empresa nueva:** el formulario incluye la creación del usuario administrador inicial; al guardar entra directamente al dashboard

---

## Arquitectura modular

El proyecto usa `nwidart/laravel-modules`. Cada módulo es autónomo: tiene sus propios controladores, modelos, migraciones, rutas y ServiceProvider. **Ningún módulo importa modelos o controladores de otro.**

```
Modules/
├── Central/                        ← BD central: geatel_central
│   ├── app/
│   │   ├── Http/
│   │   │   ├── Controllers/TenantController.php
│   │   │   └── Requests/{Store,Update}TenantRequest.php
│   │   ├── Models/Tenant.php
│   │   └── Providers/{Central,Route,Event}ServiceProvider.php
│   ├── database/migrations/
│   │   └── *_create_tenants_table.php
│   ├── resources/js/Pages/Tenants/
│   │   ├── Index.vue               ← dashboard de empresas con cards
│   │   ├── Create.vue              ← crea empresa + usuario admin inicial
│   │   └── Edit.vue
│   └── routes/web.php
│
├── Core/                           ← BD por tenant: RBAC + usuarios
│   ├── app/
│   │   ├── Http/
│   │   │   ├── Controllers/{Dashboard,Role,User}Controller.php
│   │   │   ├── Middleware/ResolveTenant.php    ← conmuta la conexión MySQL
│   │   │   ├── Middleware/HasPermission.php    ← valida permiso por slug
│   │   │   └── Requests/{Store,Update}{Role,User}Request.php
│   │   ├── Models/{Role,Permission,TenantUser}.php
│   │   └── Providers/{Core,Route,Event}ServiceProvider.php
│   ├── database/migrations/
│   │   ├── *_create_roles_table.php
│   │   ├── *_create_permissions_table.php      ← incluye role_permission pivot
│   │   └── *_create_tenant_users_table.php
│   ├── resources/js/Pages/{Dashboard,Roles,Users}/
│   └── routes/web.php
│
└── Inventory/                      ← BD por tenant: productos
    ├── app/
    │   ├── Http/
    │   │   ├── Controllers/ProductController.php
    │   │   └── Requests/{Store,Update}ProductRequest.php
    │   ├── Models/Product.php
    │   └── Providers/{Inventory,Route,Event}ServiceProvider.php
    ├── database/migrations/
    │   └── *_create_products_table.php
    ├── resources/js/Pages/Products/
    │   ├── Index.vue
    │   ├── Create.vue
    │   └── Edit.vue
    └── routes/web.php
```

Cada módulo registra sus rutas y migraciones en su `RouteServiceProvider`:

```php
// Ejemplo — Core RouteServiceProvider
Route::middleware('web')->group(module_path('Core', '/routes/web.php'));
```

### Esquema de bases de datos

```
MySQL Server
├── geatel_central          ← compartida (módulo Central)
│   └── tenants (id, name, slug, db_name, email)
│
├── geatel_acme-corporation ← aislada por tenant (módulos Core + Inventory)
│   ├── roles
│   ├── permissions
│   ├── role_permission
│   ├── users
│   └── products
│
└── geatel_beta-industries  ← aislada por tenant
    └── (mismas tablas, datos completamente independientes)
```

---

## Ciclo de vida de conexiones y migraciones

### Al crear una empresa nueva

```
POST /tenants
│
├── 1. Tenant::create() → genera slug y db_name en el booted() del modelo
├── 2. CREATE DATABASE IF NOT EXISTS `geatel_{slug}`
├── 3. config(['database.connections.tenant.database' => db_name])
│      DB::purge('tenant') + DB::reconnect('tenant')
├── 4. php artisan migrate --database=tenant --path=Modules/Core/database/migrations
├── 5. php artisan migrate --database=tenant --path=Modules/Inventory/database/migrations
├── 6. Siembra 4 permisos base en la nueva BD
├── 7. Crea rol Administrador con todos los permisos
├── 8. Crea el usuario administrador inicial (datos del formulario)
└── 9. Auto-login → session(['tenant_id', 'tenant_user_id']) → redirect dashboard
```

### En cada request a `/tenant/*`

```
Request GET /tenant/products
│
├── Middleware: ResolveTenant
│   ├── Lee session('tenant_id')
│   ├── Consulta Tenant en geatel_central
│   ├── config(['database.connections.tenant.database' => tenant->db_name])
│   ├── DB::purge('tenant') + DB::reconnect('tenant')
│   └── app()->instance('current_tenant', $tenant)
│
├── Middleware: permission:ver-productos
│   ├── Lee session('tenant_user_id')
│   ├── TenantUser::with('role.permissions')->find($userId)  ← usa conexión tenant
│   └── $user->hasPermission('ver-productos')
│
└── ProductController::index() → Product::latest()->get()  ← usa conexión tenant
```

> **Prioridad de middleware:** `ResolveTenant` está configurado para ejecutarse antes que `SubstituteBindings` (route model binding) en `bootstrap/app.php`, garantizando que la conexión esté lista cuando Laravel resuelve los modelos de la ruta.

---

## Sistema RBAC

El RBAC vive **dentro de la base de datos de cada tenant**, no en la central. Esto garantiza aislamiento total: los roles de una empresa no tienen ninguna relación con los de otra.

### Estructura

```
permissions
  ├── ver-productos
  ├── gestionar-productos
  ├── gestionar-roles
  └── gestionar-usuarios

roles ←──(N:M)──→ permissions   (via role_permission)
  ├── Administrador  →  todos los permisos
  └── Visor          →  solo ver-productos

users → role_id → roles
```

### Protección de rutas

```php
// Módulo Inventory — protegido por permiso de producto
Route::middleware('permission:ver-productos')->get('products', ...)
Route::middleware('permission:gestionar-productos')->post('products', ...)

// Módulo Core — escritura protegida por permiso de gestión
Route::middleware('permission:gestionar-roles')->post('roles', ...)
Route::middleware('permission:gestionar-usuarios')->post('users', ...)
```

### Modo setup

Cuando una empresa recién creada no tiene usuarios (caso límite), el middleware `HasPermission` permite el acceso para poder crear el primer rol y usuario. Una vez que existen usuarios, el check de permisos aplica con normalidad.

---

## Comando demo:seed

```bash
php artisan demo:seed

# Con Docker:
make seed
```

Crea en la BD central **2 tenants demo**. Para cada uno:

| Paso | Acción |
|------|--------|
| 1 | `CREATE DATABASE geatel_{slug}` |
| 2 | Migraciones de módulos Core e Inventory con `--path` específico |
| 3 | 4 permisos base: `ver-productos`, `gestionar-productos`, `gestionar-roles`, `gestionar-usuarios` |
| 4 | Rol **Administrador** (todos los permisos) y rol **Visor** (solo `ver-productos`) |
| 5 | Usuario `admin` y usuario `visor` (contraseña: `password`) |
| 6 | 3 productos de prueba con SKU único por tenant |

El comando usa `firstOrCreate` en todos los pasos, por lo que es **idempotente**: ejecutarlo varias veces no genera duplicados.

---

## Decisiones técnicas

| Decisión | Motivo |
|----------|--------|
| **Base de datos por tenant** | Aislamiento total: una query mal escrita en el tenant A es físicamente incapaz de tocar datos del tenant B |
| **`nwidart/laravel-modules` v13** | Cada módulo tiene su propio `ServiceProvider`, rutas y migraciones. Añadir un nuevo módulo es independiente de los existentes |
| **Conexión `tenant` dinámica en runtime** | Un único entry en `config/database.php`; `DB::purge()` + `DB::reconnect()` garantiza que no queden handles a la BD anterior entre requests |
| **Resolución de tenant por sesión** | Simple y suficiente para un PoC; cambiar a subdominios o headers solo requiere modificar `ResolveTenant` |
| **RBAC custom (sin `spatie/laravel-permission`)** | Spatie almacena los permisos en la BD central. Aquí los permisos deben vivir aislados en cada BD de tenant |
| **Form Requests por módulo** | Validación desacoplada del controlador; cada módulo tiene sus propias clases en `Http/Requests/` |
| **Vue 3 + Inertia.js** | SPA sin API REST separada. Las páginas Vue se resuelven desde `Modules/*/resources/js/Pages/` y Inertia maneja la navegación |
| **`middleware->priority()` en bootstrap** | Garantiza que `ResolveTenant` corra antes que `SubstituteBindings` para que el route model binding encuentre la conexión configurada |
| **Módulos desacoplados** | El módulo Central no importa modelos de Core ni Inventory; usa `DB::connection('tenant')->table(...)` directamente para operaciones cross-módulo |

---

## Comandos disponibles

```bash
make help      # lista todos los targets disponibles
make setup     # primera vez: key, BD, migraciones, seed, assets
make dev       # Docker con hot-reload de Vite (perfil: dev)
make up        # Docker modo producción
make down      # detiene todos los contenedores
make logs      # sigue los logs en tiempo real
make seed      # ejecuta php artisan demo:seed dentro del contenedor
make build     # compila assets de producción (npm run build)
```

---

## Autor

**Joseph Mori** — [josephmori28@gmail.com](mailto:josephmori28@gmail.com)
