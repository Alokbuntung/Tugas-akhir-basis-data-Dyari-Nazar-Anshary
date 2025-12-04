<?php
require 'db.php';
$id = $_GET['id'] ?? null;
if ($id) {
// ambil data penjualan untuk kembalikan stok
$stmt = $pdo->prepare('SELECT id_produk, jumlah FROM penjualan WHERE id_penjualan = ?');
$stmt->execute([$id]);
$row = $stmt->fetch();
if ($row) {
$pdo->prepare('UPDATE produk SET stok = stok + ? WHERE id_produk = ?')->execute([$row['jumlah'], $row['id_produk']]);
$pdo->prepare('DELETE FROM penjualan WHERE id_penjualan = ?')->execute([$id]);
}
}
header('Location: penjualan_list.php'); exit;
?>