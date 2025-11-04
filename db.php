<?php
// db.php
declare(strict_types=1);

$db_host = '127.0.0.1';
$db_name = 'uts_web';
$db_user = 'root';
$db_pass = ''; // isi sesuai XAMPP/WAMP Anda

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8mb4", $db_user, $db_pass, $options);
} catch (PDOException $e) {
    // Untuk keperluan demo: sembunyikan error ke user
    die('Koneksi database gagal.');
}
