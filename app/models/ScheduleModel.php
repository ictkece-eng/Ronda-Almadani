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
     * @return array<int,array<string,mixed>>
     */
    public function all()
    {
        $stmt = $this->pdo->query('SELECT id, sort_order, day_name, start_time, end_time, notes FROM schedules ORDER BY sort_order ASC, id ASC');
        $rows = $stmt->fetchAll();
        return $rows ?: [];
    }

    public function find($id)
    {
        $stmt = $this->pdo->prepare('SELECT id, sort_order, day_name, start_time, end_time, notes FROM schedules WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => (int)$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create($sortOrder, $dayName, $startTime, $endTime, $notes)
    {
        $stmt = $this->pdo->prepare('INSERT INTO schedules (sort_order, day_name, start_time, end_time, notes) VALUES (:s, :d, :st, :et, :n)');
        $stmt->execute([
            's' => (int)$sortOrder,
            'd' => (string)$dayName,
            'st' => (string)$startTime,
            'et' => (string)$endTime,
            'n' => $notes !== '' ? (string)$notes : null,
        ]);
    }

    public function update($id, $sortOrder, $dayName, $startTime, $endTime, $notes)
    {
        $stmt = $this->pdo->prepare('UPDATE schedules SET sort_order = :s, day_name = :d, start_time = :st, end_time = :et, notes = :n WHERE id = :id');
        $stmt->execute([
            'id' => (int)$id,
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
