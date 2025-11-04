<?php
// add_row.php
declare(strict_types=1);
require_once 'db.php';
function e($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) { http_response_code(400); exit; }

$stmt = $pdo->prepare('SELECT nim, nama_mk, registered_at FROM registrations WHERE id = ?');
$stmt->execute([$id]);
$r = $stmt->fetch();
if (!$r) { http_response_code(404); exit; }

// Kembalikan hanya satu baris <tr>
?>
<tr>
  <td><?= e($r['nim']) ?></td>
  <td><?= e($r['nama_mk']) ?></td>
  <td><?= e($r['registered_at']) ?></td>
</tr>
