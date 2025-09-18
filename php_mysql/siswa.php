<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Siswa</title>
</head>
<body>
    <form action="" method="get">
        <input type="search" name="cari" id=""><input type="submit" value="Cari">
    </form>
    <br>
    <a href="create-siswa.php"><button>Tambah Siswa</button></a>
    <br>
    <br>
    <table border="1">
        <tr>
            <th>NO</th>
            <th>NIS</th>
            <th>NAMA</th>
            <th>JENIS KELAMIN</th>
            <th>ALAMAT</th>
            <th>NO HP</th>
        </tr>
        <?php
        include "koneksi.php";
        if(isset($_GET['cari'])){
            $cari = $_GET['cari'];
            $sql = "SELECT*FROM siswa WHERE nis='$cari' OR nama='$cari'";
        }else{
            $sql = "SELECT*FROM siswa";
        }

        $query = mysqli_query($koneksi, $sql);
        $no = 1;
        while($data = mysqli_fetch_array($query)){
            ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $data['nis'] ?></td>
                <td><?= $data['nama'] ?></td>
                <td><?= $data['jk'] == 'l' ? 'Laki-Laki' : 'Perempuan' ?></td>
                <td><?= $data['alamat'] ?></td>
                <td><?= $data['nohp'] ?></td>
            </tr>
            <?php
        }
        ?>
    </table>
</body>
</html>