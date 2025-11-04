<?php
// register_class.php
declare(strict_types=1);
session_start();
require_once 'db.php';

function e($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

$user_id = isset($_POST['user_id']) ? (int)$_POST['user_id'] : 0;
$nim = trim($_POST['nim'] ?? '');
$nama_mk = trim($_POST['nama_mk'] ?? '');

if ($user_id <= 0 || $nim === '' || $nama_mk === '') {
    echo '<div class="text-danger">Field harus lengkap.</div>';
    exit;
}

// Simpan ke DB
$stmt = $pdo->prepare('INSERT INTO registrations (user_id, nim, nama_mk) VALUES (?, ?, ?)');
$stmt->execute([$user_id, $nim, $nama_mk]);

// Dapatkan baris yang baru saja dibuat
$lastId = (int)$pdo->lastInsertId();
$stmt = $pdo->prepare('SELECT nim, nama_mk, registered_at FROM registrations WHERE id = ?');
$stmt->execute([$lastId]);
$row = $stmt->fetch();

// 1) Kembalikan pesan sukses menggantikan form-msg (htmx swap innerHTML)
echo '<div class="alert alert-success">Pendaftaran berhasil!</div>';

// 2) Untuk menambahkan baris ke tabel tanpa reload, kita gunakan hx-trigger di client:
// Kita juga bisa menggunakan hx-vals + hx-post ke add_row.php (tetapi HTMX tidak otomatis memanggil 2 endpoint).
// Cara praktis: kita kirim event client-side agar memanggil endpoint add_row.php untuk menambahkan baris.
// Namun HTMX juga bisa melakukan swap dari response menuju elemen lain: di sini kita mengembalikan
// snippet JS kecil yang memanggil add_row.php dan menyisipkan baris.
?>
<script>
  (function(){
    fetch('add_row.php?id=<?= $lastId ?>', { method: 'GET' })
      .then(r => r.text())
      .then(html => {
        // sisipkan di awal tbody
        const tbody = document.getElementById('pendaftar-body');
        if (tbody) {
          const temp = document.createElement('tbody');
          temp.innerHTML = html.trim();
          // ambil first row
          const row = temp.querySelector('tr');
          if (row) tbody.insertBefore(row, tbody.firstChild);
        }
      })
      .catch(err => console.error(err));
  })();
</script>
