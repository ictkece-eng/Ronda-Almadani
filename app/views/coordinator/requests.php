<?php
$title = 'Koordinator - Request Jadwal';
$requests = isset($requests) ? $requests : array();
$pendingCount = isset($pendingCount) ? $pendingCount : 0;
$currentStatus = isset($currentStatus) ? $currentStatus : null;
$csrf = isset($csrf) ? $csrf : '';
$baseUrl = isset($baseUrl) ? $baseUrl : '';
$user = isset($user) ? $user : null;

// Indonesian month names
$bulan = array(
    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
    5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
    9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
);

// Day names
$hariNames = array('Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu');

// Status labels
$statusLabels = array(
    'pending' => array('label' => 'Menunggu', 'class' => 'bg-warning text-dark'),
    'approved' => array('label' => 'Disetujui', 'class' => 'bg-success'),
    'rejected' => array('label' => 'Ditolak', 'class' => 'bg-danger')
);

function formatDateIdCoord($date, $bulan, $hariNames) {
    $ts = strtotime($date);
    $day = (int)date('d', $ts);
    $month = (int)date('n', $ts);
    $year = date('Y', $ts);
    $dayName = $hariNames[(int)date('w', $ts)];
    return $dayName . ', ' . $day . ' ' . $bulan[$month] . ' ' . $year;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo htmlspecialchars($title); ?> - Ronda Almadani</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body { background: linear-gradient(135deg, #1a2a3a 0%, #2c3e50 100%); min-height: 100vh; }
    .card-soft { background: rgba(255,255,255,0.97); border-radius: 1.2rem; box-shadow: 0 4px 24px rgba(0,0,0,0.10); }
  </style>
</head>
<body>
<div class="container py-4">
  <!-- Header -->
  <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
    <div>
      <h4 class="text-white mb-1"><i class="bi bi-calendar-check"></i> Request Jadwal Ronda</h4>
      <div class="text-white-50 small">
        Kelola permintaan jadwal dari warga
        <?php if ($pendingCount > 0): ?>
          <span class="badge bg-warning text-dark ms-1"><?php echo $pendingCount; ?> menunggu</span>
        <?php endif; ?>
      </div>
    </div>
    <a href="<?php echo htmlspecialchars($baseUrl); ?>/" class="btn btn-outline-light">
      <i class="bi bi-arrow-left"></i> Kembali
    </a>
  </div>

  <!-- Filter Tabs -->
  <div class="card card-soft mb-3">
    <div class="card-body py-2">
      <div class="d-flex flex-wrap gap-2">
        <a href="<?php echo htmlspecialchars($baseUrl); ?>/coordinator/requests" 
           class="btn btn-sm <?php echo !$currentStatus ? 'btn-primary' : 'btn-outline-secondary'; ?>">
          Semua
        </a>
        <a href="<?php echo htmlspecialchars($baseUrl); ?>/coordinator/requests?status=pending" 
           class="btn btn-sm <?php echo $currentStatus === 'pending' ? 'btn-warning' : 'btn-outline-warning'; ?>">
          Menunggu
          <?php if ($pendingCount > 0): ?>
            <span class="badge bg-dark"><?php echo $pendingCount; ?></span>
          <?php endif; ?>
        </a>
        <a href="<?php echo htmlspecialchars($baseUrl); ?>/coordinator/requests?status=approved" 
           class="btn btn-sm <?php echo $currentStatus === 'approved' ? 'btn-success' : 'btn-outline-success'; ?>">
          Disetujui
        </a>
        <a href="<?php echo htmlspecialchars($baseUrl); ?>/coordinator/requests?status=rejected" 
           class="btn btn-sm <?php echo $currentStatus === 'rejected' ? 'btn-danger' : 'btn-outline-danger'; ?>">
          Ditolak
        </a>
      </div>
    </div>
  </div>

  <!-- Flash Messages -->
  <?php 
  $flash = isset($_SESSION['flash']) ? $_SESSION['flash'] : null;
  if ($flash): 
    unset($_SESSION['flash']);
  ?>
    <div class="alert alert-<?php echo $flash['type'] === 'success' ? 'success' : 'danger'; ?> alert-dismissible fade show">
      <?php echo htmlspecialchars($flash['message']); ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  <?php endif; ?>

  <!-- Requests Table -->
  <div class="card card-soft">
    <div class="card-body p-0">
      <?php if (count($requests) === 0): ?>
        <div class="text-center py-5">
          <div class="mb-3"><i class="bi bi-inbox" style="font-size: 3rem; color: #ccc;"></i></div>
          <div class="text-muted">Tidak ada request.</div>
        </div>
      <?php else: ?>
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0">
            <thead class="table-dark">
              <tr>
                <th>Warga</th>
                <th>Tanggal Request</th>
                <th>Alasan</th>
                <th>Status</th>
                <th style="width: 200px">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($requests as $r):
                $status = $r['status'];
                $statusInfo = isset($statusLabels[$status]) ? $statusLabels[$status] : array('label' => $status, 'class' => 'bg-secondary');
                $userName = isset($r['user_name']) && $r['user_name'] ? $r['user_name'] : (isset($r['username']) ? $r['username'] : '');
                $blok = isset($r['blok']) && $r['blok'] ? $r['blok'] : '-';
                $phone = isset($r['phone']) ? $r['phone'] : '';
                $reason = isset($r['reason']) && $r['reason'] ? $r['reason'] : '-';
                $reviewNote = isset($r['review_note']) ? $r['review_note'] : '';
                $reviewerName = isset($r['reviewer_name']) && $r['reviewer_name'] ? $r['reviewer_name'] : 'Koordinator';
              ?>
                <tr>
                  <td>
                    <div class="fw-semibold"><?php echo htmlspecialchars($userName); ?></div>
                    <div class="small text-muted">
                      Blok <?php echo htmlspecialchars($blok); ?>
                      <?php if ($phone): ?>
                        · <?php echo htmlspecialchars($phone); ?>
                      <?php endif; ?>
                    </div>
                  </td>
                  <td>
                    <div class="fw-semibold"><?php echo formatDateIdCoord($r['requested_date'], $bulan, $hariNames); ?></div>
                    <div class="small text-muted">Diajukan: <?php echo date('d/m/Y H:i', strtotime($r['created_at'])); ?></div>
                  </td>
                  <td>
                    <div class="small"><?php echo htmlspecialchars($reason); ?></div>
                  </td>
                  <td>
                    <span class="badge <?php echo $statusInfo['class']; ?>"><?php echo $statusInfo['label']; ?></span>
                    <?php if (isset($r['reviewed_at']) && $r['reviewed_at']): ?>
                      <div class="small text-muted mt-1">
                        <?php echo htmlspecialchars($reviewerName); ?>
                      </div>
                    <?php endif; ?>
                  </td>
                  <td>
                    <?php if ($status === 'pending'): ?>
                      <!-- Approve Button with Modal -->
                      <button type="button" class="btn btn-sm btn-success me-1" 
                              data-bs-toggle="modal" data-bs-target="#approveModal<?php echo $r['id']; ?>">
                        <i class="bi bi-check-lg"></i> Setujui
                      </button>
                      
                      <!-- Reject Button with Modal -->
                      <button type="button" class="btn btn-sm btn-outline-danger" 
                              data-bs-toggle="modal" data-bs-target="#rejectModal<?php echo $r['id']; ?>">
                        <i class="bi bi-x-lg"></i> Tolak
                      </button>

                      <!-- Approve Modal -->
                      <div class="modal fade" id="approveModal<?php echo $r['id']; ?>" tabindex="-1">
                        <div class="modal-dialog">
                          <div class="modal-content">
                            <form method="post" action="<?php echo htmlspecialchars($baseUrl); ?>/coordinator/requests/approve">
                              <input type="hidden" name="_csrf" value="<?php echo htmlspecialchars($csrf); ?>">
                              <input type="hidden" name="id" value="<?php echo (int)$r['id']; ?>">
                              <div class="modal-header">
                                <h5 class="modal-title">Setujui Request</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                              </div>
                              <div class="modal-body">
                                <p>Setujui request dari <strong><?php echo htmlspecialchars($userName); ?></strong> 
                                   untuk tanggal <strong><?php echo formatDateIdCoord($r['requested_date'], $bulan, $hariNames); ?></strong>?</p>
                                <div class="mb-3">
                                  <label class="form-label">Catatan (opsional)</label>
                                  <input type="text" class="form-control" name="note" placeholder="Catatan untuk warga">
                                </div>
                              </div>
                              <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-success">
                                  <i class="bi bi-check-lg"></i> Setujui
                                </button>
                              </div>
                            </form>
                          </div>
                        </div>
                      </div>

                      <!-- Reject Modal -->
                      <div class="modal fade" id="rejectModal<?php echo $r['id']; ?>" tabindex="-1">
                        <div class="modal-dialog">
                          <div class="modal-content">
                            <form method="post" action="<?php echo htmlspecialchars($baseUrl); ?>/coordinator/requests/reject">
                              <input type="hidden" name="_csrf" value="<?php echo htmlspecialchars($csrf); ?>">
                              <input type="hidden" name="id" value="<?php echo (int)$r['id']; ?>">
                              <div class="modal-header">
                                <h5 class="modal-title">Tolak Request</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                              </div>
                              <div class="modal-body">
                                <p>Tolak request dari <strong><?php echo htmlspecialchars($userName); ?></strong>?</p>
                                <div class="mb-3">
                                  <label class="form-label">Alasan Penolakan</label>
                                  <input type="text" class="form-control" name="note" placeholder="Contoh: Tanggal sudah penuh">
                                </div>
                              </div>
                              <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-danger">
                                  <i class="bi bi-x-lg"></i> Tolak
                                </button>
                              </div>
                            </form>
                          </div>
                        </div>
                      </div>
                    <?php else: ?>
                      <?php if ($reviewNote): ?>
                        <span class="small text-muted"><?php echo htmlspecialchars($reviewNote); ?></span>
                      <?php else: ?>
                        <span class="text-muted">-</span>
                      <?php endif; ?>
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
