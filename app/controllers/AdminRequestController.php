<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Models\ScheduleRequestModel;
use PDO;

/**
 * Controller for admin/koordinator to manage schedule requests
 */
final class AdminRequestController extends Controller
{
    /** @var PDO */
    private $pdo;

    /** @var array */
    private $config;

    public function __construct($pdo, array $config)
    {
        $this->pdo = $pdo;
        $this->config = $config;
    }

    /**
     * List all requests
     */
    public function index()
    {
        if (!Auth::check() || Auth::role() !== 'admin') {
            $this->redirect('/login');
        }

        $status = isset($_GET['status']) ? $_GET['status'] : null;
        $requests = [];
        $pendingCount = 0;

        if ($this->pdo) {
            $model = new ScheduleRequestModel($this->pdo);
            $requests = $model->all($status);
            $pendingCount = $model->countPending();
        }

        $this->render('admin/requests/index', [
            'requests' => $requests,
            'pendingCount' => $pendingCount,
            'currentStatus' => $status,
            'csrf' => Csrf::token()
        ]);
    }

    /**
     * Show request detail
     */
    public function show()
    {
        if (!Auth::check() || Auth::role() !== 'admin') {
            $this->redirect('/login');
        }

        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $request = null;

        if ($this->pdo && $id > 0) {
            $model = new ScheduleRequestModel($this->pdo);
            $request = $model->find($id);
        }

        if (!$request) {
            $this->flashError('Request tidak ditemukan.');
            $this->redirect('/admin/requests');
        }

        $this->render('admin/requests/show', [
            'request' => $request,
            'csrf' => Csrf::token()
        ]);
    }

    /**
     * Approve request
     */
    public function approve()
    {
        if (!Auth::check() || Auth::role() !== 'admin') {
            $this->redirect('/login');
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin/requests');
        }

        if (!Csrf::validate($_POST['_csrf'] ?? '')) {
            $this->flashError('Token tidak valid.');
            $this->redirect('/admin/requests');
        }

        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        $note = isset($_POST['note']) ? trim($_POST['note']) : '';
        $reviewerId = (int)Auth::user()['id'];

        if ($this->pdo && $id > 0) {
            $model = new ScheduleRequestModel($this->pdo);
            if ($model->approve($id, $reviewerId, $note)) {
                $this->flashSuccess('Request disetujui dan jadwal ditambahkan.');
            } else {
                $this->flashError('Gagal menyetujui request.');
            }
        }

        $this->redirect('/admin/requests');
    }

    /**
     * Reject request
     */
    public function reject()
    {
        if (!Auth::check() || Auth::role() !== 'admin') {
            $this->redirect('/login');
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin/requests');
        }

        if (!Csrf::validate($_POST['_csrf'] ?? '')) {
            $this->flashError('Token tidak valid.');
            $this->redirect('/admin/requests');
        }

        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        $note = isset($_POST['note']) ? trim($_POST['note']) : '';
        $reviewerId = (int)Auth::user()['id'];

        if ($this->pdo && $id > 0) {
            $model = new ScheduleRequestModel($this->pdo);
            if ($model->reject($id, $reviewerId, $note)) {
                $this->flashSuccess('Request ditolak.');
            } else {
                $this->flashError('Gagal menolak request.');
            }
        }

        $this->redirect('/admin/requests');
    }
}
