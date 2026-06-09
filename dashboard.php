<?php
include "koneksi.php";
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Kasir</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>

/* RESET */
*{
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, Helvetica, sans-serif;
}

body{
    background: #dcdcdc;
}

/* CONTAINER */
.container{
    display: flex;
    min-height: 100vh;
}

/* SIDEBAR */
.sidebar{
    width: 230px;
    background: #21007a;
    padding: 20px 15px;
    position: fixed;
    height: 100%;
}

.logo{
    display: flex;
    align-items: center;
    gap: 10px;
    color: white;
    margin-bottom: 40px;
}

.logo i{
    font-size: 35px;
}

.logo h1{
    font-size: 28px;
}

.menu{
    list-style: none;
}

.menu li{
    margin-bottom: 15px;
}

.menu button{
    width: 100%;
    background: #f1f1f1;
    border: none;
    padding: 14px 16px;
    font-size: 16px;
    font-weight: bold;
    border-radius: 3px;
    cursor: pointer;

    /* 🔥 FIX SEJAJAR ICON + TEKS */
    display: flex;
    align-items: center;
    gap: 10px;
}

.menu button i{
    font-size: 18px;
    width: 22px;
    text-align: center;
}

.menu button:hover{
    background: #d7d7d7;
}

/* LOGOUT */
.logout{
    position: absolute;
    bottom: 20px;
    width: 170px;
}

.logout button{
    width:100%;
    background:#f44336;
    color:white;
    border:none;
    padding:12px;
    border-radius:5px;
    font-size:15px;
    font-weight:bold;
    cursor:pointer;
}

/* MAIN CONTENT */
.main-content{
    margin-left: 230px;
    width: calc(100% - 230px);
    display: flex;
    flex-direction: column;
}

/* NAVBAR */
.navbar{
    height: 55px;
    background: white;
    display: flex;
    justify-content: flex-end;
    align-items: center;
    padding: 0 25px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
}

/* ADMIN */
.admin{
    display: flex;
    align-items: center;
    gap: 10px;
    font-weight: bold;
    font-size: 20px;
}

/* CONTENT AREA */
.content{
    flex: 1;
    padding: 20px;
    background: #dcdcdc;
}

/* GRID BIAR SEJAJAR */
.grid{
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
    gap: 20px;
}

/* CARD STYLE */
.card{
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
}

/* IFRAME */
iframe{
    width: 100%;
    height: 700px;
    border: none;
    background: white;
    border-radius: 10px;
}

</style>

<script>

function logout(){
    Swal.fire({
        title: 'Yakin ingin logout?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#21007a',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Logout'
    }).then((result) => {
        if(result.isConfirmed){
            window.location.href='logout.php';
        }
    });
}

</script>

</head>
<body>

<?php $admin = "ADMIN KASIR"; ?>

<div class="container">

<!-- SIDEBAR -->
<div class="sidebar">

    <div class="logo">
        <i class="fa-solid fa-cash-register"></i>
        <h1>KASIR</h1>
    </div>

    <ul class="menu">

        <li><button onclick="location.href='dashboard.php'"><i class="fa fa-home"></i> Dashboard</button></li>

        <li><button onclick="document.getElementById('konten').src='penjualan.php'"><i class="fa fa-cart-shopping"></i> Penjualan</button></li>

        <li><button onclick="document.getElementById('konten').src='produk.php'"><i class="fa fa-box"></i> Produk</button></li>

        <li><button onclick="document.getElementById('konten').src='inputproduk.php'"><i class="fa fa-plus"></i> Input Produk</button></li>

        <li><button onclick="document.getElementById('konten').src='statistik.php'"><i class="fa fa-users"></i> Statistik</button></li>

        <li><button onclick="document.getElementById('konten').src='laporan.php'"><i class="fa fa-file"></i> Laporan</button></li>

    </ul>

    <div class="logout">
        <button onclick="logout()">
            <i class="fa fa-right-from-bracket"></i> Keluar
        </button>
    </div>

</div>

<!-- MAIN -->
<div class="main-content">

    <!-- NAVBAR -->
    <div class="navbar">
        <div class="admin">
            <i class="fa fa-user"></i>
            <?= $admin; ?>
        </div>
    </div>

    <!-- CONTENT -->
    <div class="content">

        <!-- GRID (SEJAJAR) -->
        <div class="grid">

            <div class="card">
                <iframe id="konten" src=""></iframe>
            </div>

        </div>

    </div>

</div>

</div>

</body>
</html>