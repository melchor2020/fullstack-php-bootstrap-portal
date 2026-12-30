<?php
declare(strict_types=1);

header('X-Frame-Options: SAMEORIGIN');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../src/Controllers/ServiceController.php';

try {
    $pdo = getDatabaseConnection();
    $controller = new ServiceController($pdo);
    $controller->handleRequest();
} catch (Throwable $e) {
    http_response_code(500);
    echo 'Error de conexión o aplicación. Verifica .env y el servicio MariaDB/MySQL.';
}
