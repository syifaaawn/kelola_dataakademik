    <?php 
    include "header.php"; 
      $target_dir = "uploads/";
    ?>

<div class="content" style="margin-top: 10px;">

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tampil Data Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="text-center">
    <div class="header">
        <h4 class = "judul">Data Mahasiswa ASE</h4>
    </div>
    <br><br><br> 
        <?php

        if (isset($_SESSION['alert'])) {
            echo $_SESSION['alert']; // Display the alert message
            unset($_SESSION['alert']); // Remove message after displaying
        }
        ?>

    <form action="cetakDatamhs.php" method="POST">
        <button type="submit" class="btn btn-dark float-end">
            <i class="fa fa-print"></i>Export Data 
        </button>
    </form>


        <table class="table table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>NIPD</th>
                    <th>Kelas</th>
                    <th>Tanggal Lahir</th>
                    <th>Alamat</th>
                    <th>Photo Profile</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                    include "../koneksi.php";
                    $sql = "SELECT m.id, m.namaMhs, m.NIPD, m.tanggalLahir, m.Alamat, m.photoProfile, k.nama_kelas 
                    FROM mhs m 
                    LEFT JOIN kelas k ON m.kelas_id = k.id";

                    $result = $conn->query($sql);

                    if ($result->num_rows > 0) {
                        $i = 1;
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<th scope='row'>".$i++."</th>"; 
                            echo "<td>".$row['namaMhs']."</td>";
                            echo "<td>".$row['NIPD']."</td>";
                            echo "<td>".$row['nama_kelas']."</td>";
                            echo "<td>".$row['tanggalLahir']."</td>";
                            echo "<td>".$row['Alamat']."</td>";
                            echo "<td><img src='uploads/".$row['photoProfile']."' alt='Profile' width='100' height='100' style='width:100px; height:100px;'></td>";
                            echo "<td>
                                    <a href='ubahDataMhs.php?id=".$row['id']."'>
                                    <button class='btn btn-dark'>Ubah</button></a>
                                     
                                    <a href='prosesHapus.php?id=" . $row['id'] . "&tipe=mhs' onclick=\"return confirm('Yakin hapus mahasiswa ini?')\">

                                    <button class='btn btn-danger'>Hapus</button></a>
                                </td>";
                            echo "</tr>";
                        }
                    }    
                ?>
            </tbody>
        </table>
        <a href="tambahDatamhs.php"><button type="button" class="form-control btn btn-dark mb-3" name="submit">Tambah Data</button></a>
    </div>
<?php include "footer.php"; ?>
