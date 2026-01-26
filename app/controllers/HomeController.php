<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\CoordinatorModel;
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

        $schedules = [];
        $coordinators = [];
        $dbError = null;
        $user = Auth::user();
        $isAdmin = Auth::role() === 'admin';

        if ($this->pdo) {
            try {
                $scheduleModel = new ScheduleModel($this->pdo);
                
                // Admin bisa lihat semua, user hanya jadwalnya sendiri
                if ($isAdmin) {
                    $schedules = $scheduleModel->all();
                } else {
                    $userId = isset($user['id']) ? (int)$user['id'] : 0;
                    $schedules = $scheduleModel->findByUserId($userId);
                }
                
                $coordinators = (new CoordinatorModel($this->pdo))->all();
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
            'dbError' => $dbError,
            'user' => $user,
            'isAdmin' => $isAdmin,
        ]);
    }
}
