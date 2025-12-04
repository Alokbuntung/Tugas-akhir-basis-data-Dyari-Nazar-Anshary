<?php include "db.php";

if ($_POST) {
    $stmt = $pdo->prepare("INSERT INTO pelanggan (nama_pelanggan, no_hp) VALUES (?, ?)");
    $stmt->execute([$_POST['nama_pelanggan'], $_POST['no_hp']]);
    header("Location: pelanggan_list.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Pelanggan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="card p-4 shadow-sm">
        <h3 class="mb-4">Tambah Pelanggan</h3>

        <form method="post">

            <div class="mb-3">
                <label class="form-label">Nama Pelanggan</label>
                <input type="text" name="nama_pelanggan" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">No HP</label>
                <input type="text" name="no_hp" class="form-control" required>
            </div>

            <button class="btn btn-success">Simpan</button>
            <a href="pelanggan_list.php" class="btn btn-secondary">Kembali</a>

        </form>

    </div>
</div>

</body>
</html>
