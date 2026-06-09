<?php
include "koneksi.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Laporan Penjualan</title>

    <style>

        body{
            font-family:Arial, sans-serif;
            background:#dcdcdc;
            padding:20px;
        }

        .container{
            background:white;
            padding:20px;
            border-radius:10px;
        }

        h2{
            text-align:center;
            margin-bottom:20px;
        }

        .btn-print{
            background:#21007a;
            color:white;
            border:none;
            padding:10px 15px;
            border-radius:5px;
            cursor:pointer;
            margin-bottom:20px;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        table th{
            background:#21007a;
            color:white;
            padding:12px;
        }

        table td{
            padding:10px;
            border:1px solid #ddd;
            text-align:center;
        }

        .total{
            margin-top:20px;
            padding:15px;
            background:#f2f2f2;
            border-radius:5px;
            font-size:18px;
            font-weight:bold;
        }

    </style>
</head>
<body>

<div class="container">

    <h2>LAPORAN PENJUALAN</h2>

    <button class="btn-print"
    onclick="window.print()">
        Cetak Laporan
    </button>

    <table>

        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Nama Produk</th>
            <th>Jumlah</th>
            <th>Harga</th>
            <th>Total</th>
        </tr>

        <?php

        $no = 1;
        $pendapatan = 0;

        $data = mysqli_query(
            $conn,
            "SELECT * FROM penjualan"
        );

        while($d = mysqli_fetch_array($data))
        {

            $pendapatan += $d['total'];

        ?>

        <tr>

            <td><?= $no++; ?></td>

            <td><?= $d['tanggal']; ?></td>

            <td><?= $d['nama_produk']; ?></td>

            <td><?= $d['jumlah']; ?></td>

            <td>
                Rp <?= number_format($d['harga']); ?>
            </td>

            <td>
                Rp <?= number_format($d['total']); ?>
            </td>

        </tr>

        <?php } ?>

    </table>

    <?php

    $transaksi =
    mysqli_num_rows(
        mysqli_query(
            $conn,
            "SELECT * FROM penjualan"
        )
    );

    ?>

    <div class="total">

        Total Transaksi :
        <?= $transaksi; ?>

        <br><br>

        Total Pendapatan :
        Rp <?= number_format($pendapatan); ?>

    </div>

</div>

</body>
</html>