<?php
include "koneksi.php";

if(isset($_POST['simpan'])){

    $nama  = $_POST['nama_produk'];
    $harga = $_POST['harga'];
    $stok  = $_POST['stok'];

    mysqli_query($konek,"
    INSERT INTO produk(nama_produk,harga,stok)
    VALUES('$nama','$harga','$stok')
    ");

    echo "
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: 'Produk berhasil ditambahkan!',
                confirmButtonText: 'OK'
            }).then(() => {
                window.location='inputproduk.php';
            });
        });
    </script>
    ";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Input Produk</title>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, Helvetica, sans-serif;
}

body{
    background:#f4f6f9;
    padding:20px;
}

.container{
    width:100%;
}

.judul{
    font-size:28px;
    font-weight:bold;
    color:#21007a;
    margin-bottom:20px;
}

.card{
    background:white;
    padding:20px;
    border-radius:10px;
    box-shadow:0 2px 10px rgba(0,0,0,0.1);
}

.form-group{
    margin-bottom:15px;
}

label{
    display:block;
    margin-bottom:5px;
    font-weight:bold;
}

input{
    width:100%;
    padding:10px;
    border:1px solid #ccc;
    border-radius:5px;
}

input:focus{
    outline:none;
    border-color:#21007a;
}

.btn{
    background:#21007a;
    color:white;
    border:none;
    padding:12px 20px;
    border-radius:5px;
    cursor:pointer;
    font-weight:bold;
}

.btn:hover{
    background:#3200b3;
}

</style>

</head>
<body>

<div class="container">

    <div class="judul">
        Input Produk
    </div>

    <div class="card">

        <form method="POST">

            <div class="form-group">
                <label>Nama Produk</label>
                <input type="text"
                       name="nama_produk"
                       placeholder="Masukkan Nama Produk"
                       required>
            </div>

            <div class="form-group">
                <label>Harga Produk</label>
                <input type="number"
                       name="harga"
                       placeholder="Masukkan Harga Produk"
                       required>
            </div>

            <div class="form-group">
                <label>Stok Produk</label>
                <input type="number"
                       name="stok"
                       placeholder="Masukkan Stok Produk"
                       required>
            </div>

            <button type="submit"
                    name="simpan"
                    class="btn">
                Simpan Produk
            </button>

        </form>

    </div>

</div>

</body>
</html>