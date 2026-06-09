<?php
include "koneksi.php";
include "boot.php";
$no=$_GET['id'];
$tampil=$konek->query("select*from kelas where no='$no'");
$data=$tampil->fetch_array();
?>

<div class="col">
        <div class="container col-15">
            <form class="bg-success p-2 text-light" action="" method="post">

            <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Nama</label>
    <input type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="nama" value="<?=$data['nama'] ?>">
            </div>
            <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Kelas</label>
    <input type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="kelas" value="<?=$data['kelas'] ?>">
            </div>
            <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Jurusan</label>
    <input type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="jurusan" value="<?=$data['jurusan'] ?>">
            </div>
            <div class="text-end">
                 <button type="submit" class="btn btn-light">Simpan</button>
            </div>
            </form>
        </div>
     </div>

     <?php 
     @$edit=$konek->query("update kelas set nama='$_POST[nama]',kelas='$_POST[kelas]',jurusan='$_POST[jurusan]' where no='$no'");

     echo "kembali <a href='index.php'>klik</a>";
     ?>