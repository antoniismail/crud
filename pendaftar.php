<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>data pengguna jalan</title>
</head>
<body bgcolor="yellow">
    <div align="center">
        <h1><font face="calibri" font color="blue">Selamat datang kepada para pengguna jalan di jalan pemuda klaten</font></h1>
        <img src="korlantas.png" width="100" height="100">
    </div>
    <p>
        <a href="isiform.php">[+] tambah data</a>
    </p>
    <p>
    <table border="1">
        <tr>
            <th>Nama</th>
            <th>Alamat</th>
            <th>Jenis kelamin</th>
            <th>Umur</th>
            <th>ceritakan singkat tentang pengalaman kalian terkena tilang</th>
            <th>aksi</th>
        </tr>
    </p>   
<?php
include "koneksi.php";
$sql = "select*from pengguna_lalin";
$query = mysqli_query($conn,$sql);
while($row = mysqli_fetch_assoc($query)){
echo"<tr>";
echo "<td>".$row['nama']."</td>";
echo "<td>".$row['alamat']."</td>";
echo "<td>".$row['jenis_kelamin']."</td>";
echo "<td>".$row['umur']."</td>";
echo "<td>".$row['tilang']."</td>";
echo "<td>";
echo "<a href='form-edit.php?id=".$row['nama']."'>Edit</a> | ";
echo "<a href='hapus.php?id=".$row['nama']."'>Hapus</a>";
echo "</td>";
echo"</tr>";
}
?>
<p>Total: <?php echo mysqli_num_rows($query) ?></p>
</body>
</html>