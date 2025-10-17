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
        <h2><font face="calibri" font color="yellow">isikan data kalian di form dibawah ini</font></h2>
    </div>
    <form action="proses.php" method="post">
        <table align="center" border="black" border="2" cellpadding="2">
            <form name="input">
                <tr>
                    <td colspan="0">nama</td>
                    <td colspan="0"><input type="text" name="nama"></td><br>
                </tr>
                <tr>
                    <td colspan="0">alamat</td>
                    <td colspan="0"><input type="text" name="alamat"></td><br>
                </tr>
                <tr>
                    <td colspan="0">jenis kelamin</td>
                    <td colspan="0"><input type="text" name="jenis_kelamin"></td><br>
                </tr>
                <tr>
                    <td colspan="0">umur</td>
                    <td colspan="0"><input type="text" name="umur"></td><br>
                </tr>
                <tr>
                    <td>ceritakan singkat tentang pengalaman kalian terkena tilang</td>
                    <td><textarea cols="40" rows="5" name="tilang"></textarea></td><br>
                </tr>
                <tr>
                    <td>
                        <input type="submit" name="submit" value="submit"/>
                        <input type="reset" name="reset" value="batal"/> 
                    </td>
                </tr>
            </form>
        </table>
    </form>
    <p>
        <a href="index.php">kembali ke index</a>
    </p>
</body>
</html>