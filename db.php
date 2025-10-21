<?php
$host = "localhost";
$user = "root"; // ubah jika pakai user lain
$pass = "";
$db   = "kasir_db";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
