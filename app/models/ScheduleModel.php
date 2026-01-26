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
        $stmt->execute(array('start' => $startDate, 'end' => $endDate));
        $rows = $stmt->fetchAll();
        return $rows ? $rows : array();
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
        $stmt->execute(array('uid' => (int)$userId, 'start' => $startDate, 'end' => $endDate));
        $rows = $stmt->fetchAll();
        return $rows ? $rows : array();
    }

    /**
     * Get schedules for a specific date (multiple users per day)
     * @return array
     */
    public function findByDate($date)
    {
        $stmt = $this->pdo->prepare('
            SELECT s.id, s.user_id, s.schedule_date, u.name AS user_name, u.username, u.blok
            FROM schedules s
            LEFT JOIN users u ON s.user_id = u.id
            WHERE s.schedule_date = :d
            ORDER BY s.id ASC
        ');
        $stmt->execute(array('d' => $date));
        return $stmt->fetchAll();
    }

    public function find($id)
    {
        $stmt = $this->pdo->prepare('SELECT id, user_id, schedule_date FROM schedules WHERE id = :id LIMIT 1');
        $stmt->execute(array('id' => (int)$id));
        $row = $stmt->fetch();
        return $row ? $row : null;
    }

    public function create($userId, $scheduleDate)
    {
        $stmt = $this->pdo->prepare('INSERT INTO schedules (user_id, schedule_date) VALUES (:uid, :d)');
        $stmt->execute(array(
            'uid' => (int)$userId,
            'd' => $scheduleDate,
        ));
    }

    public function update($id, $userId, $scheduleDate)
    {
        $stmt = $this->pdo->prepare('UPDATE schedules SET user_id = :uid, schedule_date = :d WHERE id = :id');
        $stmt->execute(array(
            'id' => (int)$id,
            'uid' => (int)$userId,
            'd' => $scheduleDate,
        ));
    }

    public function delete($id)
    {
        $stmt = $this->pdo->prepare('DELETE FROM schedules WHERE id = :id');
        $stmt->execute(array('id' => (int)$id));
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
        $stmt->execute(array('start' => $startDate, 'end' => $endDate));
    }

    /**
     * Generate schedules for a month - distribute users across days
     * Multiple users per day (2-3), ensuring different bloks each day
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
        $userCount = count($users);
        $created = 0;

        // Calculate users per day distribution
        // Example: 66 users, 30 days = 2.2 per day
        // So we need some days with 2 users, some with 3
        $basePerDay = (int)floor($userCount / $daysInMonth);
        $extraUsers = $userCount % $daysInMonth;
        
        // Minimum 1 user per day
        if ($basePerDay < 1) {
            $basePerDay = 1;
            $extraUsers = 0;
        }

        // Group users by blok
        $blokGroups = array();
        foreach ($users as $user) {
            $blok = isset($user['blok']) && $user['blok'] ? strtoupper(substr($user['blok'], 0, 1)) : 'X';
            if (!isset($blokGroups[$blok])) {
                $blokGroups[$blok] = array();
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

        // Flatten users in interleaved blok order (A, B, C, D, A, B, C, D, ...)
        $sortedUsers = array();
        $maxPerBlok = 0;
        foreach ($blokGroups as $group) {
            if (count($group) > $maxPerBlok) {
                $maxPerBlok = count($group);
            }
        }
        
        for ($i = 0; $i < $maxPerBlok; $i++) {
            foreach ($blokNames as $blok) {
                if (isset($blokGroups[$blok][$i])) {
                    $sortedUsers[] = $blokGroups[$blok][$i];
                }
            }
        }

        // Distribute users across days
        $stmt = $this->pdo->prepare('INSERT INTO schedules (user_id, schedule_date) VALUES (:uid, :d)');
        $userIndex = 0;

        for ($day = 1; $day <= $daysInMonth && $userIndex < $userCount; $day++) {
            $date = $month . '-' . str_pad($day, 2, '0', STR_PAD_LEFT);
            
            // Determine how many users for this day
            $usersToday = $basePerDay;
            if ($extraUsers > 0) {
                $usersToday++;
                $extraUsers--;
            }
            
            // Assign users to this day
            for ($j = 0; $j < $usersToday && $userIndex < $userCount; $j++) {
                $user = $sortedUsers[$userIndex];
                $stmt->execute(array('uid' => $user['id'], 'd' => $date));
                $created++;
                $userIndex++;
            }
        }

        return $created;
    }
}
