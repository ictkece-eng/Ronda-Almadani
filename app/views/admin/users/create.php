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
  <h4 class="mb-0">Tambah Warga</h4>
  <a class="btn btn-outline-secondary" href="<?php echo htmlspecialchars($baseUrl); ?>/admin/users">
    <i class="bi bi-arrow-left"></i> Kembali
  </a>
</div>

<div class="card">
  <div class="card-body">
    <form method="post" action="<?php echo htmlspecialchars($baseUrl); ?>/admin/users/create" class="row g-3">
      <input type="hidden" name="_csrf" value="<?php echo htmlspecialchars($csrf); ?>">

      <div class="col-md-6">
        <label for="name" class="form-label">Nama <span class="text-danger">*</span></label>
        <input type="text" class="form-control" id="name" name="name" required autocomplete="off">
      </div>

      <div class="col-md-3">
        <label for="blok" class="form-label">Blok <span class="text-danger">*</span></label>
        <input type="text" class="form-control" id="blok" name="blok" required autocomplete="off" placeholder="A1, B2, C3">
      </div>

      <div class="col-md-3">
        <label for="phone" class="form-label">No HP <span class="text-danger">*</span></label>
        <input type="tel" class="form-control" id="phone" name="phone" required autocomplete="off" placeholder="08xxxxxxxxxx">
      </div>

      <!-- Coordinator Checkbox -->
      <div class="col-12">
        <div class="form-check form-switch">
          <input class="form-check-input" type="checkbox" role="switch" id="is_coordinator" name="is_coordinator" value="1">
          <label class="form-check-label" for="is_coordinator">
            <i class="bi bi-person-badge"></i> Jadikan sebagai Koordinator
          </label>
        </div>
        <small class="text-muted">Koordinator dapat mengatur jadwal ronda dan juga ikut dalam jadwal ronda.</small>
      </div>

      <div class="col-12">
        <div class="alert alert-info mb-0">
          <i class="bi bi-info-circle"></i> Username akan dibuat otomatis dari nama. Password default: <strong>password</strong>
        </div>
      </div>

      <div class="col-12">
        <button type="submit" class="btn btn-primary">
          <i class="bi bi-check-lg"></i> Simpan
        </button>
      </div>
    </form>
  </div>
</div>
