<?php
declare(strict_types=1);

// Punto de entrada único. Las rutas /api/... van a la API; el resto sirve las páginas de frontend/.
// Uso local: php -S localhost:8000 public/index.php   (desde la carpeta backend)

$ruta = rtrim(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/') ?: '/';

if (!str_starts_with($ruta, '/api')) {
    $frontend = realpath(__DIR__ . '/../../frontend');
    $archivo = realpath($frontend . ($ruta === '/' ? '/index.html' : $ruta));
    if ($archivo === false || !str_starts_with($archivo, $frontend) || !is_file($archivo)) {
        http_response_code(404);
        echo 'Página no encontrada';
        return true;
    }
    $tipos = ['html' => 'text/html', 'css' => 'text/css', 'js' => 'application/javascript', 'svg' => 'image/svg+xml', 'png' => 'image/png', 'jpg' => 'image/jpeg'];
    header('Content-Type: ' . ($tipos[pathinfo($archivo, PATHINFO_EXTENSION)] ?? 'application/octet-stream') . '; charset=utf-8');
    readfile($archivo);
    return true;
}

// Con Composer se usa vendor/autoload.php. Sin Composer, este cargador basta: el proyecto no usa librerías externas.
if (is_file(__DIR__ . '/../vendor/autoload.php')) {
    require __DIR__ . '/../vendor/autoload.php';
} else {
    spl_autoload_register(function (string $clase): void {
        $prefijo = 'AthleticCore\\';
        if (strncmp($clase, $prefijo, strlen($prefijo)) !== 0) return;
        $archivo = __DIR__ . '/../src/' . str_replace('\\', '/', substr($clase, strlen($prefijo))) . '.php';
        if (is_file($archivo)) require $archivo;
    });
}

use AthleticCore\Config\Database;
use AthleticCore\Controladores\Api;
use AthleticCore\Http\ErrorHttp;

session_start();
header('Content-Type: application/json; charset=utf-8');

try {
    $cuerpo = json_decode(file_get_contents('php://input') ?: '[]', true) ?? [];
    $respuesta = (new Api(Database::conectar()))->atender($_SERVER['REQUEST_METHOD'] ?? 'GET', $ruta, $_GET, $cuerpo);
    echo json_encode($respuesta, JSON_UNESCAPED_UNICODE);
} catch (ErrorHttp $e) {
    http_response_code($e->estado);
    echo json_encode(['error' => $e->getMessage()], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    http_response_code(500);
    error_log((string)$e);
    echo json_encode(['error' => 'Error interno del servidor.'], JSON_UNESCAPED_UNICODE);
}
