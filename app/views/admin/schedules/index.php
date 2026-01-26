<?php

$title = 'Admin - Jadwal Ronda';
$items = isset($items) ? $items : [];
$users = isset($users) ? $users : [];
$month = isset($month) ? $month : date('Y-m');
$csrf = isset($csrf) ? $csrf : '';

// Month navigation
$prevMonth = date('Y-m', strtotime($month . '-01 -1 month'));
$nextMonth = date('Y-m', strtotime($month . '-01 +1 month'));
$monthName = strftime('%B %Y', strtotime($month . '-01'));

// Indonesian month names
$bulan = [
    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
    5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
    9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
];
$monthNum = (int)date('n', strtotime($month . '-01'));
$year = date('Y', strtotime($month . '-01'));
$monthNameId = $bulan[$monthNum] . ' ' . $year;

// Day names
$hariNames = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

?>

<?php require __DIR__ . '/../_nav.php'; ?>

<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
  <div>
    <h1 class="h4 mb-1">Jadwal Ronda</h1>
    <div class="text-muted">Generate jadwal bulanan untuk warga</div>
  </div>
</div>

<!-- Month Navigation -->
<div class="card card-soft mb-3">
  <div class="card-body">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
      <a class="btn btn-outline-secondary" href="<?= htmlspecialchars($baseUrl) ?>/admin/schedules?month=<?= $prevMonth ?>">
        &larr; Sebelumnya
      </a>
      <h5 class="mb-0 text-primary"><?= htmlspecialchars($monthNameId) ?></h5>
      <a class="btn btn-outline-secondary" href="<?= htmlspecialchars($baseUrl) ?>/admin/schedules?month=<?= $nextMonth ?>">
        Berikutnya &rarr;
      </a>
    </div>
  </div>
</div>

<!-- Actions -->
<div class="card card-soft mb-3">
  <div class="card-body">
    <div class="d-flex flex-wrap gap-2">
      <form method="post" action="<?= htmlspecialchars($baseUrl) ?>/admin/schedules/generate" class="d-inline">
        <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf) ?>">
        <input type="hidden" name="month" value="<?= htmlspecialchars($month) ?>">
        <button type="submit" class="btn btn-primary" onclick="return confirm('Generate jadwal untuk <?= htmlspecialchars($monthNameId) ?>? Jadwal lama akan dihapus.');">
          <i class="bi bi-magic"></i> Generate Jadwal <?= htmlspecialchars($monthNameId) ?>
        </button>
      </form>
      
      <?php if (count($items) > 0): ?>
      <form method="post" action="<?= htmlspecialchars($baseUrl) ?>/admin/schedules/clear" class="d-inline">
        <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf) ?>">
        <input type="hidden" name="month" value="<?= htmlspecialchars($month) ?>">
        <button type="submit" class="btn btn-outline-danger" onclick="return confirm('Hapus semua jadwal bulan <?= htmlspecialchars($monthNameId) ?>?');">
          <i class="bi bi-trash"></i> Hapus Semua
        </button>
      </form>
      <?php endif; ?>
    </div>
    
    <?php if (count($users) === 0): ?>
      <div class="alert alert-warning mt-3 mb-0">
        <strong>Perhatian:</strong> Belum ada warga (user non-admin). 
        <a href="<?= htmlspecialchars($baseUrl) ?>/admin/users/create">Tambah user</a> dulu sebelum generate jadwal.
      </div>
    <?php else: ?>
      <div class="text-muted small mt-2">
        <?= count($users) ?> warga terdaftar: 
        <?php 
        $names = array_map(function($u) { return $u['name'] ?: $u['username']; }, $users);
        echo htmlspecialchars(implode(', ', $names));
        ?>
      </div>
    <?php endif; ?>
  </div>
</div>

<!-- Schedule Table -->
<div class="card card-soft">
  <div class="card-body">
    <?php if (count($items) === 0): ?>
      <div class="text-center text-muted py-4">
        <div class="mb-2"><i class="bi bi-calendar-x" style="font-size: 3rem;"></i></div>
        <div>Belum ada jadwal untuk bulan ini.</div>
        <div class="small">Klik tombol "Generate Jadwal" untuk membuat jadwal otomatis.</div>
      </div>
    <?php else: 
      // Group items by date
      $grouped = [];
      foreach ($items as $it) {
        $date = $it['schedule_date'];
        if (!isset($grouped[$date])) {
          $grouped[$date] = [];
        }
        $grouped[$date][] = $it;
      }
    ?>
      <div class="table-responsive">
        <table class="table table-sm align-middle table-hover">
          <thead class="table-dark">
            <tr>
              <th>Tanggal</th>
              <th>Hari</th>
              <th>Warga Bertugas</th>
              <th style="width: 80px">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($grouped as $date => $dayItems): 
              $dayNum = (int)date('w', strtotime($date));
              $dayName = $hariNames[$dayNum];
              $isToday = ($date === date('Y-m-d'));
              $isPast = ($date < date('Y-m-d'));
            ?>
              <tr class="<?= $isToday ? 'table-primary' : ($isPast ? 'text-muted' : '') ?>">
                <td>
                  <span class="fw-semibold"><?= date('d', strtotime($date)) ?></span>
                  <?php if ($isToday): ?>
                    <span class="badge bg-success ms-1">Hari Ini</span>
                  <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($dayName) ?></td>
                <td>
                  <?php foreach ($dayItems as $it): ?>
                    <span class="badge bg-primary me-1 mb-1">
                      <?= htmlspecialchars((string)($it['user_name'] ?: $it['username'])) ?>
                      <small class="opacity-75">(<?= htmlspecialchars((string)($it['blok'] ?? '-')) ?>)</small>
                    </span>
                  <?php endforeach; ?>
                </td>
                <td>
                  <?php foreach ($dayItems as $it): ?>
                  <form method="post" action="<?= htmlspecialchars($baseUrl) ?>/admin/schedules/delete" class="d-inline" onsubmit="return confirm('Hapus jadwal <?= htmlspecialchars($it['user_name'] ?: $it['username']) ?>?');">
                    <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf) ?>">
                    <input type="hidden" name="id" value="<?= (int)$it['id'] ?>">
                    <input type="hidden" name="month" value="<?= htmlspecialchars($month) ?>">
                    <button class="btn btn-sm btn-outline-danger mb-1" type="submit" title="Hapus <?= htmlspecialchars($it['user_name'] ?: $it['username']) ?>"><i class="bi bi-trash"></i></button>
                  </form>
                  <?php endforeach; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</div>
