<?php
include "koneksi.php";

// Hapus otomatis produk yang stoknya 0
mysqli_query($konek,"
DELETE FROM produk
WHERE stok <= 0
");

$data = mysqli_query($konek,"
SELECT * FROM produk
ORDER BY id_produk DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Data Produk</title>

<style>

body{
    font-family:Arial, sans-serif;
    background:#f4f4f4;
    padding:20px;
}

h2{
    color:#21007a;
    margin-bottom:20px;
}

table{
    width:100%;
    border-collapse:collapse;
    background:white;
    border-radius:10px;
    overflow:hidden;
    box-shadow:0 2px 10px rgba(0,0,0,0.1);
}

th{
    background:#21007a;
    color:white;
    padding:12px;
    text-align:center;
}

td{
    padding:12px;
    border-bottom:1px solid #ddd;
    text-align:center;
}

tr:hover{
    background:#f5f5f5;
}

/* Tombol Aksi */

.aksi{
    display:flex;
    justify-content:center;
    gap:8px;
}

.edit,
.hapus{
    text-decoration:none;
    color:white;
    padding:8px 14px;
    border-radius:6px;
    font-size:13px;
    font-weight:bold;
    min-width:80px;
    text-align:center;
    transition:0.3s;
}

.edit{
    background:#2196F3;
}

.edit:hover{
    background:#1976D2;
}

.hapus{
    background:#f44336;
}

.hapus:hover{
    background:#d32f2f;
}

</style>

</head>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

function hapusProduk(id){

    Swal.fire({
        title: 'Yakin ingin menghapus?',
        text: 'Data yang dihapus tidak dapat dikembalikan!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal'
    }).then((result) => {

        if(result.isConfirmed){
            window.location.href='hapusproduk.php?id=' + id;
        }

    });

}

</script>

<body>

<h2>Data Produk</h2>

<table>

<tr>
    <th>No</th>
    <th>Nama Produk</th>
    <th>Harga</th>
    <th>Stok</th>
    <th>Aksi</th>
</tr>

<?php
$no = 1;

while($d = mysqli_fetch_array($data)){
?>

<tr>

    <td><?= $no++; ?></td>

    <td><?= $d['nama_produk']; ?></td>

    <td>
        Rp <?= number_format($d['harga'],0,',','.'); ?>
    </td>

    <td><?= $d['stok']; ?></td>

    <td>
    <div class="aksi">

        <a href="editproduk.php?id=<?= $d['id_produk']; ?>" class="edit">
            ✏ Edit
        </a>

        <a href="#"
           class="hapus"
           onclick="hapusProduk(<?= $d['id_produk']; ?>)">
            🗑 Hapus
        </a>

    </div>
</td>

</tr>

<?php } ?>

</table>

</body>
</html>