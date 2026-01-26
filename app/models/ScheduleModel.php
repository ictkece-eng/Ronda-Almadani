<?php

namespace App\Models;

use PDO;

final class ScheduleModel
{
    /** @var PDO */
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Get all schedules (admin view)
     * @return array<int,array<string,mixed>>
     */
    public function all()
    {
        $stmt = $this->pdo->query('
            SELECT s.id, s.user_id, s.sort_order, s.day_name, s.start_time, s.end_time, s.notes, u.name AS user_name, u.username
            FROM schedules s
            LEFT JOIN users u ON s.user_id = u.id
            ORDER BY s.sort_order ASC, s.id ASC
        ');
        $rows = $stmt->fetchAll();
        return $rows ?: [];
    }

    /**
     * Get schedules for specific user
     * @param int $userId
     * @return array
     */
    public function findByUserId($userId)
    {
        $stmt = $this->pdo->prepare('
            SELECT id, user_id, sort_order, day_name, start_time, end_time, notes
            FROM schedules
            WHERE user_id = :uid
            ORDER BY sort_order ASC, id ASC
        ');
        $stmt->execute(['uid' => (int)$userId]);
        $rows = $stmt->fetchAll();
        return $rows ?: [];
    }

    public function find($id)
    {
        $stmt = $this->pdo->prepare('SELECT id, user_id, sort_order, day_name, start_time, end_time, notes FROM schedules WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => (int)$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create($userId, $sortOrder, $dayName, $startTime, $endTime, $notes)
    {
        $stmt = $this->pdo->prepare('INSERT INTO schedules (user_id, sort_order, day_name, start_time, end_time, notes) VALUES (:uid, :s, :d, :st, :et, :n)');
        $stmt->execute([
            'uid' => $userId !== null ? (int)$userId : null,
            's' => (int)$sortOrder,
            'd' => (string)$dayName,
            'st' => (string)$startTime,
            'et' => (string)$endTime,
            'n' => $notes !== '' ? (string)$notes : null,
        ]);
    }

    public function update($id, $userId, $sortOrder, $dayName, $startTime, $endTime, $notes)
    {
        $stmt = $this->pdo->prepare('UPDATE schedules SET user_id = :uid, sort_order = :s, day_name = :d, start_time = :st, end_time = :et, notes = :n WHERE id = :id');
        $stmt->execute([
            'id' => (int)$id,
            'uid' => $userId !== null ? (int)$userId : null,
            's' => (int)$sortOrder,
            'd' => (string)$dayName,
            'st' => (string)$startTime,
            'et' => (string)$endTime,
            'n' => $notes !== '' ? (string)$notes : null,
        ]);
    }

    public function delete($id)
    {
        $stmt = $this->pdo->prepare('DELETE FROM schedules WHERE id = :id');
        $stmt->execute(['id' => (int)$id]);
    }
}
