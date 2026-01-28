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
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

  <style>
    :root {
      --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      --success-gradient: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
      --warning-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
      --info-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
      --dark-gradient: linear-gradient(135deg, #232526 0%, #414345 100%);
    }
    
    body { 
      background: linear-gradient(135deg, #f5f7fa 0%, #e4e8ec 100%);
      min-height: 100vh;
      font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, sans-serif;
    }
    
    .app-shell { max-width: 980px; }
    .bottom-nav { 
      position: sticky; 
      bottom: 0; 
      z-index: 1020;
      backdrop-filter: blur(10px);
      background: rgba(255,255,255,0.95) !important;
    }
    
    .card-soft { 
      border: 0; 
      border-radius: 16px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
      transition: transform 0.2s ease, box-shadow 0.2s ease;
      overflow: hidden;
    }
    .card-soft:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
    }
    
    /* Card variants with gradients */
    .card-welcome {
      background: var(--primary-gradient);
      color: white;
    }
    .card-welcome .text-muted { color: rgba(255,255,255,0.8) !important; }
    .card-welcome .badge { background: rgba(255,255,255,0.2) !important; color: white; }
    
    .card-today {
      background: var(--success-gradient);
      color: white;
    }
    .card-today .text-muted { color: rgba(255,255,255,0.8) !important; }
    
    .card-today-alert {
      background: var(--warning-gradient);
      color: white;
    }
    .card-today-alert .text-muted { color: rgba(255,255,255,0.8) !important; }
    
    .card-schedule {
      background: white;
      border-left: 4px solid #667eea;
    }
    
    .card-coordinator {
      background: white;
      border-left: 4px solid #11998e;
    }
    
    .card-nav {
      background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    }
    
    .badge-soft { 
      background: rgba(102, 126, 234, 0.15); 
      color: #667eea;
      font-weight: 500;
    }
    
    /* Modern navbar */
    .navbar {
      background: var(--primary-gradient) !important;
      box-shadow: 0 4px 20px rgba(102, 126, 234, 0.3);
    }
    .navbar-brand {
      font-weight: 700;
      letter-spacing: -0.5px;
    }
    
    /* Modern buttons */
    .btn {
      border-radius: 12px;
      font-weight: 500;
      transition: all 0.2s ease;
    }
    .btn-primary {
      background: var(--primary-gradient);
      border: none;
      box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
    }
    .btn-primary:hover {
      transform: translateY(-1px);
      box-shadow: 0 6px 20px rgba(102, 126, 234, 0.5);
    }
    
    .btn-success {
      background: var(--success-gradient);
      border: none;
    }
    
    .btn-warning {
      background: linear-gradient(135deg, #f5af19 0%, #f12711 100%);
      border: none;
      color: white;
    }
    .btn-warning:hover { color: white; }
    
    .btn-outline-primary {
      border-color: #667eea;
      color: #667eea;
    }
    .btn-outline-primary:hover {
      background: var(--primary-gradient);
      border-color: transparent;
    }
    
    /* Form controls */
    .form-control, .form-select {
      border-radius: 12px;
      border: 2px solid #e9ecef;
      padding: 12px 16px;
      transition: all 0.2s ease;
    }
    .form-control:focus, .form-select:focus {
      border-color: #667eea;
      box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
    }
    
    /* Table styling */
    .table {
      border-radius: 12px;
      overflow: hidden;
    }
    .table th {
      background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
      font-weight: 600;
      color: #495057;
      border: none;
    }
    .table td {
      border-color: #f1f3f4;
      vertical-align: middle;
    }
    .table-primary {
      background: rgba(102, 126, 234, 0.1) !important;
    }
    
    /* Alerts */
    .alert {
      border-radius: 12px;
      border: none;
    }
    .alert-success {
      background: linear-gradient(135deg, rgba(17, 153, 142, 0.1) 0%, rgba(56, 239, 125, 0.1) 100%);
      color: #0d6955;
    }
    .alert-danger {
      background: linear-gradient(135deg, rgba(245, 87, 108, 0.1) 0%, rgba(240, 147, 251, 0.1) 100%);
      color: #a71d2a;
    }
    
    /* Coordinator cards */
    .coordinator-item {
      background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
      border-radius: 12px;
      padding: 16px;
      border-left: 4px solid #11998e;
      transition: all 0.2s ease;
    }
    .coordinator-item:hover {
      transform: translateX(4px);
      box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    }
    
    /* Bottom nav styling */
    .bottom-nav .btn {
      border-radius: 20px;
      padding: 8px 16px;
    }
    
    /* Badge improvements */
    .badge {
      border-radius: 8px;
      font-weight: 500;
      padding: 6px 10px;
    }
    .badge.bg-primary {
      background: var(--primary-gradient) !important;
    }
    .badge.bg-success {
      background: var(--success-gradient) !important;
    }
    .badge.bg-danger {
      background: var(--warning-gradient) !important;
    }
    
    /* Login card special */
    .card-login {
      background: white;
      border-radius: 24px;
      box-shadow: 0 20px 60px rgba(0,0,0,0.1);
    }
    
    /* Icon styling */
    .icon-circle {
      width: 60px;
      height: 60px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 24px;
    }
    .icon-circle.primary { background: var(--primary-gradient); color: white; }
    .icon-circle.success { background: var(--success-gradient); color: white; }
    .icon-circle.warning { background: var(--warning-gradient); color: white; }
    
    /* Scrollbar styling */
    ::-webkit-scrollbar {
      width: 8px;
    }
    ::-webkit-scrollbar-track {
      background: #f1f1f1;
    }
    ::-webkit-scrollbar-thumb {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      border-radius: 4px;
    }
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
