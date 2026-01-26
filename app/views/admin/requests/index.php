<?php
$title = 'Admin - Request Jadwal';
$requests = isset($requests) ? $requests : [];
$pendingCount = isset($pendingCount) ? $pendingCount : 0;
$currentStatus = isset($currentStatus) ? $currentStatus : null;
$csrf = isset($csrf) ? $csrf : '';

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

function formatDateIdAdmin($date, $bulan, $hariNames) {
    $ts = strtotime($date);
    $day = (int)date('d', $ts);
    $month = (int)date('n', $ts);
    $year = date('Y', $ts);
    $dayName = $hariNames[(int)date('w', $ts)];
    return $dayName . ', ' . $day . ' ' . $bulan[$month] . ' ' . $year;
}
?>

<?php require __DIR__ . '/../_nav.php'; ?>

<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
  <div>
    <h1 class="h4 mb-1">Request Jadwal Ronda</h1>
    <div class="text-muted">
      Kelola permintaan jadwal dari warga
      <?php if ($pendingCount > 0): ?>
        <span class="badge bg-warning text-dark ms-1"><?= $pendingCount ?> menunggu</span>
      <?php endif; ?>
    </div>
  </div>
</div>

<!-- Filter Tabs -->
<div class="card card-soft mb-3">
  <div class="card-body py-2">
    <div class="d-flex flex-wrap gap-2">
      <a href="<?= htmlspecialchars($baseUrl) ?>/admin/requests" 
         class="btn btn-sm <?= !$currentStatus ? 'btn-primary' : 'btn-outline-secondary' ?>">
        Semua
      </a>
      <a href="<?= htmlspecialchars($baseUrl) ?>/admin/requests?status=pending" 
         class="btn btn-sm <?= $currentStatus === 'pending' ? 'btn-warning' : 'btn-outline-warning' ?>">
        Menunggu
        <?php if ($pendingCount > 0): ?>
          <span class="badge bg-dark"><?= $pendingCount ?></span>
        <?php endif; ?>
      </a>
      <a href="<?= htmlspecialchars($baseUrl) ?>/admin/requests?status=approved" 
         class="btn btn-sm <?= $currentStatus === 'approved' ? 'btn-success' : 'btn-outline-success' ?>">
        Disetujui
      </a>
      <a href="<?= htmlspecialchars($baseUrl) ?>/admin/requests?status=rejected" 
         class="btn btn-sm <?= $currentStatus === 'rejected' ? 'btn-danger' : 'btn-outline-danger' ?>">
        Ditolak
      </a>
    </div>
  </div>
</div>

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
              <th style="width: 180px">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($requests as $r):
              $status = $r['status'];
              $statusInfo = isset($statusLabels[$status]) ? $statusLabels[$status] : ['label' => $status, 'class' => 'bg-secondary'];
            ?>
              <tr>
                <td>
                  <div class="fw-semibold"><?= htmlspecialchars($r['user_name'] ?: $r['username']) ?></div>
                  <div class="small text-muted">
                    Blok <?= htmlspecialchars($r['blok'] ?: '-') ?>
                    <?php if ($r['phone']): ?>
                      · <?= htmlspecialchars($r['phone']) ?>
                    <?php endif; ?>
                  </div>
                </td>
                <td>
                  <div class="fw-semibold"><?= formatDateIdAdmin($r['requested_date'], $bulan, $hariNames) ?></div>
                  <div class="small text-muted">Diajukan: <?= date('d/m/Y H:i', strtotime($r['created_at'])) ?></div>
                </td>
                <td>
                  <div class="small"><?= htmlspecialchars($r['reason'] ?: '-') ?></div>
                </td>
                <td>
                  <span class="badge <?= $statusInfo['class'] ?>"><?= $statusInfo['label'] ?></span>
                  <?php if ($r['reviewed_at']): ?>
                    <div class="small text-muted mt-1">
                      <?= htmlspecialchars($r['reviewer_name'] ?: 'Admin') ?>
                    </div>
                  <?php endif; ?>
                </td>
                <td>
                  <?php if ($status === 'pending'): ?>
                    <!-- Approve Button with Modal -->
                    <button type="button" class="btn btn-sm btn-success me-1" 
                            data-bs-toggle="modal" data-bs-target="#approveModal<?= $r['id'] ?>">
                      <i class="bi bi-check-lg"></i> Setujui
                    </button>
                    
                    <!-- Reject Button with Modal -->
                    <button type="button" class="btn btn-sm btn-outline-danger" 
                            data-bs-toggle="modal" data-bs-target="#rejectModal<?= $r['id'] ?>">
                      <i class="bi bi-x-lg"></i> Tolak
                    </button>

                    <!-- Approve Modal -->
                    <div class="modal fade" id="approveModal<?= $r['id'] ?>" tabindex="-1">
                      <div class="modal-dialog">
                        <div class="modal-content">
                          <form method="post" action="<?= htmlspecialchars($baseUrl) ?>/admin/requests/approve">
                            <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf) ?>">
                            <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                            <div class="modal-header">
                              <h5 class="modal-title">Setujui Request</h5>
                              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                              <p>Setujui request dari <strong><?= htmlspecialchars($r['user_name'] ?: $r['username']) ?></strong> 
                                 untuk tanggal <strong><?= formatDateIdAdmin($r['requested_date'], $bulan, $hariNames) ?></strong>?</p>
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
                    <div class="modal fade" id="rejectModal<?= $r['id'] ?>" tabindex="-1">
                      <div class="modal-dialog">
                        <div class="modal-content">
                          <form method="post" action="<?= htmlspecialchars($baseUrl) ?>/admin/requests/reject">
                            <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf) ?>">
                            <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                            <div class="modal-header">
                              <h5 class="modal-title">Tolak Request</h5>
                              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                              <p>Tolak request dari <strong><?= htmlspecialchars($r['user_name'] ?: $r['username']) ?></strong>?</p>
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
                    <?php if ($r['review_note']): ?>
                      <span class="small text-muted"><?= htmlspecialchars($r['review_note']) ?></span>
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
