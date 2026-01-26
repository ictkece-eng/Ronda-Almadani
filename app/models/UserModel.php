<?php

namespace App\Models;

use PDO;

final class UserModel
{
    /** @var PDO */
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function findByUsername($username)
    {
        $stmt = $this->pdo->prepare('SELECT id, username, name, role, password_hash FROM users WHERE username = :u LIMIT 1');
        $stmt->execute(['u' => $username]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function findById($id)
    {
        $stmt = $this->pdo->prepare('SELECT id, username, name, role, password_hash FROM users WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => (int)$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /**
     * Get all users (for admin)
     * @return array
     */
    public function all()
    {
        $stmt = $this->pdo->query('SELECT id, username, name, role, created_at FROM users ORDER BY id ASC');
        $rows = $stmt->fetchAll();
        return $rows ?: [];
    }

    /**
     * Get non-admin users (for schedule assignment dropdown)
     * @return array
     */
    public function allNonAdmin()
    {
        $stmt = $this->pdo->query("SELECT id, username, name, role FROM users WHERE role != 'admin' ORDER BY name ASC");
        $rows = $stmt->fetchAll();
        return $rows ?: [];
    }

    public function create($username, $name, $role, $password)
    {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $this->pdo->prepare('INSERT INTO users (username, name, role, password_hash) VALUES (:u, :n, :r, :h)');
        $stmt->execute([
            'u' => (string)$username,
            'n' => (string)$name,
            'r' => (string)$role,
            'h' => $hash,
        ]);
        return $this->pdo->lastInsertId();
    }

    public function update($id, $username, $name, $role, $password = null)
    {
        if ($password !== null && $password !== '') {
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $this->pdo->prepare('UPDATE users SET username = :u, name = :n, role = :r, password_hash = :h WHERE id = :id');
            $stmt->execute([
                'id' => (int)$id,
                'u' => (string)$username,
                'n' => (string)$name,
                'r' => (string)$role,
                'h' => $hash,
            ]);
        } else {
            $stmt = $this->pdo->prepare('UPDATE users SET username = :u, name = :n, role = :r WHERE id = :id');
            $stmt->execute([
                'id' => (int)$id,
                'u' => (string)$username,
                'n' => (string)$name,
                'r' => (string)$role,
            ]);
        }
    }

    public function delete($id)
    {
        $stmt = $this->pdo->prepare('DELETE FROM users WHERE id = :id');
        $stmt->execute(['id' => (int)$id]);
    }

    public function usernameExists($username, $excludeId = null)
    {
        if ($excludeId !== null) {
            $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM users WHERE username = :u AND id != :id');
            $stmt->execute(['u' => $username, 'id' => (int)$excludeId]);
        } else {
            $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM users WHERE username = :u');
            $stmt->execute(['u' => $username]);
        }
        return (int)$stmt->fetchColumn() > 0;
    }
}
