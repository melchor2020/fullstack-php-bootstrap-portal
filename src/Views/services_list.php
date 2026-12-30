<?php
declare(strict_types=1);
$h = static fn(?string $v): string => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal MVC - Servicios (MariaDB / MySQL)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container">
        <span class="navbar-brand mb-0 h1">Operations Portal (MVC + PDO)</span>
    </div>
</nav>

<main class="container pb-5">
    <?php if (!empty($message)): ?>
        <div class="alert alert-success"><?= $h($message) ?></div>
    <?php endif; ?>
    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= $h($error) ?></div>
    <?php endif; ?>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h2 class="h5 mb-3"><?= $editing ? 'Editar servicio (Cambio)' : 'Nuevo servicio (Alta)' ?></h2>
            <form method="post" class="row g-3">
                <input type="hidden" name="action" value="<?= $editing ? 'update' : 'create' ?>">
                <?php if ($editing): ?>
                    <input type="hidden" name="id" value="<?= (int)$editing['id'] ?>">
                <?php endif; ?>

                <div class="col-md-4">
                    <label class="form-label">Nombre</label>
                    <input type="text" name="name" class="form-control" required value="<?= $h($editing['name'] ?? '') ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Entorno</label>
                    <select name="environment" class="form-select">
                        <?php foreach (['production', 'staging', 'dr'] as $env): ?>
                            <option value="<?= $env ?>" <?= (($editing['environment'] ?? 'production') === $env) ? 'selected' : '' ?>>
                                <?= $env ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Estado</label>
                    <select name="status" class="form-select">
                        <?php foreach (['operational', 'degraded', 'maintenance'] as $st): ?>
                            <option value="<?= $st ?>" <?= (($editing['status'] ?? 'operational') === $st) ? 'selected' : '' ?>>
                                <?= $st ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Notas</label>
                    <input type="text" name="notes" class="form-control" value="<?= $h($editing['notes'] ?? '') ?>">
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary"><?= $editing ? 'Guardar cambios' : 'Registrar alta' ?></button>
                    <?php if ($editing): ?>
                        <a href="index.php" class="btn btn-secondary">Cancelar</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <h2 class="h5 mb-3">Servicios registrados</h2>
            <div class="table-responsive">
                <table class="table table-striped align-middle mb-0">
                    <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Entorno</th>
                        <th>Estado</th>
                        <th>Notas</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($services as $row): ?>
                        <tr>
                            <td><?= (int)$row['id'] ?></td>
                            <td><?= $h($row['name']) ?></td>
                            <td><?= $h($row['environment']) ?></td>
                            <td><span class="badge bg-secondary"><?= $h($row['status']) ?></span></td>
                            <td><?= $h($row['notes']) ?></td>
                            <td class="text-end">
                                <a href="?edit=<?= (int)$row['id'] ?>" class="btn btn-sm btn-outline-primary">Editar</a>
                                <form method="post" class="d-inline" onsubmit="return confirm('¿Confirmar baja?');">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Baja</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>
</body>
</html>
