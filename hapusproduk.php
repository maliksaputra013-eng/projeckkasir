<?php
include "koneksi.php";

$id = $_GET['id'];

mysqli_query($konek,"
DELETE FROM produk
WHERE id_produk='$id'
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Hapus Produk</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<script>

Swal.fire({
    icon: 'success',
    title: 'Berhasil',
    text: 'Produk berhasil dihapus!',
    confirmButtonColor: '#21007a',
    confirmButtonText: 'OK'
}).then(() => {
    window.location='produk.php';
});

</script>

</body>
</html>