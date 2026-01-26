<?php
$title = 'Ajukan Request Jadwal';
$csrf = isset($csrf) ? $csrf : '';
$user = isset($user) ? $user : null;

$userName = $user && isset($user['name']) && $user['name'] !== '' ? $user['name'] : ($user && isset($user['username']) ? $user['username'] : 'User');

// Minimum date = tomorrow
$minDate = date('Y-m-d', strtotime('+1 day'));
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
  <div class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-6">
      <div class="card card-soft">
        <div class="card-header">
          <h5 class="mb-0"><i class="bi bi-calendar-plus"></i> Ajukan Request Jadwal Ronda</h5>
        </div>
        <div class="card-body">
          <form method="post" action="<?= htmlspecialchars($baseUrl) ?>/requests/store">
            <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf) ?>">

            <div class="mb-3">
              <label for="requested_date" class="form-label">Tanggal yang Diinginkan <span class="text-danger">*</span></label>
              <input type="date" class="form-control" id="requested_date" name="requested_date" 
                     min="<?= $minDate ?>" required>
              <div class="form-text">Pilih tanggal di masa depan untuk bertugas ronda.</div>
            </div>

            <div class="mb-4">
              <label for="reason" class="form-label">Alasan (Opsional)</label>
              <textarea class="form-control" id="reason" name="reason" rows="3" 
                        placeholder="Contoh: Saya ingin tukar jadwal dengan tanggal ini"></textarea>
              <div class="form-text">Berikan alasan jika diperlukan.</div>
            </div>

            <div class="d-flex gap-2">
              <button type="submit" class="btn btn-primary">
                <i class="bi bi-send"></i> Kirim Request
              </button>
              <a href="<?= htmlspecialchars($baseUrl) ?>/requests" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
              </a>
            </div>
          </form>
        </div>
      </div>

      <div class="card card-soft mt-3">
        <div class="card-body">
          <h6 class="text-muted mb-2"><i class="bi bi-info-circle"></i> Informasi</h6>
          <ul class="mb-0 small text-muted">
            <li>Request akan ditinjau oleh koordinator/admin.</li>
            <li>Anda akan melihat status request di halaman ini.</li>
            <li>Jika disetujui, jadwal akan otomatis ditambahkan.</li>
            <li>Anda bisa membatalkan request selama masih berstatus "Menunggu".</li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</div>
