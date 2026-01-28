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
  <h4 class="mb-0">Tambah Warga / Koordinator</h4>
  <a class="btn btn-outline-secondary" href="<?php echo htmlspecialchars($baseUrl); ?>/admin/users">
    <i class="bi bi-arrow-left"></i> Kembali
  </a>
</div>

<div class="card">
  <div class="card-body">
    <form method="post" action="<?php echo htmlspecialchars($baseUrl); ?>/admin/users/create" class="row g-3">
      <input type="hidden" name="_csrf" value="<?php echo htmlspecialchars($csrf); ?>">

      <!-- Role Selection -->
      <div class="col-12">
        <label class="form-label">Tipe <span class="text-danger">*</span></label>
        <div class="btn-group w-100" role="group" aria-label="Pilih tipe">
          <input type="radio" class="btn-check" name="user_type" id="type_user" value="user" autocomplete="off" checked>
          <label class="btn btn-outline-primary" for="type_user">
            <i class="bi bi-person"></i> Warga
          </label>
          <input type="radio" class="btn-check" name="user_type" id="type_coordinator" value="coordinator" autocomplete="off">
          <label class="btn btn-outline-success" for="type_coordinator">
            <i class="bi bi-person-badge"></i> Koordinator
          </label>
        </div>
      </div>

      <div class="col-md-6">
        <label for="name" class="form-label">Nama <span class="text-danger">*</span></label>
        <input type="text" class="form-control" id="name" name="name" required autocomplete="off">
      </div>

      <div class="col-md-3" id="blok_field">
        <label for="blok" class="form-label">Blok <span class="text-danger">*</span></label>
        <input type="text" class="form-control" id="blok" name="blok" autocomplete="off" placeholder="A1, B2, C3">
      </div>

      <div class="col-md-3">
        <label for="phone" class="form-label">No HP <span class="text-danger" id="phone_required">*</span></label>
        <input type="tel" class="form-control" id="phone" name="phone" autocomplete="off" placeholder="08xxxxxxxxxx">
      </div>

      <!-- Coordinator-only field: Area -->
      <div class="col-md-6" id="area_field" style="display: none;">
        <label for="area" class="form-label">Wilayah</label>
        <input type="text" class="form-control" id="area" name="area" autocomplete="off" placeholder="Blok A, RT 01, dll">
      </div>

      <div class="col-12" id="user_info">
        <div class="alert alert-info mb-0">
          <i class="bi bi-info-circle"></i> Username akan dibuat otomatis dari nama. Password default: <strong>password</strong>
        </div>
      </div>

      <div class="col-12" id="coordinator_info" style="display: none;">
        <div class="alert alert-success mb-0">
          <i class="bi bi-info-circle"></i> Koordinator akan ditambahkan ke daftar koordinator jadwal ronda.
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

<script>
document.addEventListener('DOMContentLoaded', function() {
  var typeUser = document.getElementById('type_user');
  var typeCoordinator = document.getElementById('type_coordinator');
  var blokField = document.getElementById('blok_field');
  var blokInput = document.getElementById('blok');
  var areaField = document.getElementById('area_field');
  var phoneRequired = document.getElementById('phone_required');
  var phoneInput = document.getElementById('phone');
  var userInfo = document.getElementById('user_info');
  var coordinatorInfo = document.getElementById('coordinator_info');

  function toggleFields() {
    if (typeCoordinator.checked) {
      // Coordinator mode
      blokField.style.display = 'none';
      blokInput.removeAttribute('required');
      blokInput.value = '';
      areaField.style.display = 'block';
      phoneRequired.style.display = 'none';
      phoneInput.removeAttribute('required');
      userInfo.style.display = 'none';
      coordinatorInfo.style.display = 'block';
    } else {
      // User mode
      blokField.style.display = 'block';
      blokInput.setAttribute('required', 'required');
      areaField.style.display = 'none';
      phoneRequired.style.display = 'inline';
      phoneInput.setAttribute('required', 'required');
      userInfo.style.display = 'block';
      coordinatorInfo.style.display = 'none';
    }
  }

  typeUser.addEventListener('change', toggleFields);
  typeCoordinator.addEventListener('change', toggleFields);

  // Initial state
  toggleFields();
});
</script>
