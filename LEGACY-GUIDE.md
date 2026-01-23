# LEGACY-GUIDE.md - Guía de Aplicación a Código Legacy

> **Propósito:** Cómo aplicar cada técnica de este proyecto a tu código legacy sin reescribir todo.

---

## 🎯 FILOSOFÍA: MIGRACIÓN PROGRESIVA

**NO reescribir todo de golpe.**

**SÍ migrar incrementalmente:**
- ✅ Una técnica a la vez
- ✅ Un módulo a la vez
- ✅ Código nuevo y viejo conviviendo
- ✅ Sin romper producción
- ✅ Mejora continua

---

## 📚 ÍNDICE DE TÉCNICAS

1. [Composer + Autoloading PSR-4](#1-composer--autoloading-psr-4)
2. [Front Controller Pattern](#2-front-controller-pattern)
3. [PDO en lugar de mysql_query](#3-pdo-en-lugar-de-mysql_query)
4. [Dependency Injection Manual](#4-dependency-injection-manual)
5. [Separación de Responsabilidades](#5-separación-de-responsabilidades)
6. [Environment Variables (.env)](#6-environment-variables-env)
7. [Type Hints PHP 8](#7-type-hints-php-8)
8. [Testing Progresivo](#8-testing-progresivo)
9. [Herramientas de Calidad](#9-herramientas-de-calidad)
10. [Frontend Moderno Compatible](#10-frontend-moderno-compatible)

---

## 1. Composer + Autoloading PSR-4

### ❌ CÓDIGO LEGACY

```php
<?php
// index.php
require_once 'includes/database.php';
require_once 'includes/weather.php';
require_once 'includes/utils.php';
require_once 'classes/User.php';
require_once 'classes/Session.php';
// ... 50 requires más
```

**Problemas:**
- Difícil mantener orden de dependencias
- Fácil olvidar un require
- Lento (carga todo aunque no se use)

---

### ✅ CÓDIGO MODERNO

```php
<?php
// Solo un require
require_once 'vendor/autoload.php';

use App\Services\WeatherService;
use App\Models\User;
// Carga automática bajo demanda
```

---

### 🔄 ESTRATEGIA DE MIGRACIÓN

#### Paso 1: Instalar Composer (si no está)

```bash
# Descargar Composer
# https://getcomposer.org/download/

# Verificar
composer --version
```

#### Paso 2: Crear composer.json en raíz del proyecto

```json
{
    "autoload": {
        "psr-4": {
            "App\\": "src/"
        }
    }
}
```

#### Paso 3: Crear carpeta `src/`

```bash
mkdir src
```

#### Paso 4: Migrar UNA clase como prueba

**Antes:**
```php
// classes/User.php
class User {
    // ...
}
```

**Después:**
```php
// src/Models/User.php
<?php

declare(strict_types=1);

namespace App\Models;

class User
{
    // ... mismo código
}
```

#### Paso 5: Actualizar autoload

```bash
composer dump-autoload
```

#### Paso 6: Usar la clase migrada

```php
<?php
require_once 'vendor/autoload.php';

use App\Models\User;

$user = new User(); // ✅ Funciona sin require
```

#### Paso 7: Migrar gradualmente

**Estrategia:** Un archivo por día/semana
- Semana 1: Migrar 5 clases más importantes
- Semana 2: Migrar helpers a `src/Helpers/`
- Semana 3: Migrar servicios
- Etc.

**Coexistencia:**
```php
<?php
require_once 'vendor/autoload.php';

// Clases nuevas (autoload)
use App\Models\User;
use App\Services\AuthService;

// Clases viejas (require temporal)
require_once 'classes/OldClass.php';

// Ambas funcionan juntas
$newUser = new User();
$oldThing = new OldClass();
```

---

### ⚠️ PROBLEMAS COMUNES

**Problema:** "Class App\Models\User not found"
```bash
# Solución: Regenerar autoload
composer dump-autoload
```

**Problema:** Namespace incorrecto
```php
// ❌ MAL
namespace App/Models; // Slash incorrecto

// ✅ BIEN  
namespace App\Models; // Backslash
```

---

## 2. Front Controller Pattern

### ❌ CÓDIGO LEGACY

```
/var/www/
├── index.php
├── login.php
├── profile.php
├── weather.php
├── admin.php
├── api_endpoint.php
└── ...
```

**Problemas:**
- URLs expuestas directamente (weather.php)
- Lógica duplicada (auth, headers, etc)
- Difícil añadir middleware global
- No hay control centralizado

---

### ✅ CÓDIGO MODERNO

```
/var/www/
├── public/
│   └── index.php     # TODO pasa por aquí
└── src/
```

```php
<?php
// public/index.php (Front Controller)

require_once '../vendor/autoload.php';

$router = new Router();

$router->get('/weather', [WeatherController::class, 'index']);
$router->get('/profile', [ProfileController::class, 'index']);
$router->post('/login', [AuthController::class, 'login']);

$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
```

---

### 🔄 ESTRATEGIA DE MIGRACIÓN

#### Opción A: Migración Total (requiere downtime)

**1. Backup completo**
```bash
tar -czf backup.tar.gz /var/www/
```

**2. Reestructurar:**
```bash
mkdir public
mv *.php public/     # Mover todo a public/
mkdir src
```

**3. Crear index.php central**

**4. Actualizar .htaccess para redireccionar todo**

---

#### Opción B: Migración Gradual (RECOMENDADA - SIN downtime)

**Paso 1: Crear nueva estructura SIN tocar la antigua**

```
/var/www/
├── index.php          # Antiguo (sigue funcionando)
├── login.php          # Antiguo
├── weather.php        # Antiguo
├── new/               # 👈 NUEVA estructura
│   ├── public/
│   │   └── index.php  # Nuevo front controller
│   └── src/
└── .htaccess
```

**Paso 2: Configurar .htaccess para redireccionar SOLO ciertas URLs**

```apache
# .htaccess
RewriteEngine On

# Redireccionar /weather a nuevo sistema
RewriteRule ^weather$ new/public/index.php [L]

# Todo lo demás sigue usando archivos antiguos
RewriteCond %{REQUEST_FILENAME} !-f
RewriteRule ^(.*)$ $1.php [L]
```

**Paso 3: Migrar una página a la vez**

- Semana 1: Migrar `/weather`
- Semana 2: Migrar `/profile`
- Semana 3: Migrar `/login`
- Etc.

**Paso 4: Cuando todo esté migrado, eliminar archivos antiguos**

---

### 📝 EJEMPLO PRÁCTICO

**Antes (weather.php):**
```php
<?php
// weather.php (acceso directo)
require_once 'includes/db.php';
require_once 'includes/auth.php';

// Lógica mezclada
if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$city = $_GET['city'];
$weather = getWeather($city);
?>
<html>
    <h1><?= $weather['temp'] ?>°</h1>
</html>
```

**Después (Front Controller):**
```php
<?php
// public/index.php
require_once '../vendor/autoload.php';

$router = new Router();

// Middleware global
$router->addMiddleware(new AuthMiddleware());

// Ruta
$router->get('/weather', [WeatherController::class, 'index']);

$router->dispatch();
```

```php
<?php
// src/Controllers/WeatherController.php
namespace App\Controllers;

class WeatherController
{
    public function index(Request $request): Response
    {
        $city = $request->query('city');
        $weather = $this->weatherService->get($city);
        
        return $this->view->render('weather', ['weather' => $weather]);
    }
}
```

**Ventajas:**
- ✅ Lógica separada
- ✅ Middleware centralizado
- ✅ URLs limpias
- ✅ Testeable

---

## 3. PDO en lugar de mysql_query

### ❌ CÓDIGO LEGACY

```php
<?php
// Conexión antigua
$conn = mysql_connect('localhost', 'user', 'pass');
mysql_select_db('mydb');

// Query vulnerable
$id = $_GET['id'];
$query = "SELECT * FROM users WHERE id = $id";
$result = mysql_query($query);

// Fetch
while ($row = mysql_fetch_assoc($result)) {
    echo $row['name'];
}

// Sin manejo de errores
```

**PELIGROS:**
- 🚨 SQL Injection
- 🚨 No manejo de errores
- 🚨 mysql_* deprecated desde PHP 5.5
- 🚨 Sin prepared statements

---

### ✅ CÓDIGO MODERNO

```php
<?php
// Conexión PDO
$pdo = new PDO(
    'mysql:host=localhost;dbname=mydb;charset=utf8mb4',
    'user',
    'pass',
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);

// Query segura con prepared statement
$stmt = $pdo->prepare('SELECT * FROM users WHERE id = :id');
$stmt->execute(['id' => $_GET['id']]);

// Fetch
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($users as $user) {
    echo $user['name'];
}
```

**VENTAJAS:**
- ✅ Protección contra SQL injection
- ✅ Manejo de errores con excepciones
- ✅ Mejor rendimiento
- ✅ Soportado activamente

---

### 🔄 ESTRATEGIA DE MIGRACIÓN

#### Paso 1: Crear wrapper de compatibilidad

**Permite usar PDO SIN reescribir todo:**

```php
<?php
// src/Database/LegacyBridge.php

class LegacyBridge
{
    private PDO $pdo;
    
    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }
    
    // Emular mysql_query con PDO
    public function query(string $sql): PDOStatement
    {
        return $this->pdo->query($sql);
    }
    
    // Emular mysql_fetch_assoc
    public function fetchAssoc(PDOStatement $stmt): ?array
    {
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ?: null;
    }
}
```

#### Paso 2: Reemplazar gradualmente

**1. Identificar queries más críticas (las que usan input de usuario)**

```bash
# Buscar queries peligrosas
grep -r "mysql_query.*\$_GET" .
grep -r "mysql_query.*\$_POST" .
```

**2. Migrar de más a menos crítico:**

**Prioridad ALTA:**
```php
// ❌ MUY PELIGROSO (migrar YA)
$id = $_GET['id'];
mysql_query("DELETE FROM users WHERE id = $id");
```

**Migrado:**
```php
// ✅ SEGURO
$stmt = $pdo->prepare('DELETE FROM users WHERE id = :id');
$stmt->execute(['id' => $_GET['id']]);
```

**Prioridad MEDIA:**
```php
// Queries sin input directo (migrar gradualmente)
mysql_query("SELECT * FROM settings WHERE active = 1");
```

**Prioridad BAJA:**
```php
// Queries estáticas (migrar cuando haya tiempo)
mysql_query("SELECT COUNT(*) FROM logs");
```

#### Paso 3: Crear clase Database centralizada

```php
<?php
// src/Database/Database.php

namespace App\Database;

use PDO;

class Database
{
    private static ?PDO $instance = null;
    
    public static function getInstance(): PDO
    {
        if (self::$instance === null) {
            self::$instance = new PDO(
                'mysql:host=' . $_ENV['DB_HOST'] . ';dbname=' . $_ENV['DB_NAME'],
                $_ENV['DB_USER'],
                $_ENV['DB_PASS'],
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]
            );
        }
        
        return self::$instance;
    }
}
```

**Uso:**
```php
<?php
$db = Database::getInstance();
$stmt = $db->prepare('SELECT * FROM users WHERE email = :email');
$stmt->execute(['email' => $email]);
```

---

### 📊 CONVERSIÓN RÁPIDA

| mysql_* (antiguo) | PDO (moderno) |
|-------------------|---------------|
| `mysql_connect()` | `new PDO()` |
| `mysql_query($sql)` | `$pdo->query($sql)` |
| `mysql_query($sql)` + vars | `$pdo->prepare()` + `execute()` |
| `mysql_fetch_assoc()` | `$stmt->fetch(PDO::FETCH_ASSOC)` |
| `mysql_num_rows()` | `$stmt->rowCount()` |
| `mysql_insert_id()` | `$pdo->lastInsertId()` |
| `mysql_error()` | try-catch con PDOException |

---

## 4. Dependency Injection Manual

### ❌ CÓDIGO LEGACY

```php
<?php
// Global dependencies
global $db;
global $logger;
global $cache;

class UserService
{
    public function getUser($id)
    {
        global $db; // Dependencia oculta
        
        $result = mysql_query("SELECT * FROM users WHERE id = $id");
        return mysql_fetch_assoc($result);
    }
}

// No testeable, acoplado a globals
```

**PROBLEMAS:**
- 🚫 No testeable
- 🚫 Dependencias ocultas
- 🚫 Imposible mockear
- 🚫 Orden de inicialización importante

---

### ✅ CÓDIGO MODERNO

```php
<?php
namespace App\Services;

use App\Database\Database;
use Psr\Log\LoggerInterface;

class UserService
{
    public function __construct(
        private Database $db,
        private LoggerInterface $logger
    ) {}
    
    public function getUser(int $id): ?array
    {
        $this->logger->info("Fetching user $id");
        
        $stmt = $this->db->prepare('SELECT * FROM users WHERE id = :id');
        $stmt->execute(['id' => $id]);
        
        return $stmt->fetch();
    }
}

// Uso
$userService = new UserService($db, $logger);
$user = $userService->getUser(123);
```

**VENTAJAS:**
- ✅ Testeable (puedes mockear $db y $logger)
- ✅ Dependencias explícitas
- ✅ Flexible (cambiar implementaciones)
- ✅ Sin orden de inicialización

---

### 🔄 ESTRATEGIA DE MIGRACIÓN

#### Paso 1: Identificar globals

```bash
grep -r "global \$" .
```

#### Paso 2: Refactorizar una clase a la vez

**Antes:**
```php
<?php
class WeatherService
{
    public function getWeather($city)
    {
        global $httpClient;
        global $cache;
        
        // Usar globals
    }
}
```

**Después:**
```php
<?php
namespace App\Services;

class WeatherService
{
    public function __construct(
        private HttpClient $httpClient,
        private Cache $cache
    ) {}
    
    public function getWeather(string $city): array
    {
        // Usar $this->httpClient, $this->cache
    }
}
```

#### Paso 3: Crear "Service Container" simple

Para no tener que crear manualmente todas las dependencias:

```php
<?php
// src/Container.php

class Container
{
    private array $services = [];
    
    public function set(string $name, callable $factory): void
    {
        $this->services[$name] = $factory;
    }
    
    public function get(string $name): mixed
    {
        if (!isset($this->services[$name])) {
            throw new Exception("Service $name not found");
        }
        
        return ($this->services[$name])($this);
    }
}

// bootstrap.php
$container = new Container();

$container->set(Database::class, function() {
    return Database::getInstance();
});

$container->set(Logger::class, function() {
    return new FileLogger('/var/log/app.log');
});

$container->set(WeatherService::class, function($c) {
    return new WeatherService(
        $c->get(HttpClient::class),
        $c->get(Cache::class)
    );
});

// Uso
$weatherService = $container->get(WeatherService::class);
```

---

## 5. Separación de Responsabilidades

### ❌ CÓDIGO LEGACY (Spaghetti)

```php
<?php
// weather.php - TODO mezclado

mysql_connect('localhost', 'user', 'pass');
mysql_select_db('mydb');

if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

$city = $_POST['city'];

$api_url = "https://api.weather.com/?city=" . urlencode($city);
$response = file_get_contents($api_url);
$data = json_decode($response);

$temp = $data->temp;
$humidity = $data->humidity;

mysql_query("INSERT INTO searches (user_id, city) VALUES ('{$_SESSION['user_id']}', '$city')");

?>
<!DOCTYPE html>
<html>
<head><title>Weather</title></head>
<body>
    <h1><?= $city ?></h1>
    <p>Temperature: <?= $temp ?>°</p>
    <p>Humidity: <?= $humidity ?>%</p>
</body>
</html>
```

**PROBLEMAS:**
- Autenticación mezclada
- Lógica de negocio mezclada
- Llamada API mezclada
- Base de datos mezclada
- HTML mezclado
- No testeable
- Imposible reutilizar

---

### ✅ CÓDIGO MODERNO (MVC)

```php
<?php
// public/index.php
$router->get('/weather', [WeatherController::class, 'index']);
```

```php
<?php
// src/Controllers/WeatherController.php
namespace App\Controllers;

class WeatherController
{
    public function __construct(
        private WeatherService $weatherService,
        private SearchRepository $searchRepo
    ) {}
    
    public function index(Request $request): Response
    {
        $city = $request->input('city');
        
        $weather = $this->weatherService->getWeather($city);
        
        $this->searchRepo->logSearch($request->user()->id, $city);
        
        return $this->view->render('weather/index', [
            'city' => $city,
            'weather' => $weather,
        ]);
    }
}
```

```php
<?php
// src/Services/WeatherService.php
namespace App\Services;

class WeatherService
{
    public function __construct(
        private WeatherProvider $provider,
        private Cache $cache
    ) {}
    
    public function getWeather(string $city): array
    {
        $cacheKey = "weather:$city";
        
        if ($cached = $this->cache->get($cacheKey)) {
            return $cached;
        }
        
        $data = $this->provider->fetchWeather($city);
        
        $this->cache->set($cacheKey, $data, 600);
        
        return $data;
    }
}
```

```php
<!-- views/weather/index.php -->
<h1><?= htmlspecialchars($city) ?></h1>
<p>Temperature: <?= $weather['temp'] ?>°</p>
<p>Humidity: <?= $weather['humidity'] ?>%</p>
```

---

### 🔄 ESTRATEGIA DE MIGRACIÓN

#### Paso 1: Identificar archivos spaghetti

Buscar archivos con:
- SQL queries
- HTML
- Lógica de negocio
- Todo en el mismo archivo

#### Paso 2: Extraer en este orden:

**1. Extraer VISTAS primero (más fácil):**

```php
// Antes
echo "<h1>$title</h1>";

// Después
<?php include 'views/header.php'; ?>
```

**2. Extraer LÓGICA a funciones:**

```php
// Antes (en weather.php)
$api_url = "...";
$response = file_get_contents($api_url);
$data = json_decode($response);

// Después
function getWeatherFromAPI($city) {
    $api_url = "...";
    $response = file_get_contents($api_url);
    return json_decode($response, true);
}

$weather = getWeatherFromAPI($city);
```

**3. Mover funciones a CLASES:**

```php
// src/Services/WeatherService.php
class WeatherService {
    public function getWeather($city) {
        // Mover lógica aquí
    }
}
```

**4. Aplicar DEPENDENCY INJECTION:**

```php
class WeatherService {
    public function __construct(
        private HttpClient $client
    ) {}
}
```

---

## 6. Environment Variables (.env)

### ❌ CÓDIGO LEGACY

```php
<?php
// config.php (hardcoded, EN EL CÓDIGO)
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', 'password123'); // 🚨 En Git!
define('API_KEY', 'sk_live_abc123'); // 🚨 Expuesto!

// En producción hay que cambiar manualmente
// Fácil subir credenciales a Git
```

---

### ✅ CÓDIGO MODERNO

```env
# .env (NO se sube a Git)
DB_HOST=localhost
DB_USER=root
DB_PASS=password123
API_KEY=sk_live_abc123
```

```php
<?php
// bootstrap.php
require 'vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

// Uso
$dbHost = $_ENV['DB_HOST'];
$apiKey = $_ENV['API_KEY'];
```

---

### 🔄 ESTRATEGIA DE MIGRACIÓN

#### Paso 1: Instalar phpdotenv

```bash
composer require vlucas/phpdotenv
```

#### Paso 2: Crear .env

```env
# .env
DB_HOST=localhost
DB_USER=root
DB_PASS=tu_password
API_KEY=tu_api_key
```

#### Paso 3: Crear .env.example (template SIN credenciales)

```env
# .env.example
DB_HOST=localhost
DB_USER=
DB_PASS=
API_KEY=
```

#### Paso 4: Añadir .env al .gitignore

```gitignore
.env
.env.backup
```

#### Paso 5: Migrar defines gradualmente

```php
<?php
// Antes
define('DB_HOST', 'localhost');

// Durante migración (conviven)
define('DB_HOST', $_ENV['DB_HOST'] ?? 'localhost');

// Después
// Solo usar $_ENV['DB_HOST']
```

---

## 7. Type Hints PHP 8

### ❌ CÓDIGO LEGACY

```php
<?php
function getUser($id) {
    // ¿$id es int? ¿string? ¿puede ser null?
    // No sabemos sin leer el código
}

function calculateTotal($items) {
    // ¿$items es array? ¿de qué?
    // ¿Qué devuelve? ¿float? ¿int?
}
```

---

### ✅ CÓDIGO MODERNO

```php
<?php
function getUser(int $id): ?User
{
    // Claro: recibe int, devuelve User o null
}

function calculateTotal(array $items): float
{
    // Claro: array de items, devuelve float
}

// PHP 8: Constructor property promotion
class UserService
{
    public function __construct(
        private Database $db,
        private Logger $logger
    ) {}
}
```

---

### 🔄 ESTRATEGIA DE MIGRACIÓN

#### Paso 1: Empezar con código NUEVO

```php
// Todo código nuevo DEBE tener tipos
public function newMethod(string $param): array
{
    // ...
}
```

#### Paso 2: Añadir tipos gradualmente a código existente

**Prioridad:**
1. Funciones públicas primero
2. Luego funciones privadas
3. Luego parámetros
4. Finalmente return types

#### Paso 3: Usar PHPStan para encontrar problemas

```bash
composer require --dev phpstan/phpstan

# Empezar con nivel bajo
vendor/bin/phpstan analyse src --level=3

# Subir nivel gradualmente
# 3 → 4 → 5 → ... → 8
```

---

## 8. Testing Progresivo

### ❌ CÓDIGO LEGACY (Sin tests)

```php
<?php
function calculateDiscount($total, $coupon) {
    if ($coupon == 'SAVE10') {
        return $total * 0.9;
    }
    return $total;
}

// Cambias algo... ¿sigue funcionando? 🤷
```

---

### ✅ CÓDIGO MODERNO (Con tests)

```php
<?php
// tests/Unit/DiscountServiceTest.php
class DiscountServiceTest extends TestCase
{
    public function test_applies_10_percent_discount_with_valid_coupon(): void
    {
        $service = new DiscountService();
        
        $result = $service->calculateDiscount(100, 'SAVE10');
        
        $this->assertEquals(90, $result);
    }
    
    public function test_no_discount_without_coupon(): void
    {
        $service = new DiscountService();
        
        $result = $service->calculateDiscount(100, null);
        
        $this->assertEquals(100, $result);
    }
}

// Cambias algo → composer test → ves si rompiste algo ✅
```

---

### 🔄 ESTRATEGIA DE MIGRACIÓN

#### Paso 1: Instalar PHPUnit

```bash
composer require --dev phpunit/phpunit
```

#### Paso 2: Configurar phpunit.xml

```xml
<?xml version="1.0"?>
<phpunit bootstrap="vendor/autoload.php" colors="true">
    <testsuites>
        <testsuite name="Unit">
            <directory>tests/Unit</directory>
        </testsuite>
    </testsuites>
</phpunit>
```

#### Paso 3: Añadir tests a código EXISTENTE antes de modificarlo

**Flujo:**
```
1. Quieres cambiar función legacy
2. Escribir test que documente comportamiento actual
3. Ejecutar test (debe pasar)
4. Refactorizar código
5. Ejecutar test (debe seguir pasando)
6. Ahora puedes cambiar con confianza
```

**Ejemplo:**
```php
// Tienes esta función legacy (no la toques aún)
function calculateTotal($items) {
    $total = 0;
    foreach ($items as $item) {
        $total += $item['price'] * $item['qty'];
    }
    return $total;
}

// 1. Primero test
class CalculateTotalTest extends TestCase
{
    public function test_calculates_total_correctly(): void
    {
        $items = [
            ['price' => 10, 'qty' => 2],
            ['price' => 5, 'qty' => 3],
        ];
        
        $result = calculateTotal($items);
        
        $this->assertEquals(35, $result); // 10*2 + 5*3
    }
}

// 2. Ejecutar (debe pasar)
// composer test

// 3. AHORA refactorizar con seguridad
class OrderService {
    public function calculateTotal(array $items): float {
        return array_reduce($items, function($total, $item) {
            return $total + ($item['price'] * $item['qty']);
        }, 0.0);
    }
}

// 4. Ejecutar test de nuevo (debe seguir pasando)
```

---

## 9. Herramientas de Calidad

### Aplicación a Legacy

#### PHPStan - Análisis Estático

**Paso 1: Instalar**
```bash
composer require --dev phpstan/phpstan
```

**Paso 2: Empezar con nivel BAJO**
```bash
vendor/bin/phpstan analyse src --level=0
```

**Paso 3: Subir nivel gradualmente**
```
Nivel 0: Errores básicos
Nivel 1: Variables posiblemente indefinidas
Nivel 2: Métodos desconocidos
...
Nivel 8: Máxima seguridad de tipos
```

**Estrategia:** Subir un nivel por semana

---

#### Pint - Formateo Automático

**Paso 1: Instalar**
```bash
composer require --dev laravel/pint
```

**Paso 2: Formatear UNA carpeta a la vez**
```bash
vendor/bin/pint src/Services    # Solo Services
vendor/bin/pint src/Controllers # Solo Controllers
```

**Paso 3: Gradualmente todo**

---

#### Rector - Modernización Automática

**Paso 1: Instalar**
```bash
composer require --dev rector/rector
```

**Paso 2: Configurar rector.php**
```php
use Rector\Config\RectorConfig;
use Rector\Set\ValueObject\LevelSetList;

return static function (RectorConfig $config): void {
    $config->paths([__DIR__ . '/src']);
    
    // Empezar con PHP 7.4
    $config->sets([
        LevelSetList::UP_TO_PHP_74
    ]);
};
```

**Paso 3: Preview primero (no modifica)**
```bash
vendor/bin/rector process --dry-run
```

**Paso 4: Aplicar cambios**
```bash
vendor/bin/rector process
```

---

## 10. Frontend Moderno Compatible

### Alpine.js en Legacy PHP

**VENTAJA:** Alpine.js funciona CON cualquier backend, no requiere reescribir nada del servidor.

#### Ejemplo: Formulario Legacy → Reactivo

**Antes (legacy):**
```php
<!-- weather.php -->
<form method="POST">
    <input type="text" name="city">
    <button type="submit">Search</button>
</form>

<?php
if ($_POST['city']) {
    // Recarga página completa
    echo getWeather($_POST['city']);
}
?>
```

**Después (con Alpine.js, SIN tocar backend):**
```php
<!-- weather.php -->
<div x-data="weatherApp()">
    <form @submit.prevent="search()">
        <input type="text" x-model="city">
        <button type="submit">Search</button>
    </form>
    
    <div x-show="loading">Loading...</div>
    
    <div x-show="weather">
        <h2 x-text="city"></h2>
        <p x-text="weather.temp + '°'"></p>
    </div>
</div>

<script>
function weatherApp() {
    return {
        city: '',
        weather: null,
        loading: false,
        
        async search() {
            this.loading = true;
            
            // Llamar al MISMO weather.php (sin cambiar backend)
            const response = await fetch(`weather.php?city=${this.city}`);
            this.weather = await response.json();
            
            this.loading = false;
        }
    }
}
</script>

<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
```

**Modificación mínima en backend:**
```php
<?php
// weather.php
header('Content-Type: application/json');

$city = $_GET['city'];
$weather = getWeather($city);

echo json_encode($weather);
```

**RESULTADO:**
- ✅ AJAX sin recargar página
- ✅ UX moderna
- ✅ Backend SIN cambios estructurales
- ✅ Compatible con código legacy

---

## 📊 ROADMAP DE MIGRACIÓN SUGERIDO

### Mes 1: Fundamentos
- ✅ Composer + Autoloading
- ✅ .env para configuración
- ✅ Migrar 5-10 clases a PSR-4

### Mes 2: Base de Datos
- ✅ Wrapper PDO
- ✅ Reemplazar queries críticas (con user input)
- ✅ Preparar statements donde hay variables

### Mes 3: Arquitectura
- ✅ Extraer lógica a Services
- ✅ Dependency Injection en código nuevo
- ✅ Separar vistas del PHP

### Mes 4: Calidad
- ✅ PHPStan nivel 3
- ✅ Tests para código crítico
- ✅ Pint en carpetas principales

### Mes 5: Frontend
- ✅ Alpine.js en una página
- ✅ AJAX sin recargar
- ✅ Mejoras progresivas

### Mes 6: Avanzado
- ✅ Front Controller (si es posible)
- ✅ PHPStan nivel 5+
- ✅ TDD en features nuevas

---

## 💡 PRINCIPIOS CLAVE

1. **Cambios pequeños e incrementales**
2. **Nunca romper producción**
3. **Tests antes de refactorizar**
4. **Código nuevo con estándares modernos**
5. **Código viejo se migra gradualmente**
6. **Coexistencia de estilos durante transición**
7. **Priorizar seguridad (SQL injection, XSS)**
8. **Documentar decisiones**

---

## 🚨 ERRORES A EVITAR

❌ Reescribir todo de golpe  
❌ Cambiar sin tests  
❌ Migrar sin backup  
❌ Ignorar compatibilidad hacia atrás  
❌ Forzar nuevas técnicas en código que funciona  
❌ No comunicar cambios al equipo  

✅ Migrar incrementalmente  
✅ Añadir tests primero  
✅ Backup siempre  
✅ Mantener compatibilidad  
✅ Aplicar técnicas en código nuevo/problemático  
✅ Documentar y comunicar  

---

**Fin de la guía. Cada técnica es aplicable sin reescribir todo el sistema.**

**Recuerda: Progreso > Perfección**
