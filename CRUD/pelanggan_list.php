<?php include "db.php"; ?>

<?php
$keyword = isset($_GET['search']) ? $_GET['search'] : '';
$sql = "SELECT * FROM pelanggan 
        WHERE nama_pelanggan LIKE :keyword 
        ORDER BY id_pelanggan ASC";
$stmt = $pdo->prepare($sql);
$stmt->execute(['keyword' => "%$keyword%"]);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pelanggan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <h2 class="mb-4">👤 Daftar Pelanggan</h2>
    <a href="pelanggan_add.php" class="btn btn-primary mb-3">+ Tambah Pelanggan</a>
    <a href="index.php" class="btn btn-secondary mb-3">Kembali</a>

    <!-- SEARCH BAR -->
    <form method="GET" class="mb-3 d-flex" style="max-width:300px;">
        <input type="text" name="search" class="form-control" placeholder="Cari pelanggan..." value="<?= $keyword ?>">
        <button class="btn btn-dark ms-2">Cari</button>
    </form>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>No HP</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php while ($row = $stmt->fetch()) { ?>
                    <tr>
                        <td><?= $row['id_pelanggan'] ?></td>
                        <td><?= $row['nama_pelanggan'] ?></td>
                        <td><?= $row['no_hp'] ?></td>
                        <td>
                            <a href="pelanggan_edit.php?id=<?= $row['id_pelanggan'] ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="pelanggan_delete.php?id=<?= $row['id_pelanggan'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus data?')">Hapus</a>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>
