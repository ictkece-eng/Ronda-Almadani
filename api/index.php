<?php

// Vercel entrypoint. This file is used by serverless routing.

require_once __DIR__ . '/../config/bootstrap.php';

$config = require __DIR__ . '/../config/config.php';

// On Vercel, BASE_URL is always empty (root level deployment)
// The /api/index.php serverless function handles all routes from '/'
define('BASE_URL', '');

require_once __DIR__ . '/../app/models/UserModel.php';
require_once __DIR__ . '/../app/models/ScheduleModel.php';
require_once __DIR__ . '/../app/models/CoordinatorModel.php';

require_once __DIR__ . '/../app/controllers/HomeController.php';
require_once __DIR__ . '/../app/controllers/AuthController.php';
require_once __DIR__ . '/../app/controllers/AdminController.php';
require_once __DIR__ . '/../app/controllers/AdminScheduleController.php';
require_once __DIR__ . '/../app/controllers/AdminCoordinatorController.php';
require_once __DIR__ . '/../app/controllers/AdminUserController.php';

use App\Core\Database;
use App\Core\Router;
use App\Controllers\HomeController;
use App\Controllers\AuthController;
use App\Controllers\AdminController;
use App\Controllers\AdminScheduleController;
use App\Controllers\AdminCoordinatorController;
use App\Controllers\AdminUserController;

$pdo = null;
$pdoError = '';
try {
    $pdo = Database::pdo($config['db']);
} catch (Exception $e) {
    $pdo = null;
    $pdoError = $e->getMessage();
}

if ($pdoError !== '') {
    $config['_db_error'] = $pdoError;
}

$router = new Router();

$home = new HomeController($pdo, $config);
$auth = new AuthController($pdo);
$admin = new AdminController();
$adminSchedules = new AdminScheduleController($pdo);
$adminCoordinators = new AdminCoordinatorController($pdo);
$adminUsers = new AdminUserController($pdo);

$router->get('/', function () use ($home) { $home->index(); });

// Unified login (single page for both admin & almadani)
$router->get('/login', function () use ($auth) { $auth->showLogin(); });
$router->post('/login', function () use ($auth) { $auth->login(); });

// Legacy routes -> redirect to unified login
$router->get('/admin/login', function () use ($auth) { $auth->showLogin(); });
$router->post('/admin/login', function () use ($auth) { $auth->login(); });

$router->get('/admin', function () use ($admin) { $admin->dashboard(); });

// Admin Users CRUD
$router->get('/admin/users', function () use ($adminUsers) { $adminUsers->index(); });
$router->get('/admin/users/create', function () use ($adminUsers) { $adminUsers->createForm(); });
$router->post('/admin/users/create', function () use ($adminUsers) { $adminUsers->create(); });
$router->get('/admin/users/edit', function () use ($adminUsers) { $adminUsers->editForm(); });
$router->post('/admin/users/edit', function () use ($adminUsers) { $adminUsers->update(); });
$router->post('/admin/users/delete', function () use ($adminUsers) { $adminUsers->delete(); });

$router->get('/admin/schedules', function () use ($adminSchedules) { $adminSchedules->index(); });
$router->get('/admin/schedules/create', function () use ($adminSchedules) { $adminSchedules->createForm(); });
$router->post('/admin/schedules/create', function () use ($adminSchedules) { $adminSchedules->create(); });
$router->get('/admin/schedules/edit', function () use ($adminSchedules) { $adminSchedules->editForm(); });
$router->post('/admin/schedules/edit', function () use ($adminSchedules) { $adminSchedules->update(); });
$router->post('/admin/schedules/delete', function () use ($adminSchedules) { $adminSchedules->delete(); });

$router->get('/admin/coordinators', function () use ($adminCoordinators) { $adminCoordinators->index(); });
$router->get('/admin/coordinators/create', function () use ($adminCoordinators) { $adminCoordinators->createForm(); });
$router->post('/admin/coordinators/create', function () use ($adminCoordinators) { $adminCoordinators->create(); });
$router->get('/admin/coordinators/edit', function () use ($adminCoordinators) { $adminCoordinators->editForm(); });
$router->post('/admin/coordinators/edit', function () use ($adminCoordinators) { $adminCoordinators->update(); });
$router->post('/admin/coordinators/delete', function () use ($adminCoordinators) { $adminCoordinators->delete(); });

$router->get('/logout', function () use ($auth) { $auth->logout(); });

// Health check endpoint (useful on Vercel)
$router->get('/health', function () use ($pdo, $config) {
    header('Content-Type: application/json; charset=utf-8');

    $debug = isset($config['app']['debug']) ? (bool)$config['app']['debug'] : false;
    $res = [
        'ok' => true,
        'app' => isset($config['app']['name']) ? (string)$config['app']['name'] : 'app',
        'env' => isset($config['app']['env']) ? (string)$config['app']['env'] : 'unknown',
        'session' => [
            'active' => (session_status() === PHP_SESSION_ACTIVE),
            'name' => session_name(),
        ],
        'db' => [
            'connected' => ($pdo ? true : false),
        ],
        'time' => date('c'),
    ];

    // If DB connected, verify required tables exist in the selected database.
    if ($pdo) {
        try {
            $required = ['users', 'schedules', 'coordinators', 'sessions'];
            $missing = [];
            foreach ($required as $t) {
                $stmt = $pdo->query("SELECT 1 FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = '" . addslashes($t) . "' LIMIT 1");
                $row = $stmt ? $stmt->fetch(\PDO::FETCH_ASSOC) : false;
                if (!$row) {
                    $missing[] = $t;
                }
            }
            if (count($missing) > 0) {
                $res['ok'] = false;
                $res['db']['missing_tables'] = $missing;
            }
        } catch (\Exception $e) {
            $res['ok'] = false;
            $res['db']['table_check_error'] = 'failed';
            if ($debug) {
                $res['db']['table_check_error_detail'] = $e->getMessage();
            }
        }
    }

    if ($debug && isset($config['_db_error']) && (string)$config['_db_error'] !== '') {
        $res['db']['error'] = (string)$config['_db_error'];
    }

    echo json_encode($res);
});

$method = isset($_SERVER['REQUEST_METHOD']) ? $_SERVER['REQUEST_METHOD'] : 'GET';
$requestUri = isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '/';
$uriPath = parse_url($requestUri, PHP_URL_PATH);
if (!$uriPath) {
    $uriPath = '/';
}

// When deployed with Vercel rewrite, uriPath comes as real path from root.
$router->dispatch($method, $uriPath, $baseUrl);
