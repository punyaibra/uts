<?php
// index.php
session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <title>Pendaftaran Kelas Khusus - Login / Registrasi</title>
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <!-- Bootstrap CDN (opsional) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- HTMX CDN -->
  <script src="https://unpkg.com/htmx.org@1.9.2"></script>
</head>
<body class="bg-light">
  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-md-8">
        <div class="card shadow-sm">
          <div class="card-body">
            <h3 class="card-title mb-4">Pendaftaran Kelas Khusus</h3>

            <!-- LOGIN -->
            <div id="login-area">
              <h5>Login</h5>
              <form id="login-form" hx-post="process.php" hx-target="#login-msg" hx-swap="innerHTML">
                <input type="hidden" name="action" value="login">
                <div class="mb-2">
                  <label class="form-label">Username</label>
                  <input name="username" class="form-control" required>
                </div>
                <div class="mb-2">
                  <label class="form-label">Password</label>
                  <input name="password" type="password" class="form-control" required>
                </div>
                <button class="btn btn-primary">Login</button>
                <div id="login-msg" class="mt-2"></div>
              </form>
            </div>

            <hr>

            <!-- REGISTRASI -->
            <div id="register-area">
              <h5>Registrasi</h5>
              <form id="register-form" hx-post="process.php" hx-target="#register-area" hx-swap="outerHTML">
                <input type="hidden" name="action" value="register">
                <div class="mb-2">
                  <label class="form-label">Username</label>
                  <input name="username" class="form-control" required>
                </div>
                <div class="mb-2">
                  <label class="form-label">Password</label>
                  <input name="password" type="password" class="form-control" required>
                </div>
                <div class="mb-2">
                  <label class="form-label">Nama Lengkap</label>
                  <input name="nama_lengkap" class="form-control" required>
                </div>
                <button class="btn btn-success">Buat Akun</button>
              </form>
            </div>

          </div>
        </div>
        <p class="text-center mt-3 text-muted small">malang - 2025</p>
      </div>
    </div>
  </div>
</body>
</html>
