<?php

$title = 'Admin - Jadwal Ronda';
$items = isset($items) ? $items : [];
$csrf = isset($csrf) ? $csrf : '';

?>

<?php require __DIR__ . '/../_nav.php'; ?>

<div class="d-flex align-items-center justify-content-between gap-2 mb-3">
  <div>
    <h1 class="h4 mb-1">Jadwal Ronda</h1>
    <div class="text-muted">Kelola jadwal ronda untuk setiap warga.</div>
  </div>
  <div class="d-flex gap-2">
    <a class="btn btn-outline-secondary" href="<?= htmlspecialchars($baseUrl) ?>/admin">Dashboard</a>
    <a class="btn btn-primary" href="<?= htmlspecialchars($baseUrl) ?>/admin/schedules/create">Tambah</a>
  </div>
</div>

<div class="card card-soft">
  <div class="card-body">
    <?php if (count($items) === 0): ?>
      <div class="text-muted">Belum ada jadwal.</div>
    <?php else: ?>
      <div class="table-responsive">
        <table class="table table-sm align-middle">
          <thead>
            <tr>
              <th>Urutan</th>
              <th>Warga</th>
              <th>Hari</th>
              <th>Jam</th>
              <th>Catatan</th>
              <th style="width: 160px">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($items as $it): ?>
              <tr>
                <td><?= (int)$it['sort_order'] ?></td>
                <td>
                  <?php if (!empty($it['user_name'])): ?>
                    <span class="badge bg-primary"><?= htmlspecialchars((string)$it['user_name']) ?></span>
                  <?php elseif (!empty($it['username'])): ?>
                    <span class="badge bg-secondary"><?= htmlspecialchars((string)$it['username']) ?></span>
                  <?php else: ?>
                    <span class="text-muted">-</span>
                  <?php endif; ?>
                </td>
                <td class="fw-semibold"><?= htmlspecialchars((string)$it['day_name']) ?></td>
                <td><?= htmlspecialchars((string)$it['start_time']) ?> - <?= htmlspecialchars((string)$it['end_time']) ?></td>
                <td><?= htmlspecialchars((string)$it['notes']) ?></td>
                <td>
                  <div class="d-flex gap-2">
                    <a class="btn btn-sm btn-outline-primary" href="<?= htmlspecialchars($baseUrl) ?>/admin/schedules/edit?id=<?= (int)$it['id'] ?>">Edit</a>
                    <form method="post" action="<?= htmlspecialchars($baseUrl) ?>/admin/schedules/delete" onsubmit="return confirm('Hapus jadwal ini?');">
                      <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf) ?>">
                      <input type="hidden" name="id" value="<?= (int)$it['id'] ?>">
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
