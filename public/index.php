<?php
//This is a simple example of usage
declare(strict_types=1);

header('X-Frame-Options: SAMEORIGIN');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');

$appEnv = htmlspecialchars(getenv('APP_ENV') ?: 'development', ENT_QUOTES, 'UTF-8');
$phpVersion = htmlspecialchars(PHP_VERSION, ENT_QUOTES, 'UTF-8');
$timestamp = htmlspecialchars(gmdate('Y-m-d H:i:s \U\T\C'), ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Full-Stack PHP &amp; Bootstrap Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <span class="navbar-brand mb-0 h1">Operations Portal</span>
            <span class="badge bg-success">ENV: <?= $appEnv ?></span>
        </div>
    </nav>

    <main class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-4">
                        <h1 class="h3 mb-3">Full-Stack PHP 8.2+ &amp; Bootstrap 5</h1>
                        <p class="text-muted mb-4">
                            Portal web seguro con separación de <code>public/</code> y <code>config/</code>,
                            soporte para PDO con consultas preparadas y cabeceras HTTP endurecidas.
                        </p>
                        <ul class="list-group list-group-flush mb-4">
                            <li class="list-group-item d-flex justify-content-between">
                                <span>PHP Runtime</span>
                                <strong><?= $phpVersion ?></strong>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Server Time</span>
                                <strong><?= $timestamp ?></strong>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Security Headers</span>
                                <span class="badge bg-primary">Enabled</span>
                            </li>
                        </ul>
                        <a href="https://github.com/melchor2020/fullstack-php-bootstrap-portal" class="btn btn-dark">
                            View Repository
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
