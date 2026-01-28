<?php
/**
 * @var string $baseUrl
 * @var array $items
 * @var string $csrf
 */

$baseUrl = isset($baseUrl) ? $baseUrl : '';
$items = isset($items) ? $items : array();
$csrf = isset($csrf) ? $csrf : '';
?>

<?php include __DIR__ . '/../_nav.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0">Data Warga</h4>
  <a class="btn btn-primary" href="<?php echo htmlspecialchars($baseUrl); ?>/admin/users/create">
    <i class="bi bi-plus-lg"></i> Tambah Warga
  </a>
</div>

<!-- Search Box -->
<div class="card mb-3">
  <div class="card-body py-2">
    <div class="row align-items-center">
      <div class="col">
        <div class="input-group">
          <span class="input-group-text bg-white border-end-0">
            <i class="bi bi-search"></i>
          </span>
          <input type="text" class="form-control border-start-0" id="searchInput" placeholder="Cari nama warga..." autocomplete="off">
          <button type="button" class="btn btn-outline-secondary" id="clearSearch" style="display: none;">
            <i class="bi bi-x-lg"></i>
          </button>
        </div>
      </div>
    </div>
  </div>
</div>

<?php if (empty($items)): ?>
  <div class="alert alert-info">Belum ada warga.</div>
<?php else: ?>
  <div class="table-responsive">
    <table class="table table-striped table-hover align-middle">
      <thead class="table-dark">
        <tr>
          <th>#</th>
          <th>Nama</th>
          <th>Username</th>
          <th>Blok</th>
          <th>No HP</th>
          <th>Role</th>
          <th class="text-end">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php 
        $num = 0;
        foreach ($items as $it): 
          $role = isset($it['role']) ? $it['role'] : '';
          if ($role === 'admin') continue; // Skip admin
          $num++;
          $name = isset($it['name']) && $it['name'] ? $it['name'] : '-';
          $username = isset($it['username']) && $it['username'] ? $it['username'] : '-';
          $blok = isset($it['blok']) && $it['blok'] ? $it['blok'] : '-';
          $phone = isset($it['phone']) && $it['phone'] ? $it['phone'] : '-';
        ?>
        <tr>
          <td><?php echo $num; ?></td>
          <td><?php echo htmlspecialchars($name); ?></td>
          <td><code class="text-primary"><?php echo htmlspecialchars($username); ?></code></td>
          <td><span class="badge bg-secondary"><?php echo htmlspecialchars($blok); ?></span></td>
          <td><?php echo htmlspecialchars($phone); ?></td>
          <td>
            <?php if ($role === 'coordinator'): ?>
              <span class="badge bg-success"><i class="bi bi-person-badge"></i> Koordinator</span>
            <?php else: ?>
              <span class="badge bg-primary"><i class="bi bi-person"></i> Warga</span>
            <?php endif; ?>
          </td>
          <td class="text-end">
            <a class="btn btn-sm btn-outline-primary" href="<?php echo htmlspecialchars($baseUrl); ?>/admin/users/edit?id=<?php echo (int)$it['id']; ?>">
              <i class="bi bi-pencil"></i>
            </a>
            <form method="post" action="<?php echo htmlspecialchars($baseUrl); ?>/admin/users/delete" class="d-inline" onsubmit="return confirm('Hapus warga ini?');">
              <input type="hidden" name="_csrf" value="<?php echo htmlspecialchars($csrf); ?>">
              <input type="hidden" name="id" value="<?php echo (int)$it['id']; ?>">
              <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
            </form>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <!-- No results message (hidden by default) -->
  <div id="noResults" class="alert alert-warning" style="display: none;">
    <i class="bi bi-exclamation-circle"></i> Tidak ada warga yang cocok dengan pencarian.
  </div>
  <?php 
  $count = 0;
  foreach ($items as $it) {
    $role = isset($it['role']) ? $it['role'] : '';
    if ($role !== 'admin') $count++;
  }
  ?>
  <div class="text-muted small">Total: <span id="visibleCount"><?php echo $count; ?></span> warga</div>
<?php endif; ?>

<script>
document.addEventListener('DOMContentLoaded', function() {
  var searchInput = document.getElementById('searchInput');
  var clearBtn = document.getElementById('clearSearch');
  var table = document.querySelector('table');
  var noResults = document.getElementById('noResults');
  var visibleCountEl = document.getElementById('visibleCount');
  
  if (!searchInput || !table) return;
  
  var rows = table.querySelectorAll('tbody tr');
  
  function doSearch() {
    var query = searchInput.value.toLowerCase().trim();
    var visibleCount = 0;
    
    // Show/hide clear button
    if (clearBtn) {
      clearBtn.style.display = query ? 'block' : 'none';
    }
    
    rows.forEach(function(row) {
      var nameCell = row.querySelector('td:nth-child(2)');
      var blokCell = row.querySelector('td:nth-child(3)');
      var phoneCell = row.querySelector('td:nth-child(4)');
      
      if (nameCell && blokCell && phoneCell) {
        var name = nameCell.textContent.toLowerCase();
        var blok = blokCell.textContent.toLowerCase();
        var phone = phoneCell.textContent.toLowerCase();
        
        if (name.indexOf(query) !== -1 || blok.indexOf(query) !== -1 || phone.indexOf(query) !== -1) {
          row.style.display = '';
          visibleCount++;
        } else {
          row.style.display = 'none';
        }
      }
    });
    
    // Show no results message
    if (noResults) {
      noResults.style.display = (visibleCount === 0 && query !== '') ? 'block' : 'none';
    }
    
    // Update visible count
    if (visibleCountEl) {
      visibleCountEl.textContent = visibleCount;
    }
  }
  
  searchInput.addEventListener('input', doSearch);
  searchInput.addEventListener('keyup', doSearch);
  
  if (clearBtn) {
    clearBtn.addEventListener('click', function() {
      searchInput.value = '';
      doSearch();
      searchInput.focus();
    });
  }
});
</script>
