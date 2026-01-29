<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Core\Env;
use App\Core\Flash;
use App\Models\UserModel;
use PDO;

final class AuthController extends Controller
{
    /** @var PDO|null */
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Show unified login page
     */
    public function showLogin()
    {
        // If already logged in, redirect to appropriate page
        if (Auth::check()) {
            $role = Auth::role();
            if ($role === 'admin') {
                $this->redirect('/admin');
            } else {
                $this->redirect('/');
            }
            return;
        }
        
        $this->view('auth/login', [
            'csrf' => Csrf::token(),
        ]);
    }

    /**
     * Handle unified login (auto-detect role from database)
     */
    public function login()
    {
        if (!Csrf::verify(isset($_POST['_csrf']) ? $_POST['_csrf'] : null)) {
            Flash::set('error', 'CSRF tidak valid.');
            $this->redirect('/login');
        }

        if (!$this->pdo) {
            Flash::set('error', 'Database belum dikonfigurasi.');
            $this->redirect('/login');
        }

        $username = isset($_POST['username']) ? trim((string)$_POST['username']) : '';
        $password = isset($_POST['password']) ? (string)$_POST['password'] : '';

        if ($username === '' || $password === '') {
            Flash::set('error', 'Username dan password wajib diisi.');
            $this->redirect('/login');
        }

        try {
            // Login tanpa cek role dulu (biarkan sistem deteksi dari DB)
            $ok = Auth::attemptLogin(new UserModel($this->pdo), $username, $password, null);
        } catch (\Exception $e) {
            error_log('Login DB error: ' . $e->getMessage());
            $debug = filter_var(Env::get('APP_DEBUG', 'false'), FILTER_VALIDATE_BOOL);

            $dbName = Env::get('DB_NAME', Env::get('DB_DATABASE', ''));
            $dbHost = Env::get('DB_HOST', '');

            $msg = 'Database belum siap. Pastikan tabel sudah dibuat.';

            if ($e instanceof \PDOException) {
                $sqlState = (string)$e->getCode();
                if ($sqlState === '42S02') {
                    $msg = 'Tabel users tidak ditemukan. Jalankan database/setup.sql di TiDB.';
                } elseif ($sqlState === '1045') {
                    $msg = 'Akses database ditolak. Cek DB_USER/DB_PASS.';
                }
            }

            if ($debug) {
                $msg .= ' (' . $e->getMessage() . ')';
            }

            Flash::set('error', $msg);
            $this->redirect('/login');
        }

        if (!$ok) {
            Flash::set('error', 'Login gagal. Cek username/password.');
            $this->redirect('/login');
        }

        // Redirect berdasarkan role
        $role = Auth::role();
        if ($role === 'admin') {
            Flash::set('success', 'Selamat datang, Admin!');
            $this->redirect('/admin');
        } else {
            Flash::set('success', 'Berhasil login.');
            $this->redirect('/');
        }
    }

    /**
     * Legacy: redirect old routes to unified login
     */
    public function showUserLogin()
    {
        $this->redirect('/login');
    }

    public function showAdminLogin()
    {
        $this->redirect('/login');
    }

    public function loginUser()
    {
        $this->login();
    }

    public function loginAdmin()
    {
        $this->login();
    }

    public function logout()
    {
        Auth::logout();
        Flash::set('success', 'Logout berhasil.');
        $this->redirect('/');
    }
}
