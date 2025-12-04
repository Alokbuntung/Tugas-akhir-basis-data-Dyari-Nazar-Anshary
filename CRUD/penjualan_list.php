<?php include "db.php"; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Penjualan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <h2 class="mb-4">💳 Daftar Penjualan</h2>
    <a href="penjualan_add.php" class="btn btn-primary mb-3">+ Tambah Penjualan</a>
    <a href="index.php" class="btn btn-secondary mb-3">Kembali</a>

    <!-- 🔍 SEARCH BAR -->
    <form method="GET" class="mb-3">
        <input type="text" name="search" class="form-control" placeholder="Cari pelanggan / produk / tanggal..." value="<?php echo $_GET['search'] ?? '' ?>">
    </form>

    <div class="card shadow-sm border-0">
        <div class="card-body">

            <?php
            // 🔍 Jika ada pencarian
            if (!empty($_GET['search'])) {
                $keyword = "%".$_GET['search']."%";

                $sql = "
                    SELECT p.*, pr.nama_produk, pl.nama_pelanggan
                    FROM penjualan p
                    JOIN produk pr ON p.id_produk = pr.id_produk
                    JOIN pelanggan pl ON p.id_pelanggan = pl.id_pelanggan
                    WHERE pl.nama_pelanggan LIKE ?
                       OR pr.nama_produk LIKE ?
                       OR p.tanggal LIKE ?
                    ORDER BY id_penjualan ASC
                ";

                $stmt = $pdo->prepare($sql);
                $stmt->execute([$keyword, $keyword, $keyword]);

            } else {
                // 🔍 Tanpa pencarian
                $sql = "
                    SELECT p.*, pr.nama_produk, pl.nama_pelanggan
                    FROM penjualan p
                    JOIN produk pr ON p.id_produk = pr.id_produk
                    JOIN pelanggan pl ON p.id_pelanggan = pl.id_pelanggan
                    ORDER BY id_penjualan ASC
                ";
                $stmt = $pdo->query($sql);
            }
            ?>

            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Pelanggan</th>
                        <th>Produk</th>
                        <th>Tanggal</th>
                        <th>Jumlah</th>
                        <th>Total Harga</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                while ($row = $stmt->fetch()) {
                    echo "
                    <tr>
                        <td>{$row['id_penjualan']}</td>
                        <td>{$row['nama_pelanggan']}</td>
                        <td>{$row['nama_produk']}</td>
                        <td>{$row['tanggal']}</td>
                        <td>{$row['jumlah']}</td>
                        <td>Rp " . number_format($row['total_harga'], 0, ',', '.') . "</td>
                    </tr>
                    ";
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>
