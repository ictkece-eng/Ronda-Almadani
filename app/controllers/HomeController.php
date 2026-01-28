<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\UserModel;
use App\Models\ScheduleModel;
use PDO;
use Exception;

final class HomeController extends Controller
{
    /** @var PDO|null */
    private $pdo;

    /** @var array */
    private $config;

    public function __construct($pdo, array $config)
    {
        $this->pdo = $pdo;
        $this->config = $config;
    }

    public function index()
    {
        // Jadwal bisa dilihat tanpa login (public)
        $schedules = array();
        $coordinators = array();
        $todaySchedule = null;
        $dbError = null;
        $user = Auth::user();
        $isLoggedIn = Auth::check();
        $isAdmin = Auth::role() === 'admin';
        $month = isset($_GET['month']) ? $_GET['month'] : date('Y-m');

        // Validate month format
        if (!preg_match('/^\d{4}-\d{2}$/', $month)) {
            $month = date('Y-m');
        }

        if ($this->pdo) {
            try {
                $scheduleModel = new ScheduleModel($this->pdo);
                
                // Tampilkan semua jadwal untuk semua pengunjung
                // Admin dan guest lihat semua, user biasa lihat jadwalnya sendiri
                if (!$isLoggedIn || $isAdmin) {
                    // Guest atau Admin: lihat semua jadwal
                    $schedules = $scheduleModel->all($month);
                } else {
                    // User biasa: lihat jadwal sendiri saja
                    $userId = isset($user['id']) ? (int)$user['id'] : 0;
                    $schedules = $scheduleModel->findByUserId($userId, $month);
                }

                // Get today's schedule (for any user)
                $todaySchedule = $scheduleModel->findByDate(date('Y-m-d'));
                
                // Get coordinators from users table (users with role 'coordinator')
                $coordinators = (new UserModel($this->pdo))->allCoordinators();
            } catch (Exception $e) {
                $dbError = $e->getMessage();
            }
        } else {
            if (isset($this->config['_db_error']) && (string)$this->config['_db_error'] !== '') {
                $dbError = (string)$this->config['_db_error'];
            } else {
                $dbError = 'Database belum dikonfigurasi.';
            }
        }

        $this->view('home', [
            'appName' => isset($this->config['app']['name']) ? $this->config['app']['name'] : 'Ronda Almadani',
            'schedules' => $schedules,
            'coordinators' => $coordinators,
            'todaySchedule' => $todaySchedule,
            'dbError' => $dbError,
            'user' => $user,
            'isAdmin' => $isAdmin,
            'isCoordinator' => Auth::role() === 'coordinator',
            'month' => $month,
        ]);
    }
}
