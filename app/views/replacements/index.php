<?php
$title = 'Request Pengganti Saya';
$requests = isset($requests) ? $requests : array();
$csrf = isset($csrf) ? $csrf : '';
$baseUrl = isset($baseUrl) ? $baseUrl : '';

// Indonesian month names
$bulan = array(
    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
    5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
    9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
);

$hariNames = array('Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu');

$statusLabels = array(
    'pending' => array('label' => 'Menunggu', 'class' => 'bg-warning text-dark'),
    'approved' => array('label' => 'Disetujui', 'class' => 'bg-success'),
    'rejected' => array('label' => 'Ditolak', 'class' => 'bg-danger'),
    'cancelled' => array('label' => 'Dibatalkan', 'class' => 'bg-secondary')
);

function formatDateIdRepl($date, $bulan, $hariNames) {
    $ts = strtotime($date);
    $day = (int)date('d', $ts);
    $month = (int)date('n', $ts);
    $year = date('Y', $ts);
    $dayName = $hariNames[(int)date('w', $ts)];
    return $dayName . ', ' . $day . ' ' . $bulan[$month] . ' ' . $year;
}
?>

<div class="row g-3">
  <div class="col-12">
    <div class="card card-soft">
      <div class="card-body">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
          <div>
            <h1 class="h4 mb-1"><i class="bi bi-arrow-repeat"></i> Request Pengganti</h1>
            <div class="text-muted">Riwayat permintaan pengganti ronda Anda</div>
          </div>
          <a href="<?php echo htmlspecialchars($baseUrl); ?>/" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
          </a>
        </div>
      </div>
    </div>
  </div>

  <!-- Info Box -->
  <div class="col-12">
    <div class="alert alert-info mb-0">
      <i class="bi bi-info-circle me-2"></i>
      <strong>Cara mengajukan pengganti:</strong> Buka <a href="<?php echo htmlspecialchars($baseUrl); ?>/" class="alert-link">halaman Beranda</a>, 
      lihat jadwal ronda Anda, lalu klik tombol <span class="badge bg-warning text-dark"><i class="bi bi-arrow-repeat"></i> Ganti</span> 
      pada tanggal yang ingin digantikan.
    </div>
  </div>

  <div class="col-12">
    <div class="card card-soft">
      <div class="card-body p-0">
        <?php if (count($requests) === 0): ?>
          <div class="text-center py-5">
            <div class="mb-3"><i class="bi bi-inbox" style="font-size: 3rem; color: #ccc;"></i></div>
            <div class="text-muted">Belum ada request pengganti.</div>
            <div class="small text-muted mt-2">
              <a href="<?php echo htmlspecialchars($baseUrl); ?>/" class="btn btn-primary btn-sm">
                <i class="bi bi-calendar-week"></i> Lihat Jadwal Saya
              </a>
            </div>
          </div>
        <?php else: ?>
          <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
              <thead class="table-light">
                <tr>
                  <th>Tanggal Jadwal</th>
                  <th class="hide-mobile">Alasan</th>
                  <th>Status</th>
                  <th>Pengganti</th>
                  <th style="width: 100px">Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($requests as $r):
                  $status = $r['status'];
                  $statusInfo = isset($statusLabels[$status]) ? $statusLabels[$status] : array('label' => $status, 'class' => 'bg-secondary');
                  $reason = isset($r['reason']) && $r['reason'] ? $r['reason'] : '-';
                  $backupName = isset($r['backup_name']) && $r['backup_name'] ? $r['backup_name'] : '-';
                  $backupBlok = isset($r['backup_blok']) && $r['backup_blok'] ? $r['backup_blok'] : '';
                  $reviewNote = isset($r['review_note']) ? $r['review_note'] : '';
                ?>
                  <tr>
                    <td>
                      <div class="fw-semibold"><?php echo formatDateIdRepl($r['schedule_date'], $bulan, $hariNames); ?></div>
                    </td>
                    <td class="hide-mobile">
                      <div class="small"><?php echo htmlspecialchars($reason); ?></div>
                    </td>
                    <td>
                      <span class="badge <?php echo $statusInfo['class']; ?>"><?php echo $statusInfo['label']; ?></span>
                      <?php if ($reviewNote): ?>
                        <div class="small text-muted mt-1"><?php echo htmlspecialchars($reviewNote); ?></div>
                      <?php endif; ?>
                    </td>
                    <td>
                      <?php if ($status === 'approved' && $backupName !== '-'): ?>
                        <div class="fw-semibold"><?php echo htmlspecialchars($backupName); ?></div>
                        <?php if ($backupBlok): ?>
                          <div class="small text-muted">Blok <?php echo htmlspecialchars($backupBlok); ?></div>
                        <?php endif; ?>
                      <?php else: ?>
                        <span class="text-muted">-</span>
                      <?php endif; ?>
                    </td>
                    <td>
                      <?php if ($status === 'pending'): ?>
                        <form method="post" action="<?php echo htmlspecialchars($baseUrl); ?>/replacements/cancel" 
                              class="d-inline" onsubmit="return confirm('Batalkan request ini?');">
                          <input type="hidden" name="_csrf" value="<?php echo htmlspecialchars($csrf); ?>">
                          <input type="hidden" name="id" value="<?php echo (int)$r['id']; ?>">
                          <button type="submit" class="btn btn-sm btn-outline-secondary" title="Batalkan">
                            <i class="bi bi-x-lg"></i> Batal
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
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
