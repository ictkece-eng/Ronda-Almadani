<?php

$title = 'Login';
$csrf = isset($csrf) ? $csrf : '';

?>

<div class="row justify-content-center">
  <div class="col-12 col-md-7 col-lg-5">
    <div class="card card-soft">
      <div class="card-body p-4">
        <div class="text-center mb-4">
          <div class="display-6 mb-2">🔐</div>
          <h1 class="h4 mb-1">Login</h1>
          <div class="text-muted">Masuk ke aplikasi Ronda Almadani</div>
        </div>

        <form method="post" action="<?php echo htmlspecialchars($baseUrl); ?>/login" class="vstack gap-3">
          <input type="hidden" name="_csrf" value="<?php echo htmlspecialchars($csrf); ?>">
          
          <div>
            <label class="form-label">Username</label>
            <input class="form-control form-control-lg" name="username" autocomplete="username" placeholder="admin atau almadani" required>
          </div>
          
          <div>
            <label class="form-label">Password</label>
            <input type="password" class="form-control form-control-lg" name="password" autocomplete="current-password" placeholder="Masukkan password" required>
          </div>
          
          <button class="btn btn-primary btn-lg w-100" type="submit">
            Login
          </button>
        </form>

        <div class="mt-4 p-3 bg-light rounded-3">
          <div class="small text-muted mb-2"><strong>Demo Account:</strong></div>
          <div class="small"><code>admin</code> / <code>admin12345</code> (Admin)</div>
          <div class="small"><code>almadani</code> / <code>almadani12345</code> (User)</div>
        </div>
      </div>
    </div>
  </div>
</div>
