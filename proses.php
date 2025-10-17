<?php
include "koneksi.php";
$nama=$_REQUEST['nama'];
$alamat=$_REQUEST['alamat'];
$jenis_kelamin=$_REQUEST['jenis_kelamin'];
$umur=$_REQUEST['umur'];
$tilang=$_REQUEST['tilang'];
$conn=mysqli_connect($host,$user,$pass,$db) or die('koneksi gagal');
$mysqli="INSERT INTO pengguna_lalin(nama, alamat, jenis_kelamin, umur, tilang) VALUES('$nama','$alamat','$jenis_kelamin','$umur','$tilang')";
$result = mysqli_query($conn, $mysqli);
if( $result ) {
    // kalau berhasil alihkan ke halaman isiform.php dengan status=sukses
    header('Location: pendaftar.php?status=sukses');
} else {
    // kalau gagal alihkan ke halaman isiform.php dengan status=gagal
    header('Location: pendaftar.php?status=gagal');
}
?>