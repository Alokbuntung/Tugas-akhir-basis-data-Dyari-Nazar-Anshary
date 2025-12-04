<?php include "db.php"; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Toko Baju Nazar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f4f7fc;
            font-family: 'Segoe UI', sans-serif;
        }
        .card-menu {
            transition: 0.3s;
            cursor: pointer;
            border-radius: 15px;
        }
        .card-menu:hover {
            transform: translateY(-7px);
            box-shadow: 0px 10px 25px rgba(0,0,0,0.2);
        }
        .header-title {
            font-weight: 700;
            color: #2d2f36;
        }
    </style>
</head>
<body>

<div class="container py-5">
    <h1 class="header-title text-center mb-4">Toko Baju Nazar</h1>
    <p class="text-center text-muted mb-5">Sistem Manajemen Penjualan</p>

    <div class="row justify-content-center g-4">
        
        <div class="col-md-4">
            <a href="produk_list.php" style="text-decoration:none;">
                <div class="card card-menu p-4 text-center border-0 shadow-sm">
                    <h3 class="mb-2">🛍 Produk</h3>
                    <p class="text-muted">Kelola Produk (Baju, Celana, Hoodie, Jaket)</p>
                </div>
            </a>
        </div>

        <div class="col-md-4">
            <a href="pelanggan_list.php" style="text-decoration:none;">
                <div class="card card-menu p-4 text-center border-0 shadow-sm">
                    <h3 class="mb-2">👤 Pelanggan</h3>
                    <p class="text-muted">Mengatur Data Pelanggan</p>
                </div>
            </a>
        </div>

        <div class="col-md-4">
            <a href="penjualan_list.php" style="text-decoration:none;">
                <div class="card card-menu p-4 text-center border-0 shadow-sm">
                    <h3 class="mb-2">💳 Penjualan</h3>
                    <p class="text-muted">Kelola Transaksi Penjualan</p>
                </div>
            </a>
        </div>

    </div>
</div>

</body>
</html>
