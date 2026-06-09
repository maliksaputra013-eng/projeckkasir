<?php
include "koneksi.php";

$id = $_GET['id'];

$data = mysqli_query($konek,"
SELECT * FROM produk
WHERE id_produk='$id'
");

$d = mysqli_fetch_array($data);

if(isset($_POST['update']))
{
    $nama  = $_POST['nama_produk'];
    $harga = $_POST['harga'];
    $stok  = $_POST['stok'];

    mysqli_query($konek,"
    UPDATE produk
    SET
    nama_produk='$nama',
    harga='$harga',
    stok='$stok'
    WHERE id_produk='$id'
    ");

    echo "
<!DOCTYPE html>
<html>
<head>
<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
</head>
<body>

<script>
Swal.fire({
    icon: 'success',
    title: 'Berhasil',
    text: 'Data produk berhasil diperbarui!',
    confirmButtonColor: '#21007a'
}).then(() => {
    window.location='produk.php';
});
</script>

</body>
</html>
";
exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Produk</title>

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
        Edit Produk
    </div>

    <div class="card">

        <form method="POST">

            <div class="form-group">
                <label>Nama Produk</label>
                <input type="text"
                       name="nama_produk"
                       value="<?= $d['nama_produk']; ?>"
                       required>
            </div>

            <div class="form-group">
                <label>Harga Produk</label>
                <input type="number"
                       name="harga"
                       value="<?= $d['harga']; ?>"
                       required>
            </div>

            <div class="form-group">
                <label>Stok Produk</label>
                <input type="number"
                       name="stok"
                       value="<?= $d['stok']; ?>"
                       required>
            </div>

            <button type="submit"
                    name="update"
                    class="btn">
                Update Produk
            </button>

        </form>

    </div>

</div>

</body>
</html>