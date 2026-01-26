<?php

use App\Core\Auth;
use App\Core\Flash;

$appName = isset($appName) ? $appName : 'Ronda Almadani';
$title = isset($title) ? $title : $appName;

$flashSuccess = Flash::get('success');
$flashError = Flash::get('error');

$user = Auth::user();
$role = Auth::role();

?><!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#0d6efd">
  <title><?php echo htmlspecialchars($title); ?></title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

  <style>
    body { background: #f6f7fb; }
    .app-shell { max-width: 980px; }
    .bottom-nav { position: sticky; bottom: 0; z-index: 1020; }
    .card-soft { border: 0; box-shadow: 0 10px 20px rgba(10, 20, 40, 0.06); }
    .badge-soft { background: rgba(13,110,253,0.12); color: #0d6efd; }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container app-shell">
    <a class="navbar-brand fw-semibold" href="<?php echo htmlspecialchars($baseUrl); ?>/"><?php echo htmlspecialchars($appName); ?></a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#topNav" aria-controls="topNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="topNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="<?php echo htmlspecialchars($baseUrl); ?>/">Beranda</a></li>
        <?php if (!$user): ?>
          <li class="nav-item"><a class="nav-link" href="<?php echo htmlspecialchars($baseUrl); ?>/login">Login User</a></li>
          <li class="nav-item"><a class="nav-link" href="<?php echo htmlspecialchars($baseUrl); ?>/login">Login</a></li>
        <?php else: ?>
          <?php if ($role === 'admin'): ?>
            <li class="nav-item"><a class="nav-link" href="<?php echo htmlspecialchars($baseUrl); ?>/admin">Dashboard</a></li>
          <?php endif; ?>
          <li class="nav-item"><a class="nav-link" href="<?php echo htmlspecialchars($baseUrl); ?>/logout">Logout</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<main class="container app-shell py-4">
  <?php if ($flashSuccess): ?>
    <div class="alert alert-success"><?php echo htmlspecialchars($flashSuccess); ?></div>
  <?php endif; ?>
  <?php if ($flashError): ?>
    <div class="alert alert-danger"><?php echo htmlspecialchars($flashError); ?></div>
  <?php endif; ?>

  <?php if ($user): ?>
    <div class="mb-3">
      <?php
      $username = isset($user['username']) ? $user['username'] : '';
      $roleDisplay = $role ? $role : '';
      ?>
      <span class="badge rounded-pill badge-soft">Login sebagai: <?php echo htmlspecialchars($username); ?> (<?php echo htmlspecialchars($roleDisplay); ?>)</span>
    </div>
  <?php endif; ?>

  <?php require $contentView; ?>
</main>

<div class="bottom-nav bg-white border-top">
  <div class="container app-shell py-2">
    <div class="d-flex justify-content-around">
      <a class="btn btn-sm btn-outline-primary" href="<?php echo htmlspecialchars($baseUrl); ?>/">Beranda</a>
      <?php if (!$user): ?>
        <a class="btn btn-sm btn-outline-primary" href="<?php echo htmlspecialchars($baseUrl); ?>/login">User</a>
        <a class="btn btn-sm btn-outline-primary" href="<?php echo htmlspecialchars($baseUrl); ?>/login">Login</a>
      <?php else: ?>
        <?php if ($role === 'admin'): ?>
          <a class="btn btn-sm btn-outline-primary" href="<?php echo htmlspecialchars($baseUrl); ?>/admin">Dashboard</a>
        <?php endif; ?>
        <a class="btn btn-sm btn-outline-danger" href="<?php echo htmlspecialchars($baseUrl); ?>/logout">Logout</a>
      <?php endif; ?>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
