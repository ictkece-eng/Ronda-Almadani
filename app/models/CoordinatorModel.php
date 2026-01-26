<?php

namespace App\Models;

use PDO;

final class CoordinatorModel
{
    /** @var PDO */
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * @return array<int,array<string,mixed>>
     */
    public function all()
    {
        $stmt = $this->pdo->query('SELECT id, name, phone, area FROM coordinators ORDER BY name ASC');
        $rows = $stmt->fetchAll();
        return $rows ?: [];
    }

    public function find($id)
    {
        $stmt = $this->pdo->prepare('SELECT id, name, phone, area FROM coordinators WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => (int)$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create($name, $phone, $area)
    {
        $stmt = $this->pdo->prepare('INSERT INTO coordinators (name, phone, area) VALUES (:n, :p, :a)');
        $stmt->execute([
            'n' => (string)$name,
            'p' => $phone !== '' ? (string)$phone : null,
            'a' => $area !== '' ? (string)$area : null,
        ]);
    }

    public function update($id, $name, $phone, $area)
    {
        $stmt = $this->pdo->prepare('UPDATE coordinators SET name = :n, phone = :p, area = :a WHERE id = :id');
        $stmt->execute([
            'id' => (int)$id,
            'n' => (string)$name,
            'p' => $phone !== '' ? (string)$phone : null,
            'a' => $area !== '' ? (string)$area : null,
        ]);
    }

    public function delete($id)
    {
        $stmt = $this->pdo->prepare('DELETE FROM coordinators WHERE id = :id');
        $stmt->execute(['id' => (int)$id]);
    }
}
