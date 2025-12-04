<?php include "db.php";

if ($_POST) {
    $stmt = $pdo->prepare("INSERT INTO produk (nama_produk, harga, stok) VALUES (?, ?, ?)");
    $stmt->execute([$_POST['nama_produk'], $_POST['harga'], $_POST['stok']]);
    header("Location: produk_list.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="card p-4 shadow-sm">
        <h3 class="mb-4">Tambah Produk</h3>

        <form method="post">

            <div class="mb-3">
                <label class="form-label">Nama Produk</label>
                <input type="text" name="nama_produk" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Harga</label>
                <input type="number" name="harga" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Stok</label>
                <input type="number" name="stok" class="form-control" required>
            </div>

            <button class="btn btn-success">Simpan</button>
            <a href="produk_list.php" class="btn btn-secondary">Kembali</a>

        </form>

    </div>
</div>

</body>
</html>
