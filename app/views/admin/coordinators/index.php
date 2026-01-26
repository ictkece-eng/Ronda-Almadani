<?php

$title = 'Admin - Koordinator Ronda';
$items = isset($items) ? $items : array();
$csrf = isset($csrf) ? $csrf : '';

?>

<?php require __DIR__ . '/../_nav.php'; ?>

<div class="d-flex align-items-center justify-content-between gap-2 mb-3">
  <div>
    <h1 class="h4 mb-1">Koordinator Ronda</h1>
    <div class="text-muted">Kelola koordinator ronda.</div>
  </div>
  <div class="d-flex gap-2">
    <a class="btn btn-outline-secondary" href="<?php echo htmlspecialchars($baseUrl); ?>/admin">Dashboard</a>
    <a class="btn btn-primary" href="<?php echo htmlspecialchars($baseUrl); ?>/admin/coordinators/create">Tambah</a>
  </div>
</div>

<div class="card card-soft">
  <div class="card-body">
    <?php if (count($items) === 0): ?>
      <div class="text-muted">Belum ada koordinator.</div>
    <?php else: ?>
      <div class="table-responsive">
        <table class="table table-sm align-middle">
          <thead>
            <tr>
              <th>Nama</th>
              <th>Wilayah</th>
              <th>Kontak</th>
              <th style="width: 160px">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($items as $it): 
              $name = isset($it['name']) ? $it['name'] : '';
              $area = isset($it['area']) ? $it['area'] : '';
              $phone = isset($it['phone']) ? $it['phone'] : '';
              $id = isset($it['id']) ? (int)$it['id'] : 0;
            ?>
              <tr>
                <td class="fw-semibold"><?php echo htmlspecialchars($name); ?></td>
                <td><?php echo htmlspecialchars($area); ?></td>
                <td><?php echo htmlspecialchars($phone); ?></td>
                <td>
                  <div class="d-flex gap-2">
                    <a class="btn btn-sm btn-outline-primary" href="<?php echo htmlspecialchars($baseUrl); ?>/admin/coordinators/edit?id=<?php echo $id; ?>">Edit</a>
                    <form method="post" action="<?php echo htmlspecialchars($baseUrl); ?>/admin/coordinators/delete" onsubmit="return confirm('Hapus koordinator ini?');">
                      <input type="hidden" name="_csrf" value="<?php echo htmlspecialchars($csrf); ?>">
                      <input type="hidden" name="id" value="<?php echo $id; ?>">
                      <button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button>
                    </form>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</div>
