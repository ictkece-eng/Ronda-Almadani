<?php

$title = 'Dashboard Admin';
$activityLog = isset($activityLog) ? $activityLog : array();
$stats = isset($stats) ? $stats : array('pending' => 0, 'approved' => 0, 'rejected' => 0, 'total' => 0);
$userCount = isset($userCount) ? $userCount : 0;
$coordinatorCount = isset($coordinatorCount) ? $coordinatorCount : 0;

// Indonesian month names
$bulan = array(
    1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
    5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
    9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'
);

function formatDateShort($date, $bulan) {
    $ts = strtotime($date);
    return (int)date('d', $ts) . ' ' . $bulan[(int)date('n', $ts)] . ' ' . date('Y', $ts);
}

function timeAgo($datetime) {
    $ts = strtotime($datetime);
    $diff = time() - $ts;
    
    if ($diff < 60) return 'Baru saja';
    if ($diff < 3600) return floor($diff / 60) . ' menit lalu';
    if ($diff < 86400) return floor($diff / 3600) . ' jam lalu';
    if ($diff < 604800) return floor($diff / 86400) . ' hari lalu';
    return date('d/m/Y H:i', $ts);
}

?>

<div class="row g-3">
  <div class="col-12">
    <div class="card card-soft">
      <div class="card-body">
        <h1 class="h4 mb-1">Dashboard Admin</h1>
        <div class="text-muted">Selamat datang di panel administrasi Ronda Almadani</div>
      </div>
    </div>
  </div>

  <div class="col-12">
    <?php require __DIR__ . '/_nav.php'; ?>
  </div>

  <!-- Stats Cards -->
  <div class="col-6 col-md-3">
    <div class="card card-soft h-100 border-start border-primary border-4">
      <div class="card-body text-center">
        <div class="h2 mb-0 text-primary"><?php echo $userCount; ?></div>
        <div class="small text-muted">Total Warga</div>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="card card-soft h-100 border-start border-success border-4">
      <div class="card-body text-center">
        <div class="h2 mb-0 text-success"><?php echo $coordinatorCount; ?></div>
        <div class="small text-muted">Koordinator</div>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="card card-soft h-100 border-start border-warning border-4">
      <div class="card-body text-center">
        <div class="h2 mb-0 text-warning"><?php echo $stats['pending']; ?></div>
        <div class="small text-muted">Request Pending</div>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="card card-soft h-100 border-start border-info border-4">
      <div class="card-body text-center">
        <div class="h2 mb-0 text-info"><?php echo $stats['total']; ?></div>
        <div class="small text-muted">Total Request</div>
      </div>
    </div>
  </div>

  <!-- Quick Actions -->
  <div class="col-12 col-lg-4">
    <div class="card card-soft h-100">
      <div class="card-header bg-transparent">
        <h2 class="h6 mb-0"><i class="bi bi-lightning-charge"></i> Aksi Cepat</h2>
      </div>
      <div class="card-body">
        <div class="d-grid gap-2">
          <a class="btn btn-outline-primary" href="<?php echo htmlspecialchars($baseUrl); ?>/">
            <i class="bi bi-house"></i> Lihat Beranda
          </a>
          <a class="btn btn-outline-primary" href="<?php echo htmlspecialchars($baseUrl); ?>/admin/schedules">
            <i class="bi bi-calendar3"></i> Kelola Jadwal
          </a>
          <a class="btn btn-outline-primary" href="<?php echo htmlspecialchars($baseUrl); ?>/admin/users">
            <i class="bi bi-people"></i> Kelola Users
          </a>
          <a class="btn btn-outline-warning" href="<?php echo htmlspecialchars($baseUrl); ?>/admin/requests">
            <i class="bi bi-clipboard-check"></i> Request Jadwal
            <?php if ($stats['pending'] > 0): ?>
              <span class="badge bg-danger"><?php echo $stats['pending']; ?></span>
            <?php endif; ?>
          </a>
          <a class="btn btn-outline-danger" href="<?php echo htmlspecialchars($baseUrl); ?>/logout">
            <i class="bi bi-box-arrow-right"></i> Logout
          </a>
        </div>
      </div>
    </div>
  </div>

  <!-- Activity Log -->
  <div class="col-12 col-lg-8">
    <div class="card card-soft h-100">
      <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
        <h2 class="h6 mb-0"><i class="bi bi-clock-history"></i> Log Aktivitas Request</h2>
        <a href="<?php echo htmlspecialchars($baseUrl); ?>/admin/requests" class="btn btn-sm btn-outline-secondary">
          Lihat Semua
        </a>
      </div>
      <div class="card-body p-0">
        <?php if (count($activityLog) === 0): ?>
          <div class="text-center py-4 text-muted">
            <i class="bi bi-inbox" style="font-size: 2rem;"></i>
            <div class="mt-2">Belum ada aktivitas review request.</div>
          </div>
        <?php else: ?>
          <div class="table-responsive">
            <table class="table table-sm table-hover align-middle mb-0">
              <thead class="table-light">
                <tr>
                  <th>Waktu</th>
                  <th>Reviewer</th>
                  <th>Aksi</th>
                  <th>Warga</th>
                  <th>Tanggal Request</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($activityLog as $log):
                  $reviewerName = isset($log['reviewer_name']) && $log['reviewer_name'] ? $log['reviewer_name'] : 'Unknown';
                  $reviewerRole = isset($log['reviewer_role']) ? $log['reviewer_role'] : 'admin';
                  $userName = isset($log['user_name']) && $log['user_name'] ? $log['user_name'] : (isset($log['username']) ? $log['username'] : '-');
                  $blok = isset($log['blok']) ? $log['blok'] : '-';
                  $status = isset($log['status']) ? $log['status'] : '';
                  $reviewedAt = isset($log['reviewed_at']) ? $log['reviewed_at'] : '';
                  $requestedDate = isset($log['requested_date']) ? $log['requested_date'] : '';
                  $note = isset($log['review_note']) && $log['review_note'] ? $log['review_note'] : '';
                ?>
                  <tr>
                    <td class="small text-muted" title="<?php echo htmlspecialchars($reviewedAt); ?>">
                      <?php echo timeAgo($reviewedAt); ?>
                    </td>
                    <td>
                      <span class="fw-semibold"><?php echo htmlspecialchars($reviewerName); ?></span>
                      <span class="badge <?php echo $reviewerRole === 'coordinator' ? 'bg-success' : 'bg-danger'; ?> ms-1" style="font-size: 0.65rem;">
                        <?php echo $reviewerRole === 'coordinator' ? 'Koordinator' : 'Admin'; ?>
                      </span>
                    </td>
                    <td>
                      <?php if ($status === 'approved'): ?>
                        <span class="badge bg-success"><i class="bi bi-check-lg"></i> Setujui</span>
                      <?php else: ?>
                        <span class="badge bg-danger"><i class="bi bi-x-lg"></i> Tolak</span>
                      <?php endif; ?>
                    </td>
                    <td>
                      <div><?php echo htmlspecialchars($userName); ?></div>
                      <div class="small text-muted">Blok <?php echo htmlspecialchars($blok); ?></div>
                    </td>
                    <td>
                      <div><?php echo formatDateShort($requestedDate, $bulan); ?></div>
                      <?php if ($note): ?>
                        <div class="small text-muted fst-italic">"<?php echo htmlspecialchars($note); ?>"</div>
                      <?php endif; ?>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
