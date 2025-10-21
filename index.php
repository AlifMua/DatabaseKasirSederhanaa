<?php
include 'db.php';
$produk = mysqli_query($conn, "SELECT * FROM produk");

if (isset($_POST['beli'])) {
    $produk_terpilih = $_POST['produk'] ?? [];
    $total = 0;

    foreach ($produk_terpilih as $id) {
        $res = mysqli_query($conn, "SELECT harga FROM produk WHERE id=$id");
        $p = mysqli_fetch_assoc($res);
        $total += $p['harga'];
    }

    mysqli_query($conn, "INSERT INTO transaksi (total) VALUES ($total)");
    $id_transaksi = mysqli_insert_id($conn);

    foreach ($produk_terpilih as $id) {
        mysqli_query($conn, "INSERT INTO detail_transaksi (id_transaksi, id_produk) VALUES ($id_transaksi, $id)");
    }

    header("Location: transaksi.php?id=$id_transaksi");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kasir Sederhana</title>
<style>
body {font-family: Arial, sans-serif; background: #f8f8f8; padding: 20px;}
.container {width: 400px; margin: auto; background: white; padding: 20px; border-radius: 10px;}
button {padding: 10px 15px; border: none; background: #2196f3; color: white; border-radius: 5px;}
button:hover {background: #1976d2;}
a {text-decoration: none; color: #2196f3;}
</style>
</head>
<body>
<div class="container">
<h2>Kasir Sederhana</h2>
<form method="POST">
    <?php while ($p = mysqli_fetch_assoc($produk)) : ?>
        <input type="checkbox" name="produk[]" value="<?= $p['id']; ?>">
        <?= $p['nama']; ?> - Rp<?= number_format($p['harga'], 0, ',', '.'); ?><br>
    <?php endwhile; ?>
    <br>
    <button type="submit" name="beli">Proses</button>
</form>
<br>
<a href="tambah_produk.php">+ Tambah Produk</a>
</div>
</body>
</html>
