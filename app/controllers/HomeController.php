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
        // Wajib login untuk lihat jadwal
        if (!Auth::check()) {
            $this->redirect('/login');
        }

        $schedules = array();
        $coordinators = array();
        $todaySchedule = null;
        $dbError = null;
        $user = Auth::user();
        $isAdmin = Auth::role() === 'admin';
        $month = isset($_GET['month']) ? $_GET['month'] : date('Y-m');

        // Validate month format
        if (!preg_match('/^\d{4}-\d{2}$/', $month)) {
            $month = date('Y-m');
        }

        if ($this->pdo) {
            try {
                $scheduleModel = new ScheduleModel($this->pdo);
                
                // Admin bisa lihat semua, user hanya jadwalnya sendiri
                if ($isAdmin) {
                    $schedules = $scheduleModel->all($month);
                } else {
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
