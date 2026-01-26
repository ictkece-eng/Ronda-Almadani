<?php

$title = 'Edit Koordinator';
$item = isset($item) ? $item : [];
$csrf = isset($csrf) ? $csrf : '';

?>

<?php require __DIR__ . '/../_nav.php'; ?>

<div class="d-flex align-items-center justify-content-between gap-2 mb-3">
  <div>
    <h1 class="h4 mb-1">Edit Koordinator</h1>
    <div class="text-muted">Update data koordinator ronda.</div>
  </div>
  <a class="btn btn-outline-secondary" href="<?= htmlspecialchars($baseUrl) ?>/admin/coordinators">Kembali</a>
</div>

<div class="card card-soft">
  <div class="card-body">
    <form method="post" action="<?= htmlspecialchars($baseUrl) ?>/admin/coordinators/edit" class="row g-3">
      <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf) ?>">
      <input type="hidden" name="id" value="<?= (int)$item['id'] ?>">

      <div class="col-12 col-md-6">
        <label class="form-label">Nama</label>
        <input class="form-control" name="name" value="<?= htmlspecialchars((string)$item['name']) ?>" required>
      </div>

      <div class="col-12 col-md-6">
        <label class="form-label">Kontak (HP)</label>
        <input class="form-control" name="phone" value="<?= htmlspecialchars((string)$item['phone']) ?>" placeholder="0812xxxx">
      </div>

      <div class="col-12">
        <label class="form-label">Wilayah</label>
        <input class="form-control" name="area" value="<?= htmlspecialchars((string)$item['area']) ?>" placeholder="Blok A">
      </div>

      <div class="col-12">
        <button class="btn btn-primary" type="submit">Update</button>
      </div>
    </form>
  </div>
</div>
