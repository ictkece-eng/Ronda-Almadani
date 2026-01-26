<?php

$title = 'Edit Jadwal';
$item = isset($item) ? $item : [];
$csrf = isset($csrf) ? $csrf : '';

?>

<?php require __DIR__ . '/../_nav.php'; ?>

<div class="d-flex align-items-center justify-content-between gap-2 mb-3">
  <div>
    <h1 class="h4 mb-1">Edit Jadwal</h1>
    <div class="text-muted">Update jadwal ronda.</div>
  </div>
  <a class="btn btn-outline-secondary" href="<?= htmlspecialchars($baseUrl) ?>/admin/schedules">Kembali</a>
</div>

<div class="card card-soft">
  <div class="card-body">
    <form method="post" action="<?= htmlspecialchars($baseUrl) ?>/admin/schedules/edit" class="row g-3">
      <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf) ?>">
      <input type="hidden" name="id" value="<?= (int)$item['id'] ?>">

      <div class="col-12 col-md-3">
        <label class="form-label">Urutan</label>
        <input class="form-control" name="sort_order" type="number" value="<?= (int)$item['sort_order'] ?>">
      </div>

      <div class="col-12 col-md-3">
        <label class="form-label">Hari</label>
        <input class="form-control" name="day_name" value="<?= htmlspecialchars((string)$item['day_name']) ?>" required>
      </div>

      <div class="col-6 col-md-3">
        <label class="form-label">Jam Mulai</label>
        <input class="form-control" name="start_time" value="<?= htmlspecialchars((string)$item['start_time']) ?>" required>
      </div>

      <div class="col-6 col-md-3">
        <label class="form-label">Jam Selesai</label>
        <input class="form-control" name="end_time" value="<?= htmlspecialchars((string)$item['end_time']) ?>" required>
      </div>

      <div class="col-12">
        <label class="form-label">Catatan</label>
        <input class="form-control" name="notes" value="<?= htmlspecialchars((string)$item['notes']) ?>" placeholder="Shift 1 (opsional)">
      </div>

      <div class="col-12">
        <button class="btn btn-primary" type="submit">Update</button>
      </div>
    </form>
  </div>
</div>
