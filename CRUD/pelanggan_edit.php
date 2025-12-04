<?php include "db.php";

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM pelanggan WHERE id_pelanggan=?");
$stmt->execute([$id]);
$data = $stmt->fetch();

if ($_POST) {
    $update = $pdo->prepare("UPDATE pelanggan SET nama_pelanggan=?, no_hp=? WHERE id_pelanggan=?");
    $update->execute([$_POST['nama_pelanggan'], $_POST['no_hp'], $id]);
    header("Location: pelanggan_list.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Pelanggan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="card p-4 shadow-sm">
        <h3 class="mb-4">Edit Pelanggan</h3>

        <form method="post">

            <div class="mb-3">
                <label class="form-label">Nama Pelanggan</label>
                <input type="text" name="nama_pelanggan" class="form-control" value="<?= $data['nama_pelanggan'] ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">No HP</label>
                <input type="text" name="no_hp" class="form-control" value="<?= $data['no_hp'] ?>" required>
            </div>

            <button class="btn btn-success">Update</button>
            <a href="pelanggan_list.php" class="btn btn-secondary">Kembali</a>

        </form>

    </div>
</div>

</body>
</html>
