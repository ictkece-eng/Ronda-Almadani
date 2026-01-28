<?php

$appName = isset($appName) ? $appName : 'Ronda Almadani';
$schedules = isset($schedules) ? $schedules : array();
$coordinators = isset($coordinators) ? $coordinators : array();
$todaySchedule = isset($todaySchedule) ? $todaySchedule : null;
$dbError = isset($dbError) ? $dbError : null;
$user = isset($user) ? $user : null;
$isAdmin = isset($isAdmin) ? $isAdmin : false;
$isCoordinator = isset($isCoordinator) ? $isCoordinator : false;
$month = isset($month) ? $month : date('Y-m');

$userName = 'User';
if ($user && isset($user['name']) && $user['name'] !== '') {
    $userName = $user['name'];
} elseif ($user && isset($user['username'])) {
    $userName = $user['username'];
}
$userId = ($user && isset($user['id'])) ? (int)$user['id'] : 0;

// Month navigation
$prevMonth = date('Y-m', strtotime($month . '-01 -1 month'));
$nextMonth = date('Y-m', strtotime($month . '-01 +1 month'));

// Indonesian month names
$bulan = array(
    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
    5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
    9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
);
$monthNum = (int)date('n', strtotime($month . '-01'));
$year = date('Y', strtotime($month . '-01'));
$monthNameId = $bulan[$monthNum] . ' ' . $year;

// Day names
$hariNames = array('Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu');

// todaySchedule is now array of schedules (multiple users per day)
$todaySchedules = array();
if ($todaySchedule && is_array($todaySchedule)) {
    if (isset($todaySchedule['id'])) {
        $todaySchedules = array($todaySchedule);
    } elseif (count($todaySchedule) > 0 && isset($todaySchedule[0]) && is_array($todaySchedule[0])) {
        $todaySchedules = $todaySchedule;
    }
}

// Check if today is user's turn
$isMyTurnToday = false;
if (!$isAdmin && count($todaySchedules) > 0) {
    foreach ($todaySchedules as $ts) {
        if (is_array($ts) && isset($ts['user_id']) && (int)$ts['user_id'] === $userId) {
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
            <h1 class="h4 mb-1">Halo, <?php echo htmlspecialchars($userName); ?>! 👋</h1>
            <div class="text-muted">
              <?php if ($isAdmin): ?>
                <span class="badge bg-danger">Admin</span> - Lihat semua jadwal
              <?php else: ?>
                Jadwal ronda Anda bulan ini
              <?php endif; ?>
            </div>
          </div>
          <div class="text-end">
            <?php if ($isCoordinator): ?>
              <a href="<?php echo htmlspecialchars($baseUrl); ?>/coordinator/requests" class="btn btn-sm btn-warning mb-2" title="Kelola request jadwal warga">
                <i class="bi bi-clipboard-check"></i> Approve Request
              </a>
            <?php endif; ?>
            <?php if (!$isAdmin): ?>
              <?php
              // Next month name
              $nextMonthNum = (int)date('n', strtotime('first day of next month'));
              $nextMonthYear = date('Y', strtotime('first day of next month'));
              $nextMonthName = $bulan[$nextMonthNum] . ' ' . $nextMonthYear;
              ?>
              <a href="<?php echo htmlspecialchars($baseUrl); ?>/requests" class="btn btn-sm btn-outline-primary mb-2" title="Request untuk <?php echo htmlspecialchars($nextMonthName); ?>">
                <i class="bi bi-calendar-plus"></i> Request Jadwal <?php echo htmlspecialchars($bulan[$nextMonthNum]); ?>
              </a>
            <?php endif; ?>
            <div class="small text-muted">Tanggal: <?php echo date('d M Y'); ?></div>
            <div class="small text-muted"><?php echo $hariNames[(int)date('w')]; ?></div>
          </div>
        </div>

        <?php if ($dbError): ?>
          <div class="alert alert-warning mt-3 mb-0">
            <div class="fw-semibold">Catatan Database</div>
            <div class="small"><?php echo htmlspecialchars($dbError); ?></div>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- Today's Schedule Alert -->
  <div class="col-12">
    <div class="card <?php echo $isMyTurnToday ? 'border-danger bg-danger bg-opacity-10' : 'card-soft'; ?>">
      <div class="card-body">
        <div class="d-flex align-items-start justify-content-between gap-3">
          <div>
            <h2 class="h5 mb-1">Jadwal Hari Ini</h2>
            <div class="text-muted"><?php echo date('d'); ?> <?php echo $bulan[(int)date('n')]; ?> <?php echo date('Y'); ?> (<?php echo $hariNames[(int)date('w')]; ?>)</div>
          </div>
          <?php if ($isMyTurnToday): ?>
            <span class="badge bg-danger">Giliran Anda!</span>
          <?php endif; ?>
        </div>

        <?php if (count($todaySchedules) === 0): ?>
          <div class="mt-3 text-muted">
            Belum ada jadwal untuk hari ini.
          </div>
        <?php else: ?>
          <div class="mt-3 p-3 bg-white border rounded-3 <?php echo $isMyTurnToday ? 'border-danger' : ''; ?>">
            <div class="fw-semibold">
              <?php if ($isMyTurnToday): ?>
                🚨 ANDA bertugas ronda malam ini!
              <?php endif; ?>
              <div class="mt-2">
                Yang bertugas: 
                <?php foreach ($todaySchedules as $ts): 
                  if (!is_array($ts)) continue;
                  $tsName = isset($ts['user_name']) && $ts['user_name'] ? $ts['user_name'] : (isset($ts['username']) ? $ts['username'] : '-');
                  $tsBlok = isset($ts['blok']) ? $ts['blok'] : '-';
                ?>
                  <span class="badge bg-primary me-1">
                    <?php echo htmlspecialchars($tsName); ?>
                    <small class="opacity-75">(<?php echo htmlspecialchars($tsBlok); ?>)</small>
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
          <a class="btn btn-sm btn-outline-secondary" href="?month=<?php echo $prevMonth; ?>">&larr; Sebelumnya</a>
          <strong class="text-primary"><?php echo htmlspecialchars($monthNameId); ?></strong>
          <a class="btn btn-sm btn-outline-secondary" href="?month=<?php echo $nextMonth; ?>">Berikutnya &rarr;</a>
        </div>
      </div>
    </div>
  </div>

  <div class="col-12 col-lg-7">
    <div class="card card-soft h-100">
      <div class="card-body">
        <h2 class="h5 mb-3">
          <?php if ($isAdmin): ?>
            Semua Jadwal - <?php echo htmlspecialchars($monthNameId); ?>
          <?php else: ?>
            Jadwal Ronda Saya - <?php echo htmlspecialchars($monthNameId); ?>
          <?php endif; ?>
        </h2>

        <?php if (count($schedules) === 0): ?>
          <div class="text-center text-muted py-4">
            <div class="mb-2"><i class="bi bi-calendar-x" style="font-size: 2rem;"></i></div>
            <?php if ($isAdmin): ?>
              <div>Belum ada jadwal bulan ini.</div>
              <a href="<?php echo htmlspecialchars($baseUrl); ?>/admin/schedules?month=<?php echo $month; ?>" class="btn btn-primary btn-sm mt-2">Generate Jadwal</a>
            <?php else: ?>
              <div>Tidak ada jadwal ronda untuk Anda bulan ini. 🎉</div>
            <?php endif; ?>
          </div>
        <?php else: 
          // Group schedules by date for admin view
          $groupedSchedules = array();
          foreach ($schedules as $s) {
            $date = $s['schedule_date'];
            if (!isset($groupedSchedules[$date])) {
              $groupedSchedules[$date] = array();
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
                  $rowClass = '';
                  if ($isToday) {
                    $rowClass = 'table-primary fw-bold';
                  } elseif ($isPast) {
                    $rowClass = 'text-muted';
                  }
                ?>
                  <tr class="<?php echo $rowClass; ?>">
                    <td>
                      <?php echo date('d', strtotime($date)); ?>
                      <?php if ($isToday): ?>
                        <span class="badge bg-success">Hari Ini</span>
                      <?php endif; ?>
                    </td>
                    <td><?php echo $hariNames[$dayNum]; ?></td>
                    <?php if ($isAdmin): ?>
                      <td>
                        <?php foreach ($daySchedules as $s): 
                          $sName = isset($s['user_name']) && $s['user_name'] ? $s['user_name'] : (isset($s['username']) ? $s['username'] : '-');
                          $sBlok = isset($s['blok']) ? $s['blok'] : '-';
                        ?>
                          <span class="badge bg-primary me-1">
                            <?php echo htmlspecialchars($sName); ?>
                            <small class="opacity-75">(<?php echo htmlspecialchars($sBlok); ?>)</small>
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
              Total: <?php echo count($schedules); ?> hari tugas bulan ini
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
            <?php foreach ($coordinators as $c): 
              $cName = isset($c['name']) ? $c['name'] : '';
              $cBlok = isset($c['blok']) ? $c['blok'] : '';
              $cPhone = isset($c['phone']) ? $c['phone'] : '';
            ?>
              <div class="p-2 bg-white border rounded">
                <div class="fw-semibold"><?php echo htmlspecialchars($cName); ?></div>
                <div class="small text-muted">Blok <?php echo htmlspecialchars($cBlok); ?></div>
                <?php if ($cPhone): ?>
                  <a href="tel:<?php echo htmlspecialchars($cPhone); ?>" class="small">
                    📞 <?php echo htmlspecialchars($cPhone); ?>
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
