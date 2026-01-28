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

<?php if (empty($items)): ?>
  <div class="alert alert-info">Belum ada warga.</div>
<?php else: ?>
  <div class="table-responsive">
    <table class="table table-striped table-hover align-middle">
      <thead class="table-dark">
        <tr>
          <th>#</th>
          <th>Nama</th>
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
          $blok = isset($it['blok']) && $it['blok'] ? $it['blok'] : '-';
          $phone = isset($it['phone']) && $it['phone'] ? $it['phone'] : '-';
        ?>
        <tr>
          <td><?php echo $num; ?></td>
          <td><?php echo htmlspecialchars($name); ?></td>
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
  <?php 
  $count = 0;
  foreach ($items as $it) {
    $role = isset($it['role']) ? $it['role'] : '';
    if ($role !== 'admin') $count++;
  }
  ?>
  <div class="text-muted small">Total: <?php echo $count; ?> warga</div>
<?php endif; ?>
