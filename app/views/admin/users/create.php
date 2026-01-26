<?php
/**
 * @var string $baseUrl
 * @var string $csrf
 */

$baseUrl = isset($baseUrl) ? $baseUrl : '';
$csrf = isset($csrf) ? $csrf : '';
?>

<?php include __DIR__ . '/../_nav.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0">Tambah User</h4>
  <a class="btn btn-outline-secondary" href="<?= htmlspecialchars($baseUrl) ?>/admin/users">
    <i class="bi bi-arrow-left"></i> Kembali
  </a>
</div>

<div class="card">
  <div class="card-body">
    <form method="post" action="<?= htmlspecialchars($baseUrl) ?>/admin/users/create" class="row g-3">
      <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf) ?>">

      <div class="col-md-6">
        <label for="username" class="form-label">Username <span class="text-danger">*</span></label>
        <input type="text" class="form-control" id="username" name="username" required autocomplete="off" pattern="[a-zA-Z0-9_]+" title="Hanya huruf, angka, underscore">
        <div class="form-text">Huruf, angka, underscore saja</div>
      </div>

      <div class="col-md-6">
        <label for="name" class="form-label">Nama Lengkap</label>
        <input type="text" class="form-control" id="name" name="name" autocomplete="off">
      </div>

      <div class="col-md-6">
        <label for="blok" class="form-label">Blok Rumah</label>
        <input type="text" class="form-control" id="blok" name="blok" autocomplete="off" placeholder="Contoh: A, B, C">
        <div class="form-text">Blok perumahan warga</div>
      </div>

      <div class="col-md-6">
        <label for="phone" class="form-label">No HP</label>
        <input type="tel" class="form-control" id="phone" name="phone" autocomplete="off" placeholder="08xxxxxxxxxx">
      </div>

      <div class="col-md-6">
        <label for="role" class="form-label">Role</label>
        <select class="form-select" id="role" name="role">
          <option value="user" selected>User (Warga)</option>
          <option value="admin">Admin</option>
        </select>
      </div>

      <div class="col-md-6">
        <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
        <input type="password" class="form-control" id="password" name="password" required minlength="6" autocomplete="new-password">
        <div class="form-text">Minimal 6 karakter</div>
      </div>

      <div class="col-12">
        <button type="submit" class="btn btn-primary">
          <i class="bi bi-check-lg"></i> Simpan
        </button>
      </div>
    </form>
  </div>
</div>
