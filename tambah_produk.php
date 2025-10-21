<?php
include 'db.php';

if (isset($_POST['simpan'])) {
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    mysqli_query($conn, "INSERT INTO produk (nama, harga) VALUES ('$nama', '$harga')");
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Produk</title>
<style>
body {font-family: Arial; background: #f2f2f2; padding: 30px;}
form {background: white; padding: 20px; border-radius: 10px; width: 300px; margin: auto;}
input {width: 100%; padding: 8px; margin-bottom: 10px;}
button {background: #4caf50; color: white; border: none; padding: 10px; border-radius: 5px;}
button:hover {background: #388e3c;}
</style>
</head>
<body>
<form method="POST">
    <h3>Tambah Produk</h3>
    <input type="text" name="nama" placeholder="Nama Produk" required>
    <input type="number" name="harga" placeholder="Harga" required>
    <button type="submit" name="simpan">Simpan</button>
    <br><br>
    <a href="index.php">Kembali</a>
</form>
</body>
</html>
