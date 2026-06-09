<?php
session_start();
include "koneksi.php";

$login_status = "";

if(isset($_POST['user']))
{
    $user = $_POST['user'];
    $pass = $_POST['pass'];

    $cari = $konek->query("
        SELECT * FROM login
        WHERE user='$user'
        AND pass='$pass'
    ");

    if($cari->num_rows > 0)
    {
        $_SESSION['user'] = $user;
        $login_status = "success";
    }
    else
    {
        $login_status = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Kasir</title>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- SweetAlert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- CSS INLINE -->
    <style>

    *{
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: Arial, Helvetica, sans-serif;
    }

    body{
        background: #e5e5e5;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
    }

    .container{
        width: 95%;
        height: 90vh;
        border: 2px solid #1e90ff;
        background: #efefef;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .login-box{
        width: 400px;
        text-align: center;
    }

    /* LOGO */
    .logo{
        font-size: 85px;
        color: #2f49e7;
        margin-top: 35px;
        margin-bottom: 10px;
    }

    h1{
        font-size: 50px;
        margin-bottom: 15px;
        font-weight: bold;
    }

    .subtitle{
        font-size: 18px;
        font-weight: bold;
        margin-bottom: 50px;
    }

    .input-box{
        width: 100%;
        background: #ddd;
        margin-bottom: 25px;
        display: flex;
        align-items: center;
        padding: 15px;
    }

    .input-box i{
        font-size: 24px;
        margin-right: 15px;
        color: black;
    }

    .input-box input{
        width: 100%;
        border: none;
        background: transparent;
        outline: none;
        font-size: 18px;
    }

    .btn-login{
        width: 100%;
        padding: 15px;
        background: #2f49e7;
        color: white;
        border: none;
        font-size: 28px;
        font-weight: bold;
        cursor: pointer;
        transition: 0.3s;
    }

    .btn-login:hover{
        background: #1f35c7;
    }

    .footer{
        margin-top: 70px;
        font-size: 20px;
        font-weight: bold;
    }

    </style>

</head>
<body>

<div class="container">
    <div class="login-box">

        <div class="logo">
            <i class="fa-solid fa-cash-register"></i>
        </div>

        <h1>KASIR</h1>
        <p class="subtitle">Silahkan login untuk melanjutkan</p>

        <form method="POST">

            <div class="input-box">
                <i class="fa-regular fa-user"></i>
                <input type="text" name="user" placeholder="Username" required>
            </div>

            <div class="input-box">
                <i class="fa-solid fa-lock"></i>
                <input type="password" name="pass" placeholder="Password" required>
            </div>

            <button type="submit" class="btn-login">
                LOGIN
            </button>

        </form>

        <div class="footer">
            © 2026 Kasir
        </div>

    </div>
</div>

<!-- ALERT -->
<?php if($login_status == "success") { ?>
<script>
Swal.fire({
    icon: 'success',
    title: 'Login Berhasil',
    text: 'Selamat Datang!',
    timer: 1500,
    showConfirmButton: false
}).then(() => {
    window.location.href = 'dashboard.php';
});
</script>
<?php } ?>

<?php if($login_status == "error") { ?>
<script>
Swal.fire({
    icon: 'error',
    title: 'Login Gagal',
    text: 'Username atau Password Salah!',
    confirmButtonColor: '#21007a'
});
</script>
<?php } ?>

</body>
</html>