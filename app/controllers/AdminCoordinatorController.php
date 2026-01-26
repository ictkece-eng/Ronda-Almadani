<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Core\Flash;
use App\Models\CoordinatorModel;
use PDO;

final class AdminCoordinatorController extends Controller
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
            $items = (new CoordinatorModel($this->pdo))->all();
        }

        $this->view('admin/coordinators/index', [
            'items' => $items,
            'csrf' => Csrf::token(),
        ]);
    }

    public function createForm()
    {
        Auth::requireRole('admin');
        $this->view('admin/coordinators/create', [
            'csrf' => Csrf::token(),
        ]);
    }

    public function create()
    {
        Auth::requireRole('admin');

        if (!Csrf::verify(isset($_POST['_csrf']) ? $_POST['_csrf'] : null)) {
            Flash::set('error', 'CSRF tidak valid.');
            $this->redirect('/admin/coordinators');
        }

        if (!$this->pdo) {
            Flash::set('error', 'Database belum dikonfigurasi.');
            $this->redirect('/admin/coordinators');
        }

        $name = isset($_POST['name']) ? trim((string)$_POST['name']) : '';
        $phone = isset($_POST['phone']) ? trim((string)$_POST['phone']) : '';
        $area = isset($_POST['area']) ? trim((string)$_POST['area']) : '';

        if ($name === '') {
            Flash::set('error', 'Nama wajib diisi.');
            $this->redirect('/admin/coordinators/create');
        }

        (new CoordinatorModel($this->pdo))->create($name, $phone, $area);
        Flash::set('success', 'Koordinator berhasil ditambahkan.');
        $this->redirect('/admin/coordinators');
    }

    public function editForm()
    {
        Auth::requireRole('admin');

        if (!$this->pdo) {
            Flash::set('error', 'Database belum dikonfigurasi.');
            $this->redirect('/admin/coordinators');
        }

        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $item = (new CoordinatorModel($this->pdo))->find($id);
        if (!$item) {
            Flash::set('error', 'Data tidak ditemukan.');
            $this->redirect('/admin/coordinators');
        }

        $this->view('admin/coordinators/edit', [
            'item' => $item,
            'csrf' => Csrf::token(),
        ]);
    }

    public function update()
    {
        Auth::requireRole('admin');

        if (!Csrf::verify(isset($_POST['_csrf']) ? $_POST['_csrf'] : null)) {
            Flash::set('error', 'CSRF tidak valid.');
            $this->redirect('/admin/coordinators');
        }

        if (!$this->pdo) {
            Flash::set('error', 'Database belum dikonfigurasi.');
            $this->redirect('/admin/coordinators');
        }

        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        $name = isset($_POST['name']) ? trim((string)$_POST['name']) : '';
        $phone = isset($_POST['phone']) ? trim((string)$_POST['phone']) : '';
        $area = isset($_POST['area']) ? trim((string)$_POST['area']) : '';

        if ($id <= 0 || $name === '') {
            Flash::set('error', 'Input tidak valid.');
            $this->redirect('/admin/coordinators');
        }

        (new CoordinatorModel($this->pdo))->update($id, $name, $phone, $area);
        Flash::set('success', 'Koordinator berhasil diupdate.');
        $this->redirect('/admin/coordinators');
    }

    public function delete()
    {
        Auth::requireRole('admin');

        if (!Csrf::verify(isset($_POST['_csrf']) ? $_POST['_csrf'] : null)) {
            Flash::set('error', 'CSRF tidak valid.');
            $this->redirect('/admin/coordinators');
        }

        if (!$this->pdo) {
            Flash::set('error', 'Database belum dikonfigurasi.');
            $this->redirect('/admin/coordinators');
        }

        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        if ($id > 0) {
            (new CoordinatorModel($this->pdo))->delete($id);
            Flash::set('success', 'Koordinator berhasil dihapus.');
        }

        $this->redirect('/admin/coordinators');
    }
}
