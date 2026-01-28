<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Core\Flash;
use App\Models\UserModel;
use App\Models\CoordinatorModel;
use PDO;

final class AdminUserController extends Controller
{
    /** @var PDO|null */
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function index()
    {
        Auth::requireRole('admin');

        $items = array();
        if ($this->pdo) {
            try {
                $items = (new UserModel($this->pdo))->all();
            } catch (\Exception $e) {
                error_log('Admin users index DB error: ' . $e->getMessage());
                Flash::set('error', 'Gagal memuat data user.');
                $items = array();
            }
        }

        $this->view('admin/users/index', array(
            'items' => $items,
            'csrf' => Csrf::token(),
        ));
    }

    public function createForm()
    {
        Auth::requireRole('admin');
        $this->view('admin/users/create', array(
            'csrf' => Csrf::token(),
        ));
    }

    public function create()
    {
        Auth::requireRole('admin');

        if (!Csrf::verify(isset($_POST['_csrf']) ? $_POST['_csrf'] : null)) {
            Flash::set('error', 'CSRF tidak valid.');
            $this->redirect('/admin/users');
        }

        if (!$this->pdo) {
            Flash::set('error', 'Database tidak tersedia.');
            $this->redirect('/admin/users');
        }

        $userType = isset($_POST['user_type']) ? trim((string)$_POST['user_type']) : 'user';
        $name = isset($_POST['name']) ? trim((string)$_POST['name']) : '';
        $blok = isset($_POST['blok']) ? trim((string)$_POST['blok']) : '';
        $phone = isset($_POST['phone']) ? trim((string)$_POST['phone']) : '';
        $area = isset($_POST['area']) ? trim((string)$_POST['area']) : '';

        if ($name === '') {
            Flash::set('error', 'Nama wajib diisi.');
            $this->redirect('/admin/users/create');
        }

        // Handle based on user type
        if ($userType === 'coordinator') {
            // Create coordinator
            try {
                (new CoordinatorModel($this->pdo))->create($name, $phone, $area);
                Flash::set('success', 'Koordinator "' . $name . '" berhasil ditambahkan.');
            } catch (\Exception $e) {
                error_log('Create coordinator error: ' . $e->getMessage());
                Flash::set('error', 'Gagal menambah koordinator.');
            }
        } else {
            // Create user (warga)
            if ($blok === '' || $phone === '') {
                Flash::set('error', 'Blok dan No HP wajib diisi untuk Warga.');
                $this->redirect('/admin/users/create');
            }
            
            $role = 'user';
            $password = 'password';

            // Auto-generate username from name
            $username = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $name));
            if ($username === '') {
                $username = 'user';
            }

            try {
                $model = new UserModel($this->pdo);

                // Make username unique by adding number if exists
                $baseUsername = $username;
                $counter = 1;
                while ($model->usernameExists($username)) {
                    $username = $baseUsername . $counter;
                    $counter++;
                }

                $model->create($username, $name, $blok, $phone, $role, $password);
                Flash::set('success', 'Warga berhasil ditambahkan. Username: ' . $username);
            } catch (\Exception $e) {
                error_log('Create user error: ' . $e->getMessage());
                Flash::set('error', 'Gagal menambah warga.');
            }
        }

        $this->redirect('/admin/users');
    }

    public function editForm()
    {
        Auth::requireRole('admin');

        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $item = null;

        if ($this->pdo && $id > 0) {
            try {
                $item = (new UserModel($this->pdo))->findById($id);
            } catch (\Exception $e) {
                error_log('Edit user form error: ' . $e->getMessage());
            }
        }

        if (!$item) {
            Flash::set('error', 'User tidak ditemukan.');
            $this->redirect('/admin/users');
        }

        $this->view('admin/users/edit', array(
            'item' => $item,
            'csrf' => Csrf::token(),
        ));
    }

    public function update()
    {
        Auth::requireRole('admin');

        if (!Csrf::verify(isset($_POST['_csrf']) ? $_POST['_csrf'] : null)) {
            Flash::set('error', 'CSRF tidak valid.');
            $this->redirect('/admin/users');
        }

        if (!$this->pdo) {
            Flash::set('error', 'Database tidak tersedia.');
            $this->redirect('/admin/users');
        }

        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        $name = isset($_POST['name']) ? trim((string)$_POST['name']) : '';
        $blok = isset($_POST['blok']) ? trim((string)$_POST['blok']) : '';
        $phone = isset($_POST['phone']) ? trim((string)$_POST['phone']) : '';

        if ($id <= 0 || $name === '' || $blok === '' || $phone === '') {
            Flash::set('error', 'Nama, Blok, dan No HP wajib diisi.');
            $this->redirect('/admin/users');
        }

        try {
            $model = new UserModel($this->pdo);
            $model->updateSimple($id, $name, $blok, $phone);
            Flash::set('success', 'Warga berhasil diupdate.');
        } catch (\Exception $e) {
            error_log('Update user error: ' . $e->getMessage());
            Flash::set('error', 'Gagal update warga.');
        }

        $this->redirect('/admin/users');
    }

    public function delete()
    {
        Auth::requireRole('admin');

        if (!Csrf::verify(isset($_POST['_csrf']) ? $_POST['_csrf'] : null)) {
            Flash::set('error', 'CSRF tidak valid.');
            $this->redirect('/admin/users');
        }

        if (!$this->pdo) {
            Flash::set('error', 'Database tidak tersedia.');
            $this->redirect('/admin/users');
        }

        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

        // Prevent deleting own account
        $currentUser = Auth::user();
        if ($currentUser && isset($currentUser['id']) && (int)$currentUser['id'] === $id) {
            Flash::set('error', 'Tidak bisa menghapus akun sendiri.');
            $this->redirect('/admin/users');
        }

        if ($id <= 0) {
            Flash::set('error', 'ID tidak valid.');
            $this->redirect('/admin/users');
        }

        try {
            (new UserModel($this->pdo))->delete($id);
            Flash::set('success', 'User berhasil dihapus.');
        } catch (\Exception $e) {
            error_log('Delete user error: ' . $e->getMessage());
            Flash::set('error', 'Gagal menghapus user.');
        }

        $this->redirect('/admin/users');
    }
}
