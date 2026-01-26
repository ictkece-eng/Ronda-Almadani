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
     * Get all schedules with user info (admin view)
     * @param string|null $month Format: 'YYYY-MM' or null for current month
     * @return array
     */
    public function all($month = null)
    {
        if ($month === null) {
            $month = date('Y-m');
        }
        $startDate = $month . '-01';
        $endDate = date('Y-m-t', strtotime($startDate));

        $stmt = $this->pdo->prepare('
            SELECT s.id, s.user_id, s.schedule_date, u.name AS user_name, u.username, u.blok
            FROM schedules s
            LEFT JOIN users u ON s.user_id = u.id
            WHERE s.schedule_date BETWEEN :start AND :end
            ORDER BY s.schedule_date ASC
        ');
        $stmt->execute(['start' => $startDate, 'end' => $endDate]);
        $rows = $stmt->fetchAll();
        return $rows ?: [];
    }

    /**
     * Get schedules for specific user
     * @param int $userId
     * @param string|null $month Format: 'YYYY-MM' or null for current month
     * @return array
     */
    public function findByUserId($userId, $month = null)
    {
        if ($month === null) {
            $month = date('Y-m');
        }
        $startDate = $month . '-01';
        $endDate = date('Y-m-t', strtotime($startDate));

        $stmt = $this->pdo->prepare('
            SELECT id, user_id, schedule_date
            FROM schedules
            WHERE user_id = :uid AND schedule_date BETWEEN :start AND :end
            ORDER BY schedule_date ASC
        ');
        $stmt->execute(['uid' => (int)$userId, 'start' => $startDate, 'end' => $endDate]);
        $rows = $stmt->fetchAll();
        return $rows ?: [];
    }

    /**
     * Get today's schedule
     * @return array|null
     */
    public function findByDate($date)
    {
        $stmt = $this->pdo->prepare('
            SELECT s.id, s.user_id, s.schedule_date, u.name AS user_name, u.username, u.blok
            FROM schedules s
            LEFT JOIN users u ON s.user_id = u.id
            WHERE s.schedule_date = :d
            LIMIT 1
        ');
        $stmt->execute(['d' => $date]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function find($id)
    {
        $stmt = $this->pdo->prepare('SELECT id, user_id, schedule_date FROM schedules WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => (int)$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create($userId, $scheduleDate)
    {
        $stmt = $this->pdo->prepare('INSERT INTO schedules (user_id, schedule_date) VALUES (:uid, :d)');
        $stmt->execute([
            'uid' => (int)$userId,
            'd' => $scheduleDate,
        ]);
    }

    public function update($id, $userId, $scheduleDate)
    {
        $stmt = $this->pdo->prepare('UPDATE schedules SET user_id = :uid, schedule_date = :d WHERE id = :id');
        $stmt->execute([
            'id' => (int)$id,
            'uid' => (int)$userId,
            'd' => $scheduleDate,
        ]);
    }

    public function delete($id)
    {
        $stmt = $this->pdo->prepare('DELETE FROM schedules WHERE id = :id');
        $stmt->execute(['id' => (int)$id]);
    }

    /**
     * Delete all schedules for a specific month
     * @param string $month Format: 'YYYY-MM'
     */
    public function deleteByMonth($month)
    {
        $startDate = $month . '-01';
        $endDate = date('Y-m-t', strtotime($startDate));

        $stmt = $this->pdo->prepare('DELETE FROM schedules WHERE schedule_date BETWEEN :start AND :end');
        $stmt->execute(['start' => $startDate, 'end' => $endDate]);
    }

    /**
     * Generate schedules for a month - distribute dates among users
     * Ensures that users from the same blok are not scheduled consecutively
     * @param string $month Format: 'YYYY-MM'
     * @param array $users Array of user data with 'id' and 'blok'
     * @return int Number of schedules created
     */
    public function generateForMonth($month, array $users)
    {
        if (empty($users)) {
            return 0;
        }

        // Delete existing schedules for this month
        $this->deleteByMonth($month);

        $startDate = $month . '-01';
        $daysInMonth = (int)date('t', strtotime($startDate));
        $created = 0;

        // Group users by blok
        $blokGroups = [];
        foreach ($users as $user) {
            $blok = isset($user['blok']) && $user['blok'] ? $user['blok'] : 'X';
            if (!isset($blokGroups[$blok])) {
                $blokGroups[$blok] = [];
            }
            $blokGroups[$blok][] = $user;
        }

        // Shuffle users within each blok
        foreach ($blokGroups as $blok => $group) {
            shuffle($blokGroups[$blok]);
        }

        // Get blok names and shuffle them
        $blokNames = array_keys($blokGroups);
        shuffle($blokNames);

        // Create schedule ensuring consecutive days have different bloks
        $stmt = $this->pdo->prepare('INSERT INTO schedules (user_id, schedule_date) VALUES (:uid, :d)');
        
        $lastBlok = null;
        $blokIndex = 0;
        $blokPointers = []; // Track which user to pick next from each blok
        foreach ($blokNames as $blok) {
            $blokPointers[$blok] = 0;
        }

        for ($day = 1; $day <= $daysInMonth; $day++) {
            $date = $month . '-' . str_pad($day, 2, '0', STR_PAD_LEFT);
            
            // Find a blok different from last one
            $attempts = 0;
            $maxAttempts = count($blokNames);
            $currentBlok = $blokNames[$blokIndex % count($blokNames)];
            
            // Try to find different blok (only if more than 1 blok exists)
            while ($currentBlok === $lastBlok && $attempts < $maxAttempts && count($blokNames) > 1) {
                $blokIndex++;
                $currentBlok = $blokNames[$blokIndex % count($blokNames)];
                $attempts++;
            }
            
            // Get next user from this blok
            $pointer = $blokPointers[$currentBlok];
            $user = $blokGroups[$currentBlok][$pointer % count($blokGroups[$currentBlok])];
            $blokPointers[$currentBlok]++;
            
            $stmt->execute(['uid' => $user['id'], 'd' => $date]);
            $created++;
            
            $lastBlok = $currentBlok;
            $blokIndex++;
        }

        return $created;
    }
}
