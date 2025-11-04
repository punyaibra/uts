<?php
// dashboard.php
declare(strict_types=1);
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$user_id = (int)$_SESSION['user_id'];
$nama = $_SESSION['nama_lengkap'] ?? 'Pengguna';

function e($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

// Ambil daftar pendaftar
$stmt = $pdo->prepare('SELECT nim, nama_mk, registered_at FROM registrations ORDER BY registered_at DESC');
$stmt->execute();
$rows = $stmt->fetchAll();
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Dashboard - <?= e($nama) ?></title>
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://unpkg.com/htmx.org@1.9.2"></script>
</head>
<body class="bg-light">
  <nav class="navbar navbar-light bg-white shadow-sm">
    <div class="container">
      <span class="navbar-brand mb-0 h1">Dashboard</span>
      <div>
        <span class="me-3">Halo, <?= e($nama) ?></span>
        <a href="logout.php" class="btn btn-outline-secondary btn-sm">Logout</a>
      </div>
    </div>
  </nav>

  <div class="container py-4">
    <div class="row">
      <div class="col-md-5">
        <div class="card mb-3">
          <div class="card-body">
            <h5>Form Pendaftaran Kelas</h5>
            <form hx-post="register_class.php" hx-target="#form-msg" hx-swap="innerHTML">
              <input type="hidden" name="user_id" value="<?= e($user_id) ?>">
              <div class="mb-2">
                <label class="form-label">NIM</label>
                <input name="nim" class="form-control" required>
              </div>
              <div class="mb-2">
                <label class="form-label">Nama Mata Kuliah</label>
                <input name="nama_mk" class="form-control" required>
              </div>
              <button class="btn btn-primary">Daftar</button>
            </form>
            <div id="form-msg" class="mt-2"></div>
          </div>
        </div>
      </div>

      <div class="col-md-7">
        <div class="card">
          <div class="card-body">
            <h5>Daftar Pendaftar</h5>
            <table class="table table-sm" id="pendaftar-table">
              <thead>
                <tr>
                  <th>NIM</th>
                  <th>Nama MK</th>
                  <th>Waktu</th>
                </tr>
              </thead>
              <tbody id="pendaftar-body">
                <?php foreach ($rows as $r): ?>
                  <tr>
                    <td><?= e($r['nim']) ?></td>
                    <td><?= e($r['nama_mk']) ?></td>
                    <td><?= e($r['registered_at']) ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
            <p class="small text-muted">Tabel akan menambah baris baru saat pendaftaran berhasil (tanpa reload).</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
