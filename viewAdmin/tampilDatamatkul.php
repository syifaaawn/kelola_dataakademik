<?php 
include "header.php"; 

$result = $conn->query("SELECT * FROM matakuliah");

?>

<div class="content" style="margin-top: 10px;">

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tampil Data Mata Kuliah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="text-center">
    <div class="header">
        <h4 class="judul">Data Mata Kuliah</h4>
    </div>
    <br><br><br>

    <?php
    if (isset($_SESSION['alert'])) {
        echo $_SESSION['alert'];
        unset($_SESSION['alert']); // agar tidak muncul terus menerus
    }
    ?>

    <form action="cetakDatamatkul.php" method="POST">
        <button type="submit" class="btn btn-dark float-end me-3">
            <i class="fa fa-print"></i> Export Data
        </button>
    </form>
    <br><br>

    <div class="container-fluid px-3">
        <div class="row">
            <div class="col">
                <table class="table w-100">
                    <thead class="table">
                        <tr>
                            <th scope="col">No</th>
                            <th scope="col">Matkul</th>
                            <th scope="col">Deskripsi</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($result->num_rows > 0) {
                            $i = 1;
                            while ($row = $result->fetch_assoc()) {
                                echo "<tr>";
                                echo "<th scope='row'>" . $i++ . "</th>";
                                echo "<td>" . $row['matakuliah'] . "</td>";
                                echo "<td>" . $row['deskripsi'] . "</td>";
                                echo "<td><div class='d-flex justify-content-center gap-2'>
                                        <a href='ubahDatamatkul.php?id=" . $row['id'] . "' class='btn btn-dark btn-sm'>Ubah</a>
                                        <a href='prosesHapus.php?id=" . $row['id'] . "&tipe=matakuliah' onclick=\"return confirm('Yakin hapus mata kuliah ini?')\" class='btn btn-danger btn-sm'>Hapus</a>
                                      </div>
                                    </td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='4' class='text-center'>Data tidak ditemukan</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <a href="tambahDatamatkul.php">
        <button type="button" class="form-control btn btn-dark mb-3 mx-3" name="submit">Tambah Data</button>
    </a>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>

</div>

<?php include "footer.php"; ?>
