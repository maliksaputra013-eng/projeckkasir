<?php
include "koneksi.php";

$nama_produk = $_POST['nama_produk'];
$harga       = $_POST['harga'];
$stok        = $_POST['stok'];

$simpan = $konek->query("
INSERT INTO produk (nama_produk, harga, stok)
VALUES ('$nama_produk', '$harga', '$stok')
");
?>

<script>
document.location.href='produk.php';
</script>