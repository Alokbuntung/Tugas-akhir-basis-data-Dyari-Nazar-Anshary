<?php include "db.php";

if ($_POST) {
    $produk = $_POST['id_produk'];
    $pelanggan = $_POST['id_pelanggan'];
    $jumlah = $_POST['jumlah'];

    $cek = $pdo->prepare("SELECT harga FROM produk WHERE id_produk=?");
    $cek->execute([$produk]);
    $row = $cek->fetch();

    $total = $jumlah * $row['harga'];

    $stmt = $pdo->prepare("INSERT INTO penjualan (id_produk, id_pelanggan, tanggal, jumlah, total_harga) VALUES (?, ?, CURDATE(), ?, ?)");
    $stmt->execute([$produk, $pelanggan, $jumlah, $total]);

    header("Location: penjualan_list.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Penjualan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="card p-4 shadow-sm">
        <h3 class="mb-4">Tambah Penjualan</h3>

        <form method="post">

            <div class="mb-3">
                <label class="form-label">Pelanggan</label>
                <select name="id_pelanggan" class="form-control" required>
                    <option value="">-- Pilih --</option>
                    <?php
                    $pel = $pdo->query("SELECT * FROM pelanggan");
                    while ($row = $pel->fetch()) {
                        echo "<option value='{$row['id_pelanggan']}'>{$row['nama_pelanggan']}</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Produk</label>
                <select name="id_produk" class="form-control" required>
                    <option value="">-- Pilih --</option>
                    <?php
                    $prd = $pdo->query("SELECT * FROM produk");
                    while ($row = $prd->fetch()) {
                        echo "<option value='{$row['id_produk']}'>{$row['nama_produk']}</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Jumlah</label>
                <input type="number" name="jumlah" class="form-control" required>
            </div>

            <button class="btn btn-success">Simpan</button>
            <a href="penjualan_list.php" class="btn btn-secondary">Kembali</a>

        </form>

    </div>
</div>

</body>
</html>
