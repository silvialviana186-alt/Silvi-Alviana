<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Siswa</title>
</head>
<body>
    <h1>Create Siswa</h1>
    <form action="" method="post">
        <table>
            <tr>
                <td>NIS</td>
                <td><input type="text" name="nis" id=""></td>
            </tr>
            <tr>
                <td>NAMA</td>
                <td><input type="text" name="nama" id=""></td>
            </tr>
            <tr>
                <td>JENIS KELAMIN</td>
                <td>
                    <input type="radio" name="jk" id="" value="l">Laki-Laki
                    <input type="radio" name="jk" id="" value="p">Perempuan
                </td>
            </tr>
            <tr>
                <td>ALAMAT</td>
                <td><textarea name="alamat" id=""></textarea></td>
            </tr>
            <tr>
                <td>NO HANDPHONE</td>
                <td><input type="text" name="nohp" id=""></td>
            </tr>
            <tr>
                <td><input type="submit" value="SIMPAN" name="submit"></td>
            </tr>
        </table>
    </form>
    <?php
    if(isset($_POST['submit'])){
        include "koneksi.php";

        $nis = $_POST['nis'];
        $nama = $_POST['nama'];
        $jk = $_POST['jk'];
        $alamat = $_POST['alamat'];
        $nohp = $_POST['nohp'];

        $sql = "INSERT INTO siswa VALUES ('$nis', '$nama', '$jk', '$alamat', '$nohp')";
        $query = mysqli_query($koneksi, $sql);
        if($query){
            echo "Data berhasil disimpan";
            ?>
            <a href="siswa.php">Lihat Data</a>
            <?php
        }
    }
    ?>
</body>
</html>