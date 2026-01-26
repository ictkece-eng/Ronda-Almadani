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

    public function showUserLogin()
    {
        $this->view('auth/login_user', [
            'csrf' => Csrf::token(),
        ]);
    }

    public function showAdminLogin()
    {
        $this->view('auth/login_admin', [
            'csrf' => Csrf::token(),
        ]);
    }

    public function loginUser()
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
            $ok = Auth::attemptLogin(new UserModel($this->pdo), $username, $password, 'almadani');
        } catch (\Exception $e) {
            error_log('Login user DB error: ' . $e->getMessage());
            $debug = filter_var(Env::get('APP_DEBUG', 'false'), FILTER_VALIDATE_BOOL);

            $dbName = Env::get('DB_NAME', Env::get('DB_DATABASE', ''));
            $dbHost = Env::get('DB_HOST', '');

            $msg = 'Database belum siap. Pastikan tabel sudah dibuat di database yang BENAR.';

            // Detect common causes
            if ($e instanceof \PDOException) {
                $sqlState = (string)$e->getCode();
                if ($sqlState === '42S02') {
                    $msg = 'Database terhubung, tapi tabel belum lengkap (contoh: tabel users tidak ditemukan). Jalankan database/setup.sql atau database/schema.sql + database/seed.sql pada DB yang dipakai app.';
                } elseif ($sqlState === '1045') {
                    $msg = 'Akses database ditolak (username/password salah). Cek DB_USER/DB_PASS atau DATABASE_URL.';
                }
            }

            if ($dbHost !== '' || $dbName !== '') {
                $msg .= ' (DB: ' . ($dbHost !== '' ? $dbHost : '-') . ' / ' . ($dbName !== '' ? $dbName : '-') . ')';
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

        Flash::set('success', 'Berhasil login.');
        $this->redirect('/');
    }

    public function loginAdmin()
    {
        if (!Csrf::verify(isset($_POST['_csrf']) ? $_POST['_csrf'] : null)) {
            Flash::set('error', 'CSRF tidak valid.');
            $this->redirect('/admin/login');
        }

        if (!$this->pdo) {
            Flash::set('error', 'Database belum dikonfigurasi.');
            $this->redirect('/admin/login');
        }

        $username = isset($_POST['username']) ? trim((string)$_POST['username']) : '';
        $password = isset($_POST['password']) ? (string)$_POST['password'] : '';

        if ($username === '' || $password === '') {
            Flash::set('error', 'Username dan password wajib diisi.');
            $this->redirect('/admin/login');
        }

        try {
            $ok = Auth::attemptLogin(new UserModel($this->pdo), $username, $password, 'admin');
        } catch (\Exception $e) {
            error_log('Login admin DB error: ' . $e->getMessage());
            $debug = filter_var(Env::get('APP_DEBUG', 'false'), FILTER_VALIDATE_BOOL);

            $dbName = Env::get('DB_NAME', Env::get('DB_DATABASE', ''));
            $dbHost = Env::get('DB_HOST', '');

            $msg = 'Database belum siap. Pastikan tabel sudah dibuat di database yang BENAR.';

            if ($e instanceof \PDOException) {
                $sqlState = (string)$e->getCode();
                if ($sqlState === '42S02') {
                    $msg = 'Database terhubung, tapi tabel belum lengkap (contoh: tabel users tidak ditemukan). Jalankan database/setup.sql atau database/schema.sql + database/seed.sql pada DB yang dipakai app.';
                } elseif ($sqlState === '1045') {
                    $msg = 'Akses database ditolak (username/password salah). Cek DB_USER/DB_PASS atau DATABASE_URL.';
                }
            }

            if ($dbHost !== '' || $dbName !== '') {
                $msg .= ' (DB: ' . ($dbHost !== '' ? $dbHost : '-') . ' / ' . ($dbName !== '' ? $dbName : '-') . ')';
            }

            if ($debug) {
                $msg .= ' (' . $e->getMessage() . ')';
            }

            Flash::set('error', $msg);
            $this->redirect('/admin/login');
        }
        if (!$ok) {
            Flash::set('error', 'Login admin gagal.');
            $this->redirect('/admin/login');
        }

        Flash::set('success', 'Selamat datang admin.');
        $this->redirect('/admin');
    }

    public function logout()
    {
        Auth::logout();
        Flash::set('success', 'Logout berhasil.');
        $this->redirect('/');
    }
}
