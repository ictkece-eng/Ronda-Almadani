<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Core\Flash;
use App\Models\ScheduleModel;
use PDO;

final class AdminScheduleController extends Controller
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
                $items = (new ScheduleModel($this->pdo))->all();
            } catch (\Exception $e) {
                error_log('Admin schedules index DB error: ' . $e->getMessage());
                Flash::set('error', 'Database belum siap. Pastikan sudah menjalankan database/schema.sql dan database/seed.sql.');
                $items = [];
            }
        }

        $this->view('admin/schedules/index', [
            'items' => $items,
            'csrf' => Csrf::token(),
        ]);
    }

    public function createForm()
    {
        Auth::requireRole('admin');
        $this->view('admin/schedules/create', [
            'csrf' => Csrf::token(),
        ]);
    }

    public function create()
    {
        Auth::requireRole('admin');

        if (!Csrf::verify(isset($_POST['_csrf']) ? $_POST['_csrf'] : null)) {
            Flash::set('error', 'CSRF tidak valid.');
            $this->redirect('/admin/schedules');
        }

        if (!$this->pdo) {
            Flash::set('error', 'Database belum dikonfigurasi.');
            $this->redirect('/admin/schedules');
        }

        $day = isset($_POST['day_name']) ? trim((string)$_POST['day_name']) : '';
        $start = isset($_POST['start_time']) ? trim((string)$_POST['start_time']) : '';
        $end = isset($_POST['end_time']) ? trim((string)$_POST['end_time']) : '';
        $notes = isset($_POST['notes']) ? trim((string)$_POST['notes']) : '';
        $sort = isset($_POST['sort_order']) ? (int)$_POST['sort_order'] : 0;

        if ($day === '' || $start === '' || $end === '') {
            Flash::set('error', 'Hari, jam mulai, jam selesai wajib diisi.');
            $this->redirect('/admin/schedules/create');
        }

        try {
            (new ScheduleModel($this->pdo))->create($sort, $day, $start, $end, $notes);
        } catch (\Exception $e) {
            error_log('Admin schedules create DB error: ' . $e->getMessage());
            Flash::set('error', 'Gagal menambah jadwal. Pastikan tabel database sudah dibuat (schema.sql).');
            $this->redirect('/admin/schedules');
        }
        Flash::set('success', 'Jadwal berhasil ditambahkan.');
        $this->redirect('/admin/schedules');
    }

    public function editForm()
    {
        Auth::requireRole('admin');

        if (!$this->pdo) {
            Flash::set('error', 'Database belum dikonfigurasi.');
            $this->redirect('/admin/schedules');
        }

        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        try {
            $item = (new ScheduleModel($this->pdo))->find($id);
        } catch (\Exception $e) {
            error_log('Admin schedules editForm DB error: ' . $e->getMessage());
            Flash::set('error', 'Database belum siap. Pastikan sudah menjalankan database/schema.sql dan database/seed.sql.');
            $this->redirect('/admin/schedules');
        }
        if (!$item) {
            Flash::set('error', 'Data tidak ditemukan.');
            $this->redirect('/admin/schedules');
        }

        $this->view('admin/schedules/edit', [
            'item' => $item,
            'csrf' => Csrf::token(),
        ]);
    }

    public function update()
    {
        Auth::requireRole('admin');

        if (!Csrf::verify(isset($_POST['_csrf']) ? $_POST['_csrf'] : null)) {
            Flash::set('error', 'CSRF tidak valid.');
            $this->redirect('/admin/schedules');
        }

        if (!$this->pdo) {
            Flash::set('error', 'Database belum dikonfigurasi.');
            $this->redirect('/admin/schedules');
        }

        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        $day = isset($_POST['day_name']) ? trim((string)$_POST['day_name']) : '';
        $start = isset($_POST['start_time']) ? trim((string)$_POST['start_time']) : '';
        $end = isset($_POST['end_time']) ? trim((string)$_POST['end_time']) : '';
        $notes = isset($_POST['notes']) ? trim((string)$_POST['notes']) : '';
        $sort = isset($_POST['sort_order']) ? (int)$_POST['sort_order'] : 0;

        if ($id <= 0 || $day === '' || $start === '' || $end === '') {
            Flash::set('error', 'Input tidak valid.');
            $this->redirect('/admin/schedules');
        }

        try {
            (new ScheduleModel($this->pdo))->update($id, $sort, $day, $start, $end, $notes);
        } catch (\Exception $e) {
            error_log('Admin schedules update DB error: ' . $e->getMessage());
            Flash::set('error', 'Gagal mengupdate jadwal. Pastikan tabel database sudah dibuat (schema.sql).');
            $this->redirect('/admin/schedules');
        }
        Flash::set('success', 'Jadwal berhasil diupdate.');
        $this->redirect('/admin/schedules');
    }

    public function delete()
    {
        Auth::requireRole('admin');

        if (!Csrf::verify(isset($_POST['_csrf']) ? $_POST['_csrf'] : null)) {
            Flash::set('error', 'CSRF tidak valid.');
            $this->redirect('/admin/schedules');
        }

        if (!$this->pdo) {
            Flash::set('error', 'Database belum dikonfigurasi.');
            $this->redirect('/admin/schedules');
        }

        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        if ($id > 0) {
            try {
                (new ScheduleModel($this->pdo))->delete($id);
                Flash::set('success', 'Jadwal berhasil dihapus.');
            } catch (\Exception $e) {
                error_log('Admin schedules delete DB error: ' . $e->getMessage());
                Flash::set('error', 'Gagal menghapus jadwal. Pastikan tabel database sudah dibuat (schema.sql).');
            }
        }

        $this->redirect('/admin/schedules');
    }
}
