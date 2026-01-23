<?php

declare(strict_types=1);

/**
 * Front Controller
 * Punto de entrada único de la aplicación
 */

// Autoloader de Composer
require_once __DIR__ . '/../vendor/autoload.php';

// Cargar variables de entorno
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();

// Importar clases necesarias
use App\Core\Router;

// Crear instancia del Router
$router = new Router();

// Registrar rutas
$router->get('/', function () {
    return '
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Meteo App</title>
        <style>
            body {
                font-family: system-ui, -apple-system, sans-serif;
                max-width: 800px;
                margin: 50px auto;
                padding: 20px;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                min-height: 100vh;
            }
            .container {
                background: white;
                padding: 40px;
                border-radius: 20px;
                box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            }
            h1 {
                color: #667eea;
                margin: 0 0 20px 0;
            }
            p {
                color: #666;
                line-height: 1.6;
            }
            .status {
                background: #10b981;
                color: white;
                padding: 10px 20px;
                border-radius: 8px;
                display: inline-block;
                margin-top: 20px;
            }
            ul {
                list-style: none;
                padding: 0;
            }
            li {
                padding: 8px 0;
                border-bottom: 1px solid #eee;
            }
            li:last-child {
                border-bottom: none;
            }
        </style>
    </head>
    <body>
        <div class="container">
            <h1>🌤️ Meteo App</h1>
            <p><strong>Aplicación meteorológica con PHP puro + TDD</strong></p>
            
            <div class="status">✅ Sistema funcionando</div>
            
            <h2>Estado del proyecto:</h2>
            <ul>
                <li>✅ Estructura PSR-4 completa</li>
                <li>✅ Composer + Autoloading</li>
                <li>✅ Herramientas de calidad (PHPStan, Pint, PHPUnit)</li>
                <li>✅ Router con TDD implementado</li>
                <li>✅ Front Controller funcionando</li>
                <li>⏳ Request/Response objects</li>
                <li>⏳ Sistema de vistas</li>
                <li>⏳ Integración con API meteorológica</li>
            </ul>
            
            <p style="margin-top: 30px; color: #999; font-size: 14px;">
                Versión: 0.1.0 | PHP ' . PHP_VERSION . ' | Entorno: ' . env('APP_ENV', 'development') . '
            </p>
        </div>
    </body>
    </html>
    ';
});

$router->get('/test', function () {
    return 'Hello World desde /test';
});

$router->get('/api/status', function () {
    header('Content-Type: application/json');

    return json_encode([
        'status' => 'ok',
        'app' => env('APP_NAME', 'Meteo App'),
        'version' => '0.1.0',
        'php' => PHP_VERSION,
        'timestamp' => date('Y-m-d H:i:s'),
    ]);
});

// Obtener método y ruta de la petición
$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Despachar ruta
$response = $router->dispatch($method, $path);

// Si no se encuentra la ruta
if ($response === null) {
    http_response_code(404);
    echo '
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>404 - Not Found</title>
        <style>
            body {
                font-family: system-ui, sans-serif;
                max-width: 600px;
                margin: 100px auto;
                padding: 20px;
                text-align: center;
            }
            h1 { color: #ef4444; font-size: 72px; margin: 0; }
            p { color: #666; font-size: 18px; }
            a { color: #667eea; text-decoration: none; }
        </style>
    </head>
    <body>
        <h1>404</h1>
        <p>Ruta no encontrada</p>
        <p><a href="/">← Volver al inicio</a></p>
    </body>
    </html>
    ';
    exit;
}

// Mostrar respuesta
echo $response;
