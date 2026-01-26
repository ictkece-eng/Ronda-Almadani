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
  <h4 class="mb-0">Edit Warga</h4>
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
        <label for="name" class="form-label">Nama <span class="text-danger">*</span></label>
        <input type="text" class="form-control" id="name" name="name" required autocomplete="off"
               value="<?= htmlspecialchars((string)($item['name'] ?? '')) ?>">
      </div>

      <div class="col-md-3">
        <label for="blok" class="form-label">Blok <span class="text-danger">*</span></label>
        <input type="text" class="form-control" id="blok" name="blok" required autocomplete="off"
               value="<?= htmlspecialchars((string)($item['blok'] ?? '')) ?>" placeholder="A1, B2, C3">
      </div>

      <div class="col-md-3">
        <label for="phone" class="form-label">No HP <span class="text-danger">*</span></label>
        <input type="tel" class="form-control" id="phone" name="phone" required autocomplete="off"
               value="<?= htmlspecialchars((string)($item['phone'] ?? '')) ?>" placeholder="08xxxxxxxxxx">
      </div>

      <div class="col-12">
        <button type="submit" class="btn btn-primary">
          <i class="bi bi-check-lg"></i> Update
        </button>
      </div>
    </form>
  </div>
</div>
