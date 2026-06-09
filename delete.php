<?php
include "koneksi.php";
$no=$_GET['id'];
$delet=$konek->query("delete from kelas where no='$no' ");
?>

<script>
    document.location.href='index.php';
</script><script>
    document.location.href='index.php';
</script>
