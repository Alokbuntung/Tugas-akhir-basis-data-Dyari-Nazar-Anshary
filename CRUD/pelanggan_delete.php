<?php
require 'db.php';
$id = $_GET['id'] ?? null;
if ($id) {
$stmt = $pdo->prepare('DELETE FROM pelanggan WHERE id_pelanggan = ?');
$stmt->execute([$id]);
}
header('Location: pelanggan_list.php'); exit;
?>