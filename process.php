<?php
// process.php
declare(strict_types=1);
session_start();
require_once 'db.php';

function e($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

$action = $_POST['action'] ?? '';

if ($action === 'register') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $nama_lengkap = trim($_POST['nama_lengkap'] ?? '');

    if ($username === '' || $password === '' || $nama_lengkap === '') {
        // Balikkan fragment pesan error (diganti area register)
        echo '<div class="alert alert-danger">Semua field wajib diisi.</div>';
        exit;
    }

    // Cek username unik
    $stmt = $pdo->prepare('SELECT id FROM users WHERE username = ?');
    $stmt->execute([$username]);
    if ($stmt->fetch()) {
        echo '<div class="alert alert-danger">Username sudah dipakai. Pilih yang lain.</div>';
        exit;
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare('INSERT INTO users (username, password, nama_lengkap) VALUES (?, ?, ?)');
    $stmt->execute([$username, $hash, $nama_lengkap]);

    // Balikkan fragment sukses yang menggantikan form registrasi (htmx swap outerHTML)
    echo '<div class="alert alert-success">Akun berhasil dibuat, silakan <strong>login</strong>.</div>';
    exit;
}

if ($action === 'login') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        echo '<div class="text-danger">Username & password harus diisi.</div>';
        exit;
    }

    $stmt = $pdo->prepare('SELECT id, password, nama_lengkap FROM users WHERE username = ?');
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        // sukses: set session dan jawab instruksi redirect (karena HTMX tidak otomatis redirect)
        $_SESSION['user_id'] = (int)$user['id'];
        $_SESSION['nama_lengkap'] = $user['nama_lengkap'];

        // Kembalikan HTML yang memerintahkan redirect via JS
        echo '<script>window.location.href = "dashboard.php";</script>';
        exit;
    } else {
        echo '<div class="text-danger">Login gagal: username atau password salah.</div>';
        exit;
    }
}

// Jika action tidak dikenali
http_response_code(400);
echo 'Invalid request.';
