<?php
declare(strict_types=1);

class ServiceModel
{
    public function __construct(private PDO $db)
    {
    }

    public function all(): array
    {
        $stmt = $this->db->query(
            'SELECT id, name, environment, status, notes, updated_at
             FROM services
             ORDER BY id DESC'
        );
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id, name, environment, status, notes
             FROM services
             WHERE id = :id'
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(string $name, string $environment, string $status, ?string $notes): bool
    {
        $stmt = $this->db->prepare(
            'INSERT INTO services (name, environment, status, notes)
             VALUES (:name, :environment, :status, :notes)'
        );
        return $stmt->execute([
            ':name'        => $name,
            ':environment' => $environment,
            ':status'      => $status,
            ':notes'       => $notes,
        ]);
    }

    public function update(int $id, string $name, string $environment, string $status, ?string $notes): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE services
             SET name = :name,
                 environment = :environment,
                 status = :status,
                 notes = :notes
             WHERE id = :id'
        );
        return $stmt->execute([
            ':id'          => $id,
            ':name'        => $name,
            ':environment' => $environment,
            ':status'      => $status,
            ':notes'       => $notes,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM services WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }
}
