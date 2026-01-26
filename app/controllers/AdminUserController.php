<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Core\Flash;
use App\Models\UserModel;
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

        $items = [];
        if ($this->pdo) {
            try {
                $items = (new UserModel($this->pdo))->all();
            } catch (\Exception $e) {
                error_log('Admin users index DB error: ' . $e->getMessage());
                Flash::set('error', 'Gagal memuat data user.');
                $items = [];
            }
        }

        $this->view('admin/users/index', [
            'items' => $items,
            'csrf' => Csrf::token(),
        ]);
    }

    public function createForm()
    {
        Auth::requireRole('admin');
        $this->view('admin/users/create', [
            'csrf' => Csrf::token(),
        ]);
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

        $username = isset($_POST['username']) ? trim((string)$_POST['username']) : '';
        $name = isset($_POST['name']) ? trim((string)$_POST['name']) : '';
        $blok = isset($_POST['blok']) ? trim((string)$_POST['blok']) : '';
        $phone = isset($_POST['phone']) ? trim((string)$_POST['phone']) : '';
        $role = isset($_POST['role']) ? trim((string)$_POST['role']) : 'user';
        $password = isset($_POST['password']) ? (string)$_POST['password'] : '';

        if ($username === '' || $password === '') {
            Flash::set('error', 'Username dan password wajib diisi.');
            $this->redirect('/admin/users/create');
        }

        if (strlen($password) < 6) {
            Flash::set('error', 'Password minimal 6 karakter.');
            $this->redirect('/admin/users/create');
        }

        // Validate role
        $allowedRoles = ['admin', 'user'];
        if (!in_array($role, $allowedRoles)) {
            $role = 'user';
        }

        try {
            $model = new UserModel($this->pdo);

            if ($model->usernameExists($username)) {
                Flash::set('error', 'Username sudah digunakan.');
                $this->redirect('/admin/users/create');
            }

            $model->create($username, $name, $blok, $phone, $role, $password);
            Flash::set('success', 'User berhasil ditambahkan.');
        } catch (\Exception $e) {
            error_log('Create user error: ' . $e->getMessage());
            Flash::set('error', 'Gagal menambah user.');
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

        $this->view('admin/users/edit', [
            'item' => $item,
            'csrf' => Csrf::token(),
        ]);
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
        $username = isset($_POST['username']) ? trim((string)$_POST['username']) : '';
        $name = isset($_POST['name']) ? trim((string)$_POST['name']) : '';
        $blok = isset($_POST['blok']) ? trim((string)$_POST['blok']) : '';
        $phone = isset($_POST['phone']) ? trim((string)$_POST['phone']) : '';
        $phone = isset($_POST['phone']) ? trim((string)$_POST['phone']) : '';
        $role = isset($_POST['role']) ? trim((string)$_POST['role']) : 'user';
        $password = isset($_POST['password']) ? (string)$_POST['password'] : '';

        if ($id <= 0 || $username === '') {
            Flash::set('error', 'Data tidak lengkap.');
            $this->redirect('/admin/users');
        }

        // Validate password if provided
        if ($password !== '' && strlen($password) < 6) {
            Flash::set('error', 'Password minimal 6 karakter.');
            $this->redirect('/admin/users/edit?id=' . $id);
        }

        // Validate role
        $allowedRoles = ['admin', 'user'];
        if (!in_array($role, $allowedRoles)) {
            $role = 'user';
        }

        try {
            $model = new UserModel($this->pdo);

            if ($model->usernameExists($username, $id)) {
                Flash::set('error', 'Username sudah digunakan.');
                $this->redirect('/admin/users/edit?id=' . $id);
            }

            $model->update($id, $username, $name, $blok, $phone, $role, $password !== '' ? $password : null);
            Flash::set('success', 'User berhasil diupdate.');
        } catch (\Exception $e) {
            error_log('Update user error: ' . $e->getMessage());
            Flash::set('error', 'Gagal update user.');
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
