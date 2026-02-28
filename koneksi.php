<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_ujianlab_ajengandra_028";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());


} else {
   // HAPUS ATAU KOMENTAR BARIS DI BAWAH INI :
  //  echo "Koneksi Berhasil ke Database: " . $db;
}
?>