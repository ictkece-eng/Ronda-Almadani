<?php
/**
 * @var string $baseUrl
 * @var array $items
 * @var string $csrf
 */

$baseUrl = isset($baseUrl) ? $baseUrl : '';
$items = isset($items) ? $items : [];
$csrf = isset($csrf) ? $csrf : '';
?>

<?php include __DIR__ . '/../_nav.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0">Data Warga</h4>
  <a class="btn btn-primary" href="<?= htmlspecialchars($baseUrl) ?>/admin/users/create">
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
          <th class="text-end">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($items as $i => $it): ?>
        <?php if (($it['role'] ?? '') === 'admin') continue; // Skip admin ?>
        <tr>
          <td><?= $i + 1 ?></td>
          <td><?= htmlspecialchars((string)($it['name'] ?? '-')) ?></td>
          <td><span class="badge bg-secondary"><?= htmlspecialchars((string)($it['blok'] ?? '-')) ?></span></td>
          <td><?= htmlspecialchars((string)($it['phone'] ?? '-')) ?></td>
          <td class="text-end">
            <a class="btn btn-sm btn-outline-primary" href="<?= htmlspecialchars($baseUrl) ?>/admin/users/edit?id=<?= (int)$it['id'] ?>">
              <i class="bi bi-pencil"></i>
            </a>
            <form method="post" action="<?= htmlspecialchars($baseUrl) ?>/admin/users/delete" class="d-inline" onsubmit="return confirm('Hapus warga ini?');">
              <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf) ?>">
              <input type="hidden" name="id" value="<?= (int)$it['id'] ?>">
              <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
            </form>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <div class="text-muted small">Total: <?= count(array_filter($items, function($it) { return ($it['role'] ?? '') !== 'admin'; })) ?> warga</div>
<?php endif; ?>
