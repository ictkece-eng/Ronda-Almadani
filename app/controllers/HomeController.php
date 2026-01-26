<?php

namespace App\Controllers;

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
        $schedules = [];
        $coordinators = [];
        $dbError = null;

        if ($this->pdo) {
            try {
                $schedules = (new ScheduleModel($this->pdo))->all();
                $coordinators = (new CoordinatorModel($this->pdo))->all();
            } catch (Exception $e) {
                $dbError = $e->getMessage();
            }
        } else {
            if (isset($this->config['_db_error']) && (string)$this->config['_db_error'] !== '') {
                $dbError = (string)$this->config['_db_error'];
            } else {
                $dbError = 'Database belum dikonfigurasi. Set DATABASE_URL atau DB_HOST/DB_PORT/DB_NAME/DB_USER/DB_PASS. (Local: isi di .env, Vercel: Project Settings → Environment Variables)';
            }
        }

        $this->view('home', [
            'appName' => isset($this->config['app']['name']) ? $this->config['app']['name'] : 'Ronda Almadani',
            'schedules' => $schedules,
            'coordinators' => $coordinators,
            'dbError' => $dbError,
        ]);
    }
}
