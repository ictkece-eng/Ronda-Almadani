<?php

// Admin navigation pills (simple, app-like)

$baseUrl = isset($baseUrl) ? $baseUrl : '';

$requestUri = isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '/';
$path = parse_url($requestUri, PHP_URL_PATH);
if (!$path) {
    $path = '/';
}

// Remove baseUrl prefix if present
if ($baseUrl !== '' && strpos($path, $baseUrl) === 0) {
    $path = substr($path, strlen($baseUrl));
    if ($path === '') {
        $path = '/';
    }
}

$active = function ($startsWith) use ($path) {
    return substr($path, 0, strlen($startsWith)) === $startsWith;
};

?>

<div class="mb-3">
  <ul class="nav nav-pills flex-wrap gap-2">
    <li class="nav-item">
      <a class="nav-link <?= $active('/admin') && !$active('/admin/schedules') && !$active('/admin/coordinators') && !$active('/admin/users') ? 'active' : '' ?>" href="<?= htmlspecialchars($baseUrl) ?>/admin">Dashboard</a>
    </li>
    <li class="nav-item">
      <a class="nav-link <?= $active('/admin/users') ? 'active' : '' ?>" href="<?= htmlspecialchars($baseUrl) ?>/admin/users">Users</a>
    </li>
    <li class="nav-item">
      <a class="nav-link <?= $active('/admin/schedules') ? 'active' : '' ?>" href="<?= htmlspecialchars($baseUrl) ?>/admin/schedules">Jadwal</a>
    </li>
    <li class="nav-item">
      <a class="nav-link <?= $active('/admin/coordinators') ? 'active' : '' ?>" href="<?= htmlspecialchars($baseUrl) ?>/admin/coordinators">Koordinator</a>
    </li>
    <li class="nav-item ms-auto">
      <a class="nav-link" href="<?= htmlspecialchars($baseUrl) ?>/">Beranda</a>
    </li>
  </ul>
</div>
