<?php
include "koneksi.php";

// Total Penjualan
$q1 = mysqli_query($konek,"
SELECT SUM(total) AS total_penjualan
FROM penjualan
");
$total_penjualan = mysqli_fetch_assoc($q1);

// Total Transaksi
$q2 = mysqli_query($konek,"
SELECT COUNT(*) AS total_transaksi
FROM penjualan
");
$total_transaksi = mysqli_fetch_assoc($q2);

// Total Produk Terjual
$q3 = mysqli_query($konek,"
SELECT SUM(jumlah) AS total_produk
FROM penjualan
");
$total_produk = mysqli_fetch_assoc($q3);

// Produk Terlaris
$q4 = mysqli_query($konek,"
SELECT nama_produk,
SUM(jumlah) AS terjual
FROM penjualan
GROUP BY nama_produk
ORDER BY terjual DESC
LIMIT 5
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Statistik Penjualan</title>

    <style>
        body{
            font-family: Arial, sans-serif;
            background:#f4f4f4;
            padding:20px;
        }

        h2{
            margin-bottom:20px;
        }

        .cards{
            display:flex;
            gap:20px;
            flex-wrap:wrap;
            margin-bottom:30px;
        }

        .card{
            flex:1;
            min-width:220px;
            background:white;
            padding:20px;
            border-radius:10px;
            box-shadow:0 2px 5px rgba(0,0,0,.1);
        }

        .card h4{
            color:#666;
            margin-bottom:10px;
        }

        .card h2{
            color:#21007a;
        }

        table{
            width:100%;
            border-collapse:collapse;
            background:white;
        }

        th{
            background:#21007a;
            color:white;
            padding:12px;
        }

        td{
            padding:12px;
            border:1px solid #ddd;
        }

        tr:hover{
            background:#f1f1f1;
        }
    </style>

</head>
<body>

<h2>📊 Statistik Penjualan</h2>

<div class="cards">

    <div class="card">
        <h4>Total Penjualan</h4>
        <h2>
            Rp <?= number_format($total_penjualan['total_penjualan'],0,',','.') ?>
        </h2>
    </div>

    <div class="card">
        <h4>Total Transaksi</h4>
        <h2>
            <?= $total_transaksi['total_transaksi']; ?>
        </h2>
    </div>

    <div class="card">
        <h4>Total Produk Terjual</h4>
        <h2>
            <?= $total_produk['total_produk']; ?>
        </h2>
    </div>

</div>

<h3>Produk Terlaris</h3>

<table>

<tr>
    <th>No</th>
    <th>Nama Produk</th>
    <th>Jumlah Terjual</th>
</tr>

<?php
$no=1;
while($data=mysqli_fetch_assoc($q4)){
?>
<tr>
    <td><?= $no++; ?></td>
    <td><?= $data['nama_produk']; ?></td>
    <td><?= $data['terjual']; ?></td>
</tr>
<?php } ?>

</table>

</body>
</html>