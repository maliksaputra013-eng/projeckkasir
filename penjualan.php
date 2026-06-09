<?php
include "koneksi.php";

/* ==============================
   AUTO HAPUS DATA HARI KEMARIN
   ============================== */
mysqli_query($konek,"
DELETE FROM penjualan
WHERE tanggal < CURDATE()
");

/* ==============================
   SIMPAN PENJUALAN
   ============================== */
if(isset($_POST['simpan']))
{
    date_default_timezone_set('Asia/Jakarta');

    $tanggal = date('Y-m-d');
    $nama_produk = $_POST['nama_produk'];
    $harga = $_POST['harga'];
    $jumlah = $_POST['jumlah'];

    $total = $harga * $jumlah;

    // cek produk
    $cek = mysqli_query($konek,"
    SELECT * FROM produk
    WHERE nama_produk='$nama_produk'
    ");

    if(mysqli_num_rows($cek) > 0)
    {
        $produk = mysqli_fetch_array($cek);

if($produk['stok'] >= $jumlah)
{
    $simpan = mysqli_query($konek,"
    INSERT INTO penjualan
    (tanggal,nama_produk,harga,jumlah,total)
    VALUES
    ('$tanggal','$nama_produk','$harga','$jumlah','$total')
    ");

    if($simpan)
    {
        mysqli_query($konek,"
        UPDATE produk
        SET stok = stok - $jumlah
        WHERE nama_produk='$nama_produk'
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
            title: 'Berhasil!',
            text: 'Data penjualan berhasil disimpan',
            showConfirmButton: false,
            timer: 2000
        }).then(() => {
            window.location='penjualan.php';
        });
        </script>
        </body>
        </html>
        ";
        exit;
    }
    else
    {
        echo "
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <script>
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: 'Data gagal disimpan'
        });
        </script>
        ";
    }
}
else
{
    echo "
    <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
    <script>
    Swal.fire({
        icon: 'warning',
        title: 'Stok Tidak Cukup!',
        text: 'Jumlah yang diminta melebihi stok'
    });
    </script>
    ";
}
        }
    }
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Penjualan</title>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial;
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
            margin-bottom:20px;
        }

        .form-group{
            margin-bottom:15px;
        }

        label{
            font-weight:bold;
            display:block;
            margin-bottom:5px;
        }

        input,select{
            width:100%;
            padding:10px;
        }

        .btn{
            background:#21007a;
            color:white;
            padding:12px;
            border:none;
            cursor:pointer;
        }

        table{
            width:100%;
            border-collapse:collapse;
            margin-top:10px;
        }

        table th{
            background:#21007a;
            color:white;
            padding:10px;
        }

        table td{
            padding:10px;
            text-align:center;
            border-bottom:1px solid #ddd;
        }

    </style>

</head>
<body>

<div class="container">

    <div class="judul">Data Penjualan</div>

    <!-- FORM -->
    <div class="card">

        <form method="POST">

            <div class="form-group">
                <label>Tanggal</label>
                <input type="date" value="<?= date('Y-m-d'); ?>" readonly>
            </div>

            <div class="form-group">
                <label>Nama Produk</label>
                <select name="nama_produk" id="produk" required>
                    <option value="">-- Pilih Produk --</option>

                    <?php
                    $produk = mysqli_query($konek,"SELECT * FROM produk");
                    while($p = mysqli_fetch_array($produk)){
                    ?>
                        <option value="<?= $p['nama_produk']; ?>"
                                data-harga="<?= $p['harga']; ?>">
                            <?= $p['nama_produk']; ?>
                        </option>
                    <?php } ?>

                </select>
            </div>

            <div class="form-group">
                <label>Harga</label>
                <input type="number" name="harga" id="harga" readonly>
            </div>

            <div class="form-group">
                <label>Jumlah</label>
                <input type="number" name="jumlah" required>
            </div>

            <button class="btn" name="simpan">Simpan Penjualan</button>

        </form>

    </div>

    <!-- RIWAYAT HARI INI -->
    <div class="card">

        <h3>Riwayat Penjualan Hari Ini</h3>

        <table>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Produk</th>
                <th>Harga</th>
                <th>Jumlah</th>
                <th>Total</th>
            </tr>

            <?php
            $no = 1;

            $data = mysqli_query($konek,"
            SELECT * FROM penjualan
            WHERE tanggal = CURDATE()
            ORDER BY id_penjualan DESC
            ");

            while($d = mysqli_fetch_array($data)){
            ?>

            <tr>
                <td><?= $no++; ?></td>
                <td><?= $d['tanggal']; ?></td>
                <td><?= $d['nama_produk']; ?></td>
                <td><?= $d['harga']; ?></td>
                <td><?= $d['jumlah']; ?></td>
                <td><?= $d['total']; ?></td>
            </tr>

            <?php } ?>

        </table>

    </div>

</div>

<script>
document.getElementById('produk').addEventListener('change', function(){
    let harga = this.options[this.selectedIndex].getAttribute('data-harga');
    document.getElementById('harga').value = harga;
});
</script>

</body>
</html>