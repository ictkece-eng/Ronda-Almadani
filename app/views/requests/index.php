<?php
$title = 'Request Jadwal Ronda';
$requests = isset($requests) ? $requests : [];
$csrf = isset($csrf) ? $csrf : '';
$user = isset($user) ? $user : null;

$userName = $user && isset($user['name']) && $user['name'] !== '' ? $user['name'] : ($user && isset($user['username']) ? $user['username'] : 'User');

// Indonesian month names
$bulan = [
    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
    5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
    9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
];

// Day names
$hariNames = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

// Status labels
$statusLabels = [
    'pending' => ['label' => 'Menunggu', 'class' => 'bg-warning text-dark'],
    'approved' => ['label' => 'Disetujui', 'class' => 'bg-success'],
    'rejected' => ['label' => 'Ditolak', 'class' => 'bg-danger']
];

function formatDateId($date, $bulan, $hariNames) {
    $ts = strtotime($date);
    $day = (int)date('d', $ts);
    $month = (int)date('n', $ts);
    $year = date('Y', $ts);
    $dayName = $hariNames[(int)date('w', $ts)];
    return $dayName . ', ' . $day . ' ' . $bulan[$month] . ' ' . $year;
}
?>

<!-- Simple nav for user -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
  <div class="container">
    <a class="navbar-brand" href="<?= htmlspecialchars($baseUrl) ?>/">
      <i class="bi bi-shield-check"></i> Ronda Almadani
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navUser">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navUser">
      <ul class="navbar-nav me-auto">
        <li class="nav-item">
          <a class="nav-link" href="<?= htmlspecialchars($baseUrl) ?>/">
            <i class="bi bi-house"></i> Beranda
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" href="<?= htmlspecialchars($baseUrl) ?>/requests">
            <i class="bi bi-calendar-plus"></i> Request Jadwal
          </a>
        </li>
      </ul>
      <ul class="navbar-nav">
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
            <i class="bi bi-person-circle"></i> <?= htmlspecialchars($userName) ?>
          </a>
          <ul class="dropdown-menu dropdown-menu-end">
            <li>
              <form method="post" action="<?= htmlspecialchars($baseUrl) ?>/logout">
                <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf) ?>">
                <button class="dropdown-item text-danger" type="submit">
                  <i class="bi bi-box-arrow-right"></i> Logout
                </button>
              </form>
            </li>
          </ul>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="container">
  <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
    <div>
      <h1 class="h4 mb-1">Request Jadwal Ronda</h1>
      <div class="text-muted">Ajukan tanggal ronda yang Anda inginkan</div>
    </div>
    <a href="<?= htmlspecialchars($baseUrl) ?>/requests/create" class="btn btn-primary">
      <i class="bi bi-plus-lg"></i> Ajukan Request
    </a>
  </div>

  <?php if (count($requests) === 0): ?>
    <div class="card card-soft">
      <div class="card-body text-center py-5">
        <div class="mb-3"><i class="bi bi-inbox" style="font-size: 3rem; color: #ccc;"></i></div>
        <div class="text-muted">Belum ada request jadwal.</div>
        <a href="<?= htmlspecialchars($baseUrl) ?>/requests/create" class="btn btn-primary mt-3">
          <i class="bi bi-plus-lg"></i> Ajukan Request Pertama
        </a>
      </div>
    </div>
  <?php else: ?>
    <div class="card card-soft">
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0">
            <thead class="table-dark">
              <tr>
                <th>Tanggal Request</th>
                <th>Alasan</th>
                <th>Status</th>
                <th>Catatan</th>
                <th style="width: 80px">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($requests as $r):
                $status = $r['status'];
                $statusInfo = isset($statusLabels[$status]) ? $statusLabels[$status] : ['label' => $status, 'class' => 'bg-secondary'];
              ?>
                <tr>
                  <td>
                    <div class="fw-semibold"><?= formatDateId($r['requested_date'], $bulan, $hariNames) ?></div>
                    <div class="small text-muted">Diajukan: <?= date('d/m/Y H:i', strtotime($r['created_at'])) ?></div>
                  </td>
                  <td><?= htmlspecialchars($r['reason'] ?: '-') ?></td>
                  <td>
                    <span class="badge <?= $statusInfo['class'] ?>"><?= $statusInfo['label'] ?></span>
                  </td>
                  <td>
                    <?php if ($r['reviewed_at']): ?>
                      <div class="small">
                        <?= htmlspecialchars($r['review_note'] ?: '-') ?>
                      </div>
                      <div class="small text-muted">
                        oleh <?= htmlspecialchars($r['reviewer_name'] ?: 'Admin') ?>
                      </div>
                    <?php else: ?>
                      <span class="text-muted">-</span>
                    <?php endif; ?>
                  </td>
                  <td>
                    <?php if ($status === 'pending'): ?>
                      <form method="post" action="<?= htmlspecialchars($baseUrl) ?>/requests/delete" class="d-inline" onsubmit="return confirm('Batalkan request ini?');">
                        <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf) ?>">
                        <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Batalkan">
                          <i class="bi bi-x-lg"></i>
                        </button>
                      </form>
                    <?php else: ?>
                      <span class="text-muted">-</span>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  <?php endif; ?>
</div>
