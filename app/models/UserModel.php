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
        $stmt = $this->pdo->prepare('SELECT id, username, name, blok, phone, role, password_hash FROM users WHERE username = :u LIMIT 1');
        $stmt->execute(array('u' => $username));
        $row = $stmt->fetch();
        return $row ? $row : null;
    }

    public function findById($id)
    {
        $stmt = $this->pdo->prepare('SELECT id, username, name, blok, phone, role, password_hash FROM users WHERE id = :id LIMIT 1');
        $stmt->execute(array('id' => (int)$id));
        $row = $stmt->fetch();
        return $row ? $row : null;
    }

    /**
     * Get all users (for admin)
     * @return array
     */
    public function all()
    {
        $stmt = $this->pdo->query('SELECT id, username, name, blok, phone, role, created_at FROM users ORDER BY blok ASC, name ASC');
        $rows = $stmt->fetchAll();
        return $rows ? $rows : array();
    }

    /**
     * Get non-admin users (for schedule assignment dropdown)
     * @return array
     */
    public function allNonAdmin()
    {
        $stmt = $this->pdo->query("SELECT id, username, name, blok, phone, role FROM users WHERE role != 'admin' ORDER BY blok ASC, name ASC");
        $rows = $stmt->fetchAll();
        return $rows ? $rows : array();
    }

    public function create($username, $name, $blok, $phone, $role, $password)
    {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $this->pdo->prepare('INSERT INTO users (username, name, blok, phone, role, password_hash) VALUES (:u, :n, :b, :p, :r, :h)');
        $stmt->execute(array(
            'u' => (string)$username,
            'n' => (string)$name,
            'b' => $blok ? (string)$blok : null,
            'p' => $phone ? (string)$phone : null,
            'r' => (string)$role,
            'h' => $hash,
        ));
        return $this->pdo->lastInsertId();
    }

    public function update($id, $username, $name, $blok, $phone, $role, $password = null)
    {
        if ($password !== null && $password !== '') {
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $this->pdo->prepare('UPDATE users SET username = :u, name = :n, blok = :b, phone = :p, role = :r, password_hash = :h WHERE id = :id');
            $stmt->execute(array(
                'id' => (int)$id,
                'u' => (string)$username,
                'n' => (string)$name,
                'b' => $blok ? (string)$blok : null,
                'p' => $phone ? (string)$phone : null,
                'r' => (string)$role,
                'h' => $hash,
            ));
        } else {
            $stmt = $this->pdo->prepare('UPDATE users SET username = :u, name = :n, blok = :b, phone = :p, role = :r WHERE id = :id');
            $stmt->execute(array(
                'id' => (int)$id,
                'u' => (string)$username,
                'n' => (string)$name,
                'b' => $blok ? (string)$blok : null,
                'p' => $phone ? (string)$phone : null,
                'r' => (string)$role,
            ));
        }
    }

    /**
     * Simple update - only name, blok, phone
     */
    public function updateSimple($id, $name, $blok, $phone)
    {
        $stmt = $this->pdo->prepare('UPDATE users SET name = :n, blok = :b, phone = :p WHERE id = :id');
        $stmt->execute(array(
            'id' => (int)$id,
            'n' => (string)$name,
            'b' => $blok ? (string)$blok : null,
            'p' => $phone ? (string)$phone : null,
        ));
    }

    /**
     * Update with role - name, blok, phone, and role
     */
    public function updateWithRole($id, $name, $blok, $phone, $role)
    {
        $stmt = $this->pdo->prepare('UPDATE users SET name = :n, blok = :b, phone = :p, role = :r WHERE id = :id');
        $stmt->execute(array(
            'id' => (int)$id,
            'n' => (string)$name,
            'b' => $blok ? (string)$blok : null,
            'p' => $phone ? (string)$phone : null,
            'r' => (string)$role,
        ));
    }

    public function delete($id)
    {
        $stmt = $this->pdo->prepare('DELETE FROM users WHERE id = :id');
        $stmt->execute(array('id' => (int)$id));
    }

    /**
     * Get all coordinators (users with role 'coordinator')
     * @return array
     */
    public function allCoordinators()
    {
        $stmt = $this->pdo->query("SELECT id, username, name, blok, phone, role FROM users WHERE role = 'coordinator' ORDER BY name ASC");
        $rows = $stmt->fetchAll();
        return $rows ? $rows : array();
    }

    public function usernameExists($username, $excludeId = null)
    {
        if ($excludeId !== null) {
            $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM users WHERE username = :u AND id != :id');
            $stmt->execute(array('u' => $username, 'id' => (int)$excludeId));
        } else {
            $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM users WHERE username = :u');
            $stmt->execute(array('u' => $username));
        }
        return (int)$stmt->fetchColumn() > 0;
    }
}
