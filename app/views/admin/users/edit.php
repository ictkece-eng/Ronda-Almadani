<?php
/**
 * @var string $baseUrl
 * @var array $item
 * @var string $csrf
 */

$baseUrl = isset($baseUrl) ? $baseUrl : '';
$item = isset($item) ? $item : array();
$csrf = isset($csrf) ? $csrf : '';

$itemId = isset($item['id']) ? (int)$item['id'] : 0;
$itemName = isset($item['name']) ? $item['name'] : '';
$itemBlok = isset($item['blok']) ? $item['blok'] : '';
$itemPhone = isset($item['phone']) ? $item['phone'] : '';
$itemRole = isset($item['role']) ? $item['role'] : 'user';
$isCoordinator = $itemRole === 'coordinator';
?>

<?php include __DIR__ . '/../_nav.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0">Edit Warga</h4>
  <a class="btn btn-outline-secondary" href="<?php echo htmlspecialchars($baseUrl); ?>/admin/users">
    <i class="bi bi-arrow-left"></i> Kembali
  </a>
</div>

<div class="card">
  <div class="card-body">
    <form method="post" action="<?php echo htmlspecialchars($baseUrl); ?>/admin/users/edit" class="row g-3">
      <input type="hidden" name="_csrf" value="<?php echo htmlspecialchars($csrf); ?>">
      <input type="hidden" name="id" value="<?php echo $itemId; ?>">

      <div class="col-md-6">
        <label for="name" class="form-label">Nama <span class="text-danger">*</span></label>
        <input type="text" class="form-control" id="name" name="name" required
               value="<?php echo htmlspecialchars($itemName); ?>">
      </div>

      <div class="col-md-3">
        <label for="blok" class="form-label">Blok <span class="text-danger">*</span></label>
        <input type="text" class="form-control" id="blok" name="blok" required
               value="<?php echo htmlspecialchars($itemBlok); ?>" placeholder="A1, B2, C3">
      </div>

      <div class="col-md-3">
        <label for="phone" class="form-label">No HP <span class="text-danger">*</span></label>
        <input type="tel" class="form-control" id="phone" name="phone" required
               value="<?php echo htmlspecialchars($itemPhone); ?>" placeholder="08xxxxxxxxxx">
      </div>

      <!-- Coordinator Checkbox -->
      <div class="col-12">
        <div class="form-check form-switch">
          <input class="form-check-input" type="checkbox" role="switch" id="is_coordinator" name="is_coordinator" value="1"<?php echo $isCoordinator ? ' checked' : ''; ?>>
          <label class="form-check-label" for="is_coordinator">
            <i class="bi bi-person-badge"></i> Jadikan sebagai Koordinator
          </label>
        </div>
        <small class="text-muted">Koordinator dapat mengatur jadwal ronda dan juga ikut dalam jadwal ronda.</small>
      </div>

      <div class="col-12">
        <button type="submit" class="btn btn-primary">
          <i class="bi bi-check-lg"></i> Simpan
        </button>
      </div>
    </form>
  </div>
</div>
