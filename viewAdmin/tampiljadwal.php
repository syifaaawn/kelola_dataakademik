<?php 
include "header.php"; 

?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Jadwal Kuliah Kelas ASE10</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="text-center">

<div class="content" style="margin-top: 10px;">
    <div class="header">
        <h4 class="judul">Jadwal Kuliah Kelas ASE10</h4>
    </div>
    <br><br><br> 

    <?php
    if (isset($_SESSION['alert'])) {
        echo $_SESSION['alert'];
        unset($_SESSION['alert']);
    }
    ?>

    <form action="cetakJadwal.php" method="POST">
        <button type="submit" class="btn btn-dark float-end mb-3">
            <i class="fa fa-print"></i> Export Jadwal
        </button>
    </form>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>No</th>
                <th>Kelas</th>
                <th>Mata Kuliah</th>
                <th>Dosen</th>
                <th>Hari</th>
                <th>Jam</th>
                <th>Ruangan</th>
                <th>Semester</th>
                <th>Tahun Ajaran</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php 
                // Query sesuai struktur tabel di database kamu
                $sql = "SELECT a.id,
                               b.nama_kelas,
                               c.matakuliah AS mata_kuliah,
                               d.nama AS nama_dosen,
                               e.nama_hari,
                               f.jam_mulai,
                               f.jam_selesai,
                               g.nama_ruangan, 
                               a.semester,
                               a.tahun_ajaran
                        FROM jadwal_kuliah a
                        LEFT JOIN kelas b ON a.id_kelas = b.id
                        LEFT JOIN matakuliah c ON a.id_matkul = c.id
                        LEFT JOIN dosen d ON a.id_dosen = d.id
                        LEFT JOIN hari e ON a.id_hari = e.id
                        LEFT JOIN jam_kuliah f ON a.id_jam_kuliah = f.id
                        LEFT JOIN ruangan g ON a.id_ruangan = g.id";

                $result = $conn->query($sql);

                if ($result && $result->num_rows > 0) {
                    $i = 1;
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<th scope='row'>".$i++."</th>"; 
                        echo "<td>".$row['nama_kelas']."</td>";
                        echo "<td>".$row['mata_kuliah']."</td>";
                        echo "<td>".$row['nama_dosen']."</td>";
                        echo "<td>".$row['nama_hari']."</td>";
                        echo "<td>".$row['jam_mulai']." - ".$row['jam_selesai']."</td>";
                        echo "<td>".$row['nama_ruangan']."</td>";
                        echo "<td>".$row['semester']."</td>";
                        echo "<td>".$row['tahun_ajaran']."</td>";
                        echo "<td>
                                <a href='ubahJadwal.php?id=".$row['id']."'>
                                    <button class='btn btn-dark'>Ubah</button></a> 
                               <a href='prosesHapus.php?id=" . $row['id'] . "&tipe=jadwal_kuliah' onclick=\"return confirm('Yakin hapus jadwal ini?')\">

                                    <button class='btn btn-danger'>Hapus</button></a>
                                </td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='10'>Tidak ada data jadwal kuliah.</td></tr>";
                }
            ?>
        </tbody>
    </table>

    <a href="tambahjadwal.php">
        <button type="button" class="form-control btn btn-dark mb-3">Tambah Jadwal</button>
    </a>
    
</div>

<?php include "footer.php"; ?>
</body>
</html>
