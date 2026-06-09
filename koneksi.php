<?php
$konek=new mysqli("localhost","root","","kasir") or die("eror");
?>

<?php
$conn = mysqli_connect("localhost", "root", "", "kasir");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
<?php
$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "kasir"
);

if(!$conn){
    die("Koneksi gagal : ".mysqli_connect_error());
}
?>