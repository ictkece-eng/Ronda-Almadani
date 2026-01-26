<?php
/**
 * @var string $baseUrl
 * @var array $item
 * @var string $csrf
 */

$baseUrl = isset($baseUrl) ? $baseUrl : '';
$item = isset($item) ? $item : [];
$csrf = isset($csrf) ? $csrf : '';
?>

<?php include __DIR__ . '/../_nav.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0">Edit User</h4>
  <a class="btn btn-outline-secondary" href="<?= htmlspecialchars($baseUrl) ?>/admin/users">
    <i class="bi bi-arrow-left"></i> Kembali
  </a>
</div>

<div class="card">
  <div class="card-body">
    <form method="post" action="<?= htmlspecialchars($baseUrl) ?>/admin/users/edit" class="row g-3">
      <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf) ?>">
      <input type="hidden" name="id" value="<?= (int)($item['id'] ?? 0) ?>">

      <div class="col-md-6">
        <label for="username" class="form-label">Username <span class="text-danger">*</span></label>
        <input type="text" class="form-control" id="username" name="username" required autocomplete="off" 
               pattern="[a-zA-Z0-9_]+" title="Hanya huruf, angka, underscore"
               value="<?= htmlspecialchars((string)($item['username'] ?? '')) ?>">
      </div>

      <div class="col-md-6">
        <label for="name" class="form-label">Nama Lengkap</label>
        <input type="text" class="form-control" id="name" name="name" autocomplete="off"
               value="<?= htmlspecialchars((string)($item['name'] ?? '')) ?>">
      </div>

      <div class="col-md-6">
        <label for="blok" class="form-label">Blok Rumah</label>
        <input type="text" class="form-control" id="blok" name="blok" autocomplete="off"
               value="<?= htmlspecialchars((string)($item['blok'] ?? '')) ?>" placeholder="Contoh: A, B, C">
        <div class="form-text">Blok perumahan warga</div>
      </div>

      <div class="col-md-6">
        <label for="phone" class="form-label">No HP</label>
        <input type="tel" class="form-control" id="phone" name="phone" autocomplete="off"
               value="<?= htmlspecialchars((string)($item['phone'] ?? '')) ?>" placeholder="08xxxxxxxxxx">
      </div>

      <div class="col-md-6">
        <label for="role" class="form-label">Role</label>
        <select class="form-select" id="role" name="role">
          <option value="user" <?= ($item['role'] ?? '') !== 'admin' ? 'selected' : '' ?>>User (Warga)</option>
          <option value="admin" <?= ($item['role'] ?? '') === 'admin' ? 'selected' : '' ?>>Admin</option>
        </select>
      </div>

      <div class="col-md-6">
        <label for="password" class="form-label">Password Baru</label>
        <input type="password" class="form-control" id="password" name="password" minlength="6" autocomplete="new-password">
        <div class="form-text">Kosongkan jika tidak ingin mengubah password</div>
      </div>

      <div class="col-12">
        <button type="submit" class="btn btn-primary">
          <i class="bi bi-check-lg"></i> Update
        </button>
      </div>
    </form>
  </div>
</div>
