<?php

$title = 'Tambah Jadwal';
$csrf = isset($csrf) ? $csrf : '';
$users = isset($users) ? $users : [];

?>

<?php require __DIR__ . '/../_nav.php'; ?>

<div class="d-flex align-items-center justify-content-between gap-2 mb-3">
  <div>
    <h1 class="h4 mb-1">Tambah Jadwal</h1>
    <div class="text-muted">Buat jadwal ronda baru untuk warga.</div>
  </div>
  <a class="btn btn-outline-secondary" href="<?= htmlspecialchars($baseUrl) ?>/admin/schedules">Kembali</a>
</div>

<div class="card card-soft">
  <div class="card-body">
    <form method="post" action="<?= htmlspecialchars($baseUrl) ?>/admin/schedules/create" class="row g-3">
      <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf) ?>">

      <div class="col-12 col-md-6">
        <label class="form-label">Warga (Pemilik Jadwal) <span class="text-danger">*</span></label>
        <select class="form-select" name="user_id" required>
          <option value="">-- Pilih Warga --</option>
          <?php foreach ($users as $u): ?>
            <option value="<?= (int)$u['id'] ?>">
              <?= htmlspecialchars((string)($u['name'] ?: $u['username'])) ?>
            </option>
          <?php endforeach; ?>
        </select>
        <div class="form-text">Jadwal akan tampil di akun warga yang dipilih</div>
      </div>

      <div class="col-12 col-md-3">
        <label class="form-label">Urutan</label>
        <input class="form-control" name="sort_order" type="number" value="0">
      </div>

      <div class="col-12 col-md-3">
        <label class="form-label">Hari <span class="text-danger">*</span></label>
        <input class="form-control" name="day_name" placeholder="Senin" required>
      </div>

      <div class="col-6 col-md-3">
        <label class="form-label">Jam Mulai <span class="text-danger">*</span></label>
        <input class="form-control" name="start_time" placeholder="22:00" required>
      </div>

      <div class="col-6 col-md-3">
        <label class="form-label">Jam Selesai <span class="text-danger">*</span></label>
        <input class="form-control" name="end_time" placeholder="02:00" required>
      </div>

      <div class="col-12 col-md-6">
        <label class="form-label">Catatan</label>
        <input class="form-control" name="notes" placeholder="Shift 1 (opsional)">
      </div>

      <div class="col-12">
        <button class="btn btn-primary" type="submit">Simpan</button>
      </div>
    </form>
  </div>
</div>
