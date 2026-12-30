<?php
declare(strict_types=1);

require_once __DIR__ . '/../Models/ServiceModel.php';

class ServiceController
{
    private ServiceModel $model;

    public function __construct(PDO $db)
    {
        $this->model = new ServiceModel($db);
    }

    public function handleRequest(): void
    {
        $message = null;
        $error = null;
        $editing = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';
            $name = trim((string)($_POST['name'] ?? ''));
            $environment = trim((string)($_POST['environment'] ?? 'production'));
            $status = trim((string)($_POST['status'] ?? 'operational'));
            $notes = trim((string)($_POST['notes'] ?? ''));
            $notes = $notes === '' ? null : $notes;

            $allowedEnv = ['production', 'staging', 'dr'];
            $allowedStatus = ['operational', 'degraded', 'maintenance'];
            if (!in_array($environment, $allowedEnv, true)) {
                $environment = 'production';
            }
            if (!in_array($status, $allowedStatus, true)) {
                $status = 'operational';
            }

            try {
                if ($action === 'create') {
                    if ($name === '') {
                        throw new RuntimeException('El nombre del servicio es obligatorio.');
                    }
                    $this->model->create($name, $environment, $status, $notes);
                    $message = 'Alta registrada correctamente.';
                } elseif ($action === 'update') {
                    $id = (int)($_POST['id'] ?? 0);
                    if ($id <= 0 || $name === '') {
                        throw new RuntimeException('Datos inválidos para actualizar.');
                    }
                    $this->model->update($id, $name, $environment, $status, $notes);
                    $message = 'Cambio guardado correctamente.';
                } elseif ($action === 'delete') {
                    $id = (int)($_POST['id'] ?? 0);
                    if ($id <= 0) {
                        throw new RuntimeException('ID inválido para eliminar.');
                    }
                    $this->model->delete($id);
                    $message = 'Baja ejecutada correctamente.';
                }
            } catch (Throwable $e) {
                $error = $e->getMessage();
            }
        }

        if (isset($_GET['edit'])) {
            $editId = (int)$_GET['edit'];
            if ($editId > 0) {
                $editing = $this->model->find($editId);
            }
        }

        $services = $this->model->all();
        require __DIR__ . '/../Views/services_list.php';
    }
}
