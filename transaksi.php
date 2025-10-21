<?php
include 'db.php';
$id = $_GET['id'] ?? 0;

$q = mysqli_query($conn, "SELECT * FROM transaksi WHERE id=$id");
$transaksi = mysqli_fetch_assoc($q);

$produk = mysqli_query($conn, "
    SELECT p.nama, p.harga 
    FROM detail_transaksi d 
    JOIN produk p ON d.id_produk=p.id 
    WHERE d.id_transaksi=$id
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Struk Transaksi</title>
<style>
body {font-family: monospace; background: #fafafa; padding: 30px;}
.container {width: 350px; background: white; padding: 20px; margin: auto; border-radius: 10px; box-shadow: 0 0 5px rgba(0,0,0,0.1);}
</style>
</head>
<body>
<div class="container">
<h3>Struk Pembelian</h3>
<table width="100%">
<?php while ($p = mysqli_fetch_assoc($produk)): ?>
<tr>
<td><?= $p['nama']; ?></td>
<td>Rp<?= number_format($p['harga'], 0, ',', '.'); ?></td>
</tr>
<?php endwhile; ?>
<tr>
<td><b>Total</b></td>
<td><b>Rp<?= number_format($transaksi['total'], 0, ',', '.'); ?></b></td>
</tr>
</table>
<p><small>Tanggal: <?= $transaksi['tanggal']; ?></small></p>
<a href="index.php">Kembali</a>
</div>
</body>
</html>
