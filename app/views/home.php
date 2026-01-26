<?php

$appName = isset($appName) ? $appName : 'Ronda Almadani';
$schedules = isset($schedules) ? $schedules : [];
$coordinators = isset($coordinators) ? $coordinators : [];
$todaySchedule = isset($todaySchedule) ? $todaySchedule : null;
$dbError = isset($dbError) ? $dbError : null;
$user = isset($user) ? $user : null;
$isAdmin = isset($isAdmin) ? $isAdmin : false;
$month = isset($month) ? $month : date('Y-m');

$userName = $user && isset($user['name']) && $user['name'] !== '' ? $user['name'] : ($user && isset($user['username']) ? $user['username'] : 'User');
$userId = $user && isset($user['id']) ? (int)$user['id'] : 0;

// Month navigation
$prevMonth = date('Y-m', strtotime($month . '-01 -1 month'));
$nextMonth = date('Y-m', strtotime($month . '-01 +1 month'));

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

// todaySchedule is now array of schedules (multiple users per day)
// Ensure it's a proper array
$todaySchedules = [];
if ($todaySchedule && is_array($todaySchedule)) {
    // Check if it's a single schedule (associative) or array of schedules
    if (isset($todaySchedule['id'])) {
        // Single schedule (old format, just in case)
        $todaySchedules = [$todaySchedule];
    } elseif (isset($todaySchedule[0]) && is_array($todaySchedule[0])) {
        // Array of schedules
        $todaySchedules = $todaySchedule;
    }
}

// Check if today is user's turn
$isMyTurnToday = false;
if (!$isAdmin && !empty($todaySchedules)) {
    foreach ($todaySchedules as $ts) {
        if (is_array($ts) && (int)($ts['user_id'] ?? 0) === $userId) {
            $isMyTurnToday = true;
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
                <span class="badge bg-danger">Admin</span> - Lihat semua jadwal
              <?php else: ?>
                Jadwal ronda Anda bulan ini
              <?php endif; ?>
            </div>
          </div>
          <div class="text-end">
            <?php if (!$isAdmin): ?>
              <a href="<?= htmlspecialchars($baseUrl) ?>/requests" class="btn btn-sm btn-outline-primary mb-2">
                <i class="bi bi-calendar-plus"></i> Request Jadwal
              </a>
            <?php endif; ?>
            <div class="small text-muted">Tanggal: <?= date('d M Y') ?></div>
            <div class="small text-muted"><?= $hariNames[(int)date('w')] ?></div>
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

  <!-- Today's Schedule Alert -->
  <div class="col-12">
    <div class="card <?= $isMyTurnToday ? 'border-danger bg-danger bg-opacity-10' : 'card-soft' ?>">
      <div class="card-body">
        <div class="d-flex align-items-start justify-content-between gap-3">
          <div>
            <h2 class="h5 mb-1">Jadwal Hari Ini</h2>
            <div class="text-muted"><?= date('d') ?> <?= $bulan[(int)date('n')] ?> <?= date('Y') ?> (<?= $hariNames[(int)date('w')] ?>)</div>
          </div>
          <?php if ($isMyTurnToday): ?>
            <span class="badge bg-danger">Giliran Anda!</span>
          <?php endif; ?>
        </div>

        <?php if (empty($todaySchedules)): ?>
          <div class="mt-3 text-muted">
            Belum ada jadwal untuk hari ini.
          </div>
        <?php else: ?>
          <div class="mt-3 p-3 bg-white border rounded-3 <?= $isMyTurnToday ? 'border-danger' : '' ?>">
            <div class="fw-semibold">
              <?php if ($isMyTurnToday): ?>
                🚨 ANDA bertugas ronda malam ini!
              <?php endif; ?>
              <div class="mt-2">
                Yang bertugas: 
                <?php foreach ($todaySchedules as $ts): if (!is_array($ts)) continue; ?>
                  <span class="badge bg-primary me-1">
                    <?= htmlspecialchars(isset($ts['user_name']) && $ts['user_name'] ? $ts['user_name'] : (isset($ts['username']) ? $ts['username'] : '-')) ?>
                    <small class="opacity-75">(<?= htmlspecialchars(isset($ts['blok']) ? $ts['blok'] : '-') ?>)</small>
                  </span>
                <?php endforeach; ?>
              </div>
            </div>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- Month Navigation -->
  <div class="col-12">
    <div class="card card-soft">
      <div class="card-body py-2">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
          <a class="btn btn-sm btn-outline-secondary" href="?month=<?= $prevMonth ?>">&larr; Sebelumnya</a>
          <strong class="text-primary"><?= htmlspecialchars($monthNameId) ?></strong>
          <a class="btn btn-sm btn-outline-secondary" href="?month=<?= $nextMonth ?>">Berikutnya &rarr;</a>
        </div>
      </div>
    </div>
  </div>

  <div class="col-12 col-lg-7">
    <div class="card card-soft h-100">
      <div class="card-body">
        <h2 class="h5 mb-3">
          <?php if ($isAdmin): ?>
            Semua Jadwal - <?= htmlspecialchars($monthNameId) ?>
          <?php else: ?>
            Jadwal Ronda Saya - <?= htmlspecialchars($monthNameId) ?>
          <?php endif; ?>
        </h2>

        <?php if (count($schedules) === 0): ?>
          <div class="text-center text-muted py-4">
            <div class="mb-2"><i class="bi bi-calendar-x" style="font-size: 2rem;"></i></div>
            <?php if ($isAdmin): ?>
              <div>Belum ada jadwal bulan ini.</div>
              <a href="<?= htmlspecialchars($baseUrl) ?>/admin/schedules?month=<?= $month ?>" class="btn btn-primary btn-sm mt-2">Generate Jadwal</a>
            <?php else: ?>
              <div>Tidak ada jadwal ronda untuk Anda bulan ini. 🎉</div>
            <?php endif; ?>
          </div>
        <?php else: 
          // Group schedules by date for admin view
          $groupedSchedules = [];
          foreach ($schedules as $s) {
            $date = $s['schedule_date'];
            if (!isset($groupedSchedules[$date])) {
              $groupedSchedules[$date] = [];
            }
            $groupedSchedules[$date][] = $s;
          }
        ?>
          <div class="table-responsive">
            <table class="table table-sm align-middle">
              <thead>
                <tr>
                  <th>Tanggal</th>
                  <th>Hari</th>
                  <?php if ($isAdmin): ?><th>Warga Bertugas</th><?php endif; ?>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($groupedSchedules as $date => $daySchedules): 
                  $dayNum = (int)date('w', strtotime($date));
                  $isToday = ($date === date('Y-m-d'));
                  $isPast = ($date < date('Y-m-d'));
                ?>
                  <tr class="<?= $isToday ? 'table-primary fw-bold' : ($isPast ? 'text-muted' : '') ?>">
                    <td>
                      <?= date('d', strtotime($date)) ?>
                      <?php if ($isToday): ?>
                        <span class="badge bg-success">Hari Ini</span>
                      <?php endif; ?>
                    </td>
                    <td><?= $hariNames[$dayNum] ?></td>
                    <?php if ($isAdmin): ?>
                      <td>
                        <?php foreach ($daySchedules as $s): ?>
                          <span class="badge bg-primary me-1">
                            <?= htmlspecialchars($s['user_name'] ?: $s['username']) ?>
                            <small class="opacity-75">(<?= htmlspecialchars((string)($s['blok'] ?? '-')) ?>)</small>
                          </span>
                        <?php endforeach; ?>
                      </td>
                    <?php endif; ?>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
          
          <?php if (!$isAdmin): ?>
            <div class="text-muted small mt-2">
              Total: <?= count($schedules) ?> hari tugas bulan ini
            </div>
          <?php endif; ?>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <div class="col-12 col-lg-5">
    <div class="card card-soft h-100">
      <div class="card-body">
        <h2 class="h5 mb-3">Koordinator Ronda</h2>

        <?php if (count($coordinators) === 0): ?>
          <div class="text-muted">Belum ada data koordinator.</div>
        <?php else: ?>
          <div class="vstack gap-2">
            <?php foreach ($coordinators as $c): ?>
              <div class="p-2 bg-white border rounded">
                <div class="fw-semibold"><?= htmlspecialchars((string)($c['name'] ?? '')) ?></div>
                <div class="small text-muted"><?= htmlspecialchars((string)($c['area'] ?? '')) ?></div>
                <?php if (!empty($c['phone'])): ?>
                  <a href="tel:<?= htmlspecialchars((string)$c['phone']) ?>" class="small">
                    📞 <?= htmlspecialchars((string)$c['phone']) ?>
                  </a>
                <?php endif; ?>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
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
