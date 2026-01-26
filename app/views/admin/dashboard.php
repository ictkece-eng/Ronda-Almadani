<?php

$title = 'Dashboard Admin';

?>

<div class="row g-3">
  <div class="col-12">
    <div class="card card-soft">
      <div class="card-body">
        <h1 class="h4 mb-1">Dashboard Admin</h1>
        <div class="text-muted">Halaman ini sudah diproteksi role <code>admin</code>.</div>
      </div>
    </div>
  </div>

  <div class="col-12">
    <?php require __DIR__ . '/_nav.php'; ?>
  </div>

  <div class="col-12 col-lg-6">
    <div class="card card-soft h-100">
      <div class="card-body">
        <h2 class="h6">Yang tersedia sekarang</h2>
        <ul class="mb-0">
          <li>Login admin & logout</li>
          <li>Beranda: jadwal ronda + koordinator ronda</li>
          <li>CRUD jadwal ronda</li>
          <li>CRUD koordinator ronda</li>
        </ul>
      </div>
    </div>
  </div>

  <div class="col-12 col-lg-6">
    <div class="card card-soft h-100">
      <div class="card-body">
        <h2 class="h6">Aksi cepat</h2>
        <div class="d-flex gap-2 flex-wrap">
          <a class="btn btn-outline-primary" href="<?php echo htmlspecialchars($baseUrl); ?>/">Lihat Beranda</a>
          <a class="btn btn-outline-primary" href="<?php echo htmlspecialchars($baseUrl); ?>/admin/schedules">Kelola Jadwal</a>
          <a class="btn btn-outline-primary" href="<?php echo htmlspecialchars($baseUrl); ?>/admin/coordinators">Kelola Koordinator</a>
          <a class="btn btn-outline-danger" href="<?php echo htmlspecialchars($baseUrl); ?>/logout">Logout</a>
        </div>
      </div>
    </div>
  </div>
</div>
