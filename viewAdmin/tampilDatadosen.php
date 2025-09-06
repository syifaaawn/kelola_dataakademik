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
    <title>Data Dosen ASE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="text-center">
    <div class="header">
        <h4 class="judul">Data Dosen ASE</h4>
    </div>
    <br><br><br>

    <?php
        if (isset($_SESSION['alert'])) {
            echo $_SESSION['alert'];
            unset($_SESSION['alert']);
        }
    ?>

    <form action="cetakDatadosen.php" method="POST">
        <button type="submit" class="btn btn-dark float-end mb-2">
            <i class="fa fa-print"></i> Export Data
        </button>
    </form>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>NID</th>
                <th>Matkul</th>
                <th>Alamat</th>
                <th>Photo Profile</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
                $sql = "SELECT id, nama, NID, matkul, alamat, photoProfile FROM dosen";
                $result = $conn->query($sql);

                if ($result->num_rows > 0) {
                    $i = 1;
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<th scope='row'>" . $i++ . "</th>";
                        echo "<td>" . $row['nama'] . "</td>";
                        echo "<td>" . $row['NID'] . "</td>";
                        echo "<td>" . $row['matkul'] . "</td>";
                        echo "<td>" . $row['alamat'] . "</td>";
                        echo "<td><img src='uploads/".$row['photoProfile']."' alt='Profile' width='100' height='100' style='width:100px; height:100px;'></td>";
                        echo "<td>
                                <a href='ubahDatadosen.php?id=".$row['id']."' class='btn btn-dark me-2'>Ubah
                                </a> 
                                <a href='prosesHapus.php?id=" . $row['id'] . "&tipe=dosen' onclick=\"return confirm('Yakin hapus dosen ini?') \" >
                                    <button class='btn btn-danger'>Hapus</button>
                                </a>
                            </td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='6'>Data tidak ditemukan</td></tr>";
                }
            ?>
        </tbody>
    </table>

    <a href="tambahDatadosen.php">
        <button type="button" class="form-control btn btn-dark mb-3">Tambah Data</button>
    </a>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php include "footer.php"; ?>
