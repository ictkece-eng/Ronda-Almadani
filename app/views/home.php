<?php

$appName = isset($appName) ? $appName : 'Ronda Almadani';
$schedules = isset($schedules) ? $schedules : [];
$coordinators = isset($coordinators) ? $coordinators : [];
$dbError = isset($dbError) ? $dbError : null;
$user = isset($user) ? $user : null;
$isAdmin = isset($isAdmin) ? $isAdmin : false;

$userName = $user && isset($user['name']) && $user['name'] !== '' ? $user['name'] : ($user && isset($user['username']) ? $user['username'] : 'User');

$dayMap = [
  1 => 'Senin',
  2 => 'Selasa',
  3 => 'Rabu',
  4 => 'Kamis',
  5 => 'Jumat',
  6 => 'Sabtu',
  7 => 'Minggu',
];

$todayName = isset($dayMap[(int)date('N')]) ? $dayMap[(int)date('N')] : '';
$todaySchedule = null;
if ($todayName !== '' && is_array($schedules)) {
  foreach ($schedules as $s) {
    $dn = isset($s['day_name']) ? trim((string)$s['day_name']) : '';
    if ($dn !== '' && strtolower($dn) === strtolower($todayName)) {
      $todaySchedule = $s;
      break;
    }
  }
}

?>

<div class="row g-3">
  <div class="col-12">
    <div class="card card-soft">
      <div class="card-body">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
          <div>
            <h1 class="h4 mb-1">Halo, <?= htmlspecialchars($userName) ?>! 👋</h1>
            <div class="text-muted">
              <?php if ($isAdmin): ?>
                Anda login sebagai <span class="badge bg-danger">Admin</span> - Lihat semua jadwal
              <?php else: ?>
                Ini adalah jadwal ronda Anda
              <?php endif; ?>
            </div>
          </div>
          <div class="text-end">
            <div class="small text-muted">Tanggal: <?= date('d M Y') ?></div>
            <div class="small text-muted">Jam: <?= date('H:i') ?> WIB</div>
          </div>
        </div>

        <?php if ($dbError): ?>
          <div class="alert alert-warning mt-3 mb-0">
            <div class="fw-semibold">Catatan Database</div>
            <div class="small"><?= htmlspecialchars($dbError) ?></div>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <div class="col-12">
    <div class="card card-soft">
      <div class="card-body">
        <div class="d-flex align-items-start justify-content-between gap-3">
          <div>
            <h2 class="h5 mb-1">Jadwal Hari Ini</h2>
            <div class="text-muted"><?= htmlspecialchars($todayName) ?></div>
          </div>
          <span class="badge rounded-pill badge-soft">Today</span>
        </div>

        <?php if (!$todaySchedule): ?>
          <div class="mt-3 text-muted">
            <?php if ($isAdmin): ?>
              Tidak ada jadwal untuk hari ini.
            <?php else: ?>
              Tidak ada jadwal ronda untuk Anda hari ini. 🎉
            <?php endif; ?>
          </div>
        <?php else: ?>
          <div class="mt-3 p-3 bg-white border rounded-3 border-primary">
            <div class="fw-semibold">
              <?= htmlspecialchars((string)(isset($todaySchedule['start_time']) ? $todaySchedule['start_time'] : '')) ?> -
              <?= htmlspecialchars((string)(isset($todaySchedule['end_time']) ? $todaySchedule['end_time'] : '')) ?>
            </div>
            <?php if (!empty($todaySchedule['notes'])): ?>
              <div class="text-muted small mt-1"><?= htmlspecialchars((string)$todaySchedule['notes']) ?></div>
            <?php endif; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <div class="col-12 col-lg-6">
    <div class="card card-soft h-100">
      <div class="card-body">
        <h2 class="h5 mb-3">
          <?php if ($isAdmin): ?>
            Semua Jadwal Ronda
          <?php else: ?>
            Jadwal Ronda Saya
          <?php endif; ?>
        </h2>

        <?php if (count($schedules) === 0): ?>
          <div class="text-muted">
            <?php if ($isAdmin): ?>
              Belum ada jadwal. Tambahkan di menu Admin → Jadwal.
            <?php else: ?>
              Belum ada jadwal ronda untuk Anda. Hubungi Admin untuk penugasan.
            <?php endif; ?>
          </div>
        <?php else: ?>
          <div class="vstack gap-2">
            <?php foreach ($schedules as $s): ?>
              <?php $isToday = ($todayName !== '' && isset($s['day_name']) && strtolower((string)$s['day_name']) === strtolower($todayName)); ?>
              <div class="p-3 bg-white border rounded-3 <?= $isToday ? 'border-primary' : '' ?>">
                <div class="d-flex justify-content-between align-items-start gap-3">
                  <div>
                    <div class="fw-semibold"><?= htmlspecialchars((string)(isset($s['day_name']) ? $s['day_name'] : '')) ?></div>
                    <div class="text-muted small">
                      <?= htmlspecialchars((string)(isset($s['start_time']) ? $s['start_time'] : '')) ?> - <?= htmlspecialchars((string)(isset($s['end_time']) ? $s['end_time'] : '')) ?>
                    </div>
                  </div>
                  <?php if (!empty($s['notes'])): ?>
                    <span class="badge rounded-pill badge-soft"><?= htmlspecialchars((string)$s['notes']) ?></span>
                  <?php endif; ?>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <div class="col-12 col-lg-6">
    <div class="card card-soft h-100">
      <div class="card-body">
        <h2 class="h5 mb-3">Koordinator Ronda</h2>

        <?php if (count($coordinators) === 0): ?>
          <div class="text-muted">Belum ada data koordinator. Import `database/seed.sql` untuk contoh.</div>
        <?php else: ?>
          <div class="table-responsive">
            <table class="table table-sm align-middle">
              <thead>
                <tr>
                  <th>Nama</th>
                  <th>Wilayah</th>
                  <th>Kontak</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($coordinators as $c): ?>
                  <tr>
                    <td class="fw-semibold"><?= htmlspecialchars((string)(isset($c['name']) ? $c['name'] : '')) ?></td>
                    <td><?= htmlspecialchars((string)(isset($c['area']) ? $c['area'] : '')) ?></td>
                    <td>
                      <?php if (!empty($c['phone'])): ?>
                        <a href="tel:<?= htmlspecialchars((string)$c['phone']) ?>" class="text-decoration-none">
                          <?= htmlspecialchars((string)$c['phone']) ?>
                        </a>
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
