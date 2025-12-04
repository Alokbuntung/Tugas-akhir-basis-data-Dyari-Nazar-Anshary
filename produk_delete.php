<?php
require 'db.php';
$id = $_GET['id'] ?? null;
if ($id) {
$stmt = $pdo->prepare('DELETE FROM produk WHERE id_produk = ?');
$stmt->execute([$id]);
}
header('Location: produk_list.php'); exit;
?>