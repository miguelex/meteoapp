# AGENTS.md - Guía para Claude Code

> **Propósito:** Instrucciones técnicas y ejemplos de código para agentes de IA en terminal.

---

## 🎯 CONTEXTO DEL PROYECTO

**Proyecto:** PHP puro (sin frameworks) con TDD  
**Nivel:** Código legacy aplicando técnicas modernas  
**Metodología:** Test-Driven Development obligatorio  

---

## 📁 ESTRUCTURA

```
meteoapp/
├── public/
│   └── index.php              # Front Controller
├── src/                       # App\ namespace
│   ├── Core/
│   ├── Controllers/
│   ├── Services/
│   ├── Providers/
│   ├── Database/
│   └── Helpers/
├── tests/                     # Tests\ namespace
│   ├── Unit/
│   └── Feature/
├── views/
├── config/
├── storage/
├── composer.json
├── phpstan.neon
├── phpunit.xml
└── pint.json
```

---

## 🧪 METODOLOGÍA TDD OBLIGATORIA

### Ciclo Red-Green-Refactor

```bash
# 1. RED - Test primero (debe fallar)
# Crear test en tests/Unit/

# 2. GREEN - Implementar mínimo
# Crear clase en src/

# 3. REFACTOR - Mejorar
composer pint        # Formatear
composer stan        # Analizar
composer test        # Verificar
```

---

## 📝 CONVENCIONES DE CÓDIGO

```php
<?php

declare(strict_types=1);

namespace App\Services;

use App\Providers\WeatherProviderInterface;

class WeatherService
{
    public function __construct(
        private WeatherProviderInterface $provider
    ) {}

    public function getCurrentWeather(float $lat, float $lon): array
    {
        // Implementación
    }
}
```

**Reglas estrictas:**
- `declare(strict_types=1)` en TODOS los archivos
- Type hints en TODOS los parámetros y returns
- Visibility explícita (public, private, protected)
- Constructor property promotion (PHP 8)
- PSR-12 formatting
- PHPStan nivel 8 sin errores

---

## 🔧 COMANDOS PRINCIPALES

```bash
# Testing
composer test                    # Ejecutar todos los tests
composer test:coverage          # Con coverage HTML

# Calidad
composer stan                   # Análisis estático (nivel 8)
composer pint                   # Formatear código
composer pint:test              # Verificar formato
composer rector                 # Preview modernización
composer rector:fix             # Aplicar modernización

# All-in-one
composer check                  # pint:test + stan + test
```

---

## 📚 EJEMPLOS DE CÓDIGO

### 1. CREAR COMPONENTE CON TDD

#### Paso 1: Test primero (RED)

```php
<?php
// tests/Unit/Core/RouterTest.php

declare(strict_types=1);

namespace Tests\Unit\Core;

use App\Core\Router;
use PHPUnit\Framework\TestCase;

class RouterTest extends TestCase
{
    private Router $router;

    protected function setUp(): void
    {
        $this->router = new Router();
    }

    public function test_can_register_get_route(): void
    {
        $this->router->get('/test', fn() => 'OK');
        
        $this->assertTrue($this->router->hasRoute('GET', '/test'));
    }

    public function test_can_register_post_route(): void
    {
        $this->router->post('/test', fn() => 'OK');
        
        $this->assertTrue($this->router->hasRoute('POST', '/test'));
    }

    public function test_can_dispatch_route(): void
    {
        $this->router->get('/test', fn() => 'Hello World');
        
        $result = $this->router->dispatch('GET', '/test');
        
        $this->assertEquals('Hello World', $result);
    }

    public function test_returns_null_for_unknown_route(): void
    {
        $result = $this->router->dispatch('GET', '/unknown');
        
        $this->assertNull($result);
    }
}
```

**Ejecutar:**
```bash
composer test
# ❌ FAILED (Router class doesn't exist) → Esperado
```

#### Paso 2: Implementación mínima (GREEN)

```php
<?php
// src/Core/Router.php

declare(strict_types=1);

namespace App\Core;

class Router
{
    /** @var array<string, array<string, callable>> */
    private array $routes = [];

    public function get(string $path, callable $handler): void
    {
        $this->addRoute('GET', $path, $handler);
    }

    public function post(string $path, callable $handler): void
    {
        $this->addRoute('POST', $path, $handler);
    }

    public function hasRoute(string $method, string $path): bool
    {
        return isset($this->routes[$method][$path]);
    }

    public function dispatch(string $method, string $path): mixed
    {
        if (!$this->hasRoute($method, $path)) {
            return null;
        }

        $handler = $this->routes[$method][$path];
        
        return $handler();
    }

    private function addRoute(string $method, string $path, callable $handler): void
    {
        $this->routes[$method][$path] = $handler;
    }
}
```

**Ejecutar:**
```bash
composer test
# ✅ PASSED
```

#### Paso 3: Refactorizar (REFACTOR)

```bash
composer pint        # Formatear
composer stan        # Verificar tipos
composer test        # Confirmar que sigue pasando
```

---

### 2. SERVICE CON DEPENDENCIAS

#### Test:

```php
<?php
// tests/Unit/Services/WeatherServiceTest.php

declare(strict_types=1);

namespace Tests\Unit\Services;

use App\Providers\WeatherProviderInterface;
use App\Services\WeatherService;
use PHPUnit\Framework\TestCase;

class WeatherServiceTest extends TestCase
{
    public function test_can_get_current_weather(): void
    {
        // Mock del provider
        $provider = $this->createMock(WeatherProviderInterface::class);
        $provider->method('getCurrentWeather')
            ->willReturn([
                'temperature' => 20.5,
                'humidity' => 65,
            ]);

        $service = new WeatherService($provider);
        $result = $service->getCurrentWeather(40.4, -3.7);

        $this->assertIsArray($result);
        $this->assertEquals(20.5, $result['temperature']);
    }

    public function test_validates_coordinates(): void
    {
        $provider = $this->createMock(WeatherProviderInterface::class);
        $service = new WeatherService($provider);

        $this->expectException(\InvalidArgumentException::class);
        
        $service->getCurrentWeather(91.0, 0.0); // Latitud inválida
    }
}
```

#### Implementación:

```php
<?php
// src/Services/WeatherService.php

declare(strict_types=1);

namespace App\Services;

use App\Providers\WeatherProviderInterface;
use InvalidArgumentException;

class WeatherService
{
    public function __construct(
        private WeatherProviderInterface $provider
    ) {}

    public function getCurrentWeather(float $lat, float $lon): array
    {
        $this->validateCoordinates($lat, $lon);
        
        return $this->provider->getCurrentWeather($lat, $lon);
    }

    private function validateCoordinates(float $lat, float $lon): void
    {
        if ($lat < -90 || $lat > 90) {
            throw new InvalidArgumentException('Invalid latitude');
        }

        if ($lon < -180 || $lon > 180) {
            throw new InvalidArgumentException('Invalid longitude');
        }
    }
}
```

---

### 3. PROVIDER (API EXTERNA)

#### Interface:

```php
<?php
// src/Providers/WeatherProviderInterface.php

declare(strict_types=1);

namespace App\Providers;

interface WeatherProviderInterface
{
    /**
     * @return array<string, mixed>
     */
    public function getCurrentWeather(float $lat, float $lon): array;

    /**
     * @return array<string, mixed>
     */
    public function getForecast(float $lat, float $lon, int $days = 7): array;

    public function isAvailable(): bool;
}
```

#### Implementación:

```php
<?php
// src/Providers/OpenMeteoProvider.php

declare(strict_types=1);

namespace App\Providers;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;

class OpenMeteoProvider implements WeatherProviderInterface
{
    private const BASE_URL = 'https://api.open-meteo.com/v1';

    public function __construct(
        private Client $client
    ) {}

    public function getCurrentWeather(float $lat, float $lon): array
    {
        try {
            $response = $this->client->get(self::BASE_URL . '/forecast', [
                'query' => [
                    'latitude' => $lat,
                    'longitude' => $lon,
                    'current' => 'temperature_2m,relative_humidity_2m,wind_speed_10m',
                ],
                'verify' => false, // Solo para desarrollo
            ]);

            $data = json_decode($response->getBody()->getContents(), true);

            return [
                'temperature' => $data['current']['temperature_2m'],
                'humidity' => $data['current']['relative_humidity_2m'],
                'wind_speed' => $data['current']['wind_speed_10m'],
            ];

        } catch (GuzzleException $e) {
            throw new \RuntimeException('API call failed: ' . $e->getMessage());
        }
    }

    public function getForecast(float $lat, float $lon, int $days = 7): array
    {
        // Implementación similar
        return [];
    }

    public function isAvailable(): bool
    {
        try {
            $response = $this->client->get(self::BASE_URL . '/forecast', [
                'query' => ['latitude' => 0, 'longitude' => 0, 'current' => 'temperature_2m'],
                'timeout' => 5,
                'verify' => false,
            ]);

            return $response->getStatusCode() === 200;

        } catch (GuzzleException) {
            return false;
        }
    }
}
```

---

### 4. CONTROLLER

```php
<?php
// src/Controllers/WeatherController.php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Core\View;
use App\Services\WeatherService;

class WeatherController
{
    public function __construct(
        private WeatherService $weatherService,
        private View $view
    ) {}

    public function index(Request $request): Response
    {
        return $this->view->render('weather/index', [
            'title' => 'Meteo App',
        ]);
    }

    public function search(Request $request): Response
    {
        $city = $request->input('city');

        if (empty($city)) {
            return $this->view->render('weather/index', [
                'error' => 'Ciudad requerida',
            ]);
        }

        try {
            // Aquí iría geocoding + weather
            $weather = $this->weatherService->getCurrentWeather(40.4, -3.7);

            return $this->view->render('weather/index', [
                'city' => $city,
                'weather' => $weather,
            ]);

        } catch (\Exception $e) {
            return $this->view->render('weather/index', [
                'error' => $e->getMessage(),
            ]);
        }
    }
}
```

---

### 5. FRONT CONTROLLER

```php
<?php
// public/index.php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use App\Core\Router;
use App\Core\Request;
use App\Controllers\WeatherController;
use Dotenv\Dotenv;

// Cargar variables de entorno
$dotenv = Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();

// Crear router
$router = new Router();

// Registrar rutas
$router->get('/weather', function() {
    // Container manual simple (luego mejorar)
    $controller = new WeatherController(
        new \App\Services\WeatherService(
            new \App\Providers\OpenMeteoProvider(
                new \GuzzleHttp\Client()
            )
        ),
        new \App\Core\View(__DIR__ . '/../views')
    );
    
    return $controller->index(Request::createFromGlobals());
});

// Dispatch
$request = Request::createFromGlobals();
$response = $router->dispatch($request->getMethod(), $request->getPath());

if ($response === null) {
    http_response_code(404);
    echo '404 Not Found';
    exit;
}

echo $response;
```

---

## 🚨 ERRORES COMUNES A EVITAR

### ❌ NO HACER:

```php
// Sin tipos
function getWeather($lat, $lon) { }

// Sin declare strict
namespace App\Services;

// Globals
global $db;

// Sin tests
// Implementar código sin test primero

// Sin validación
$city = $_POST['city'];

// Hardcodear
$apiUrl = 'https://api.example.com';
```

### ✅ HACER:

```php
// Con tipos estrictos
declare(strict_types=1);

function getWeather(float $lat, float $lon): array { }

// Dependency injection
public function __construct(private Database $db) {}

// TDD
// 1. Test → 2. Code → 3. Refactor

// Validar siempre
$city = filter_input(INPUT_POST, 'city', FILTER_SANITIZE_STRING);

// Configuración
$apiUrl = $_ENV['API_URL'];
```

---

## 📊 WORKFLOW COMPLETO

### Crear nueva feature:

```bash
# 1. Crear branch
git checkout -b feature/geocoding

# 2. Escribir test
# tests/Unit/Services/GeocodeServiceTest.php

# 3. Ejecutar (debe fallar)
composer test

# 4. Implementar
# src/Services/GeocodeService.php

# 5. Ejecutar (debe pasar)
composer test

# 6. Refactorizar
composer pint
composer stan
composer test

# 7. Commit
git add .
git commit -m "feat: add geocoding service with tests"

# 8. Push
git push origin feature/geocoding
```

---

## 🎯 CHECKLIST ANTES DE COMMIT

- [ ] Tests escritos ANTES del código
- [ ] `composer test` → ✅ PASSED
- [ ] `composer stan` → ✅ No errors
- [ ] `composer pint:test` → ✅ Formatted
- [ ] `declare(strict_types=1)` en todos los archivos
- [ ] Type hints en todo
- [ ] Sin código comentado
- [ ] Sin `var_dump()` o `dd()`
- [ ] .env actualizado si añadiste config

---

## 📝 CONVENCIONES DE COMMITS

```bash
# Features
git commit -m "feat: add weather caching service"

# Fixes
git commit -m "fix: handle API timeout gracefully"

# Refactor
git commit -m "refactor: extract validation to separate method"

# Tests
git commit -m "test: add coverage for edge cases"

# Docs
git commit -m "docs: update AGENTS.md with new examples"

# Chore
git commit -m "chore: update dependencies"
```

---

## 🔍 DEBUGGING

```php
// En desarrollo, usar logs (NO var_dump)
error_log(print_r($data, true));

// O crear helper
function debug(mixed $data): void
{
    if ($_ENV['APP_DEBUG'] === 'true') {
        error_log(print_r($data, true));
    }
}

// En tests, usar assertions
$this->assertCount(3, $items);
$this->assertInstanceOf(WeatherService::class, $service);
```

---

## 🎓 APLICACIÓN A CÓDIGO LEGACY

**Cada feature incluye:**
1. Cómo está hecho aquí (PHP moderno)
2. Cómo migrar desde legacy
3. Estrategia de coexistencia

**Ver LEGACY-GUIDE.md para detalles completos.**

---

## 📞 COMUNICACIÓN CON DESARROLLADOR

### Al completar tarea:

```markdown
✅ Tarea: Router con TDD

Archivos:
- tests/Unit/Core/RouterTest.php
- src/Core/Router.php

Tests: ✅ 8/8 passed
PHPStan: ✅ Level 8
Pint: ✅ Formatted

Siguiente: Front Controller
```

### Al encontrar problema:

```markdown
⚠️ Problema: Test falla en PHP 8.0

Error: [mensaje exacto]

Necesito: Confirmar versión PHP requerida

Solución propuesta: Actualizar composer.json require
```

---

**Fin del documento.**

**RECUERDA: TDD siempre. Test → Code → Refactor.**
