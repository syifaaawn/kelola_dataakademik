<!doctype html>
<html>
<?php
include "header.php";

if (isset($_POST['submit'])) {
    $matakuliah        = $_POST['matakuliah'];
    $deskripsi           = $_POST['deskripsi'];


    $sql = "INSERT INTO matakuliah (matakuliah, deskripsi) 
    VALUES ('$matakuliah', '$deskripsi')";
   
            if ($conn->query($sql) === TRUE) {
                $_SESSION['alert'] = "<div class='alert alert-success alert-dismissible fade show' role='alert'>
                                        Data berhasil di Tambah!
                                        <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                                      </div>";
                $conn->close();
                header("Location: tampilDatamatkul.php");
                exit();
            } else {
                $_SESSION['alert'] = "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
                                        Error: ".$sql." - " . $conn->error . "
                                        <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                                      </div>";
                $conn->close();
                header("Location: tampilDatamatkul.php");
                exit();
    }
}

?>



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
        <h4 class = "judul">Data Mata Kuliah</h4>
    </div>
    <br><br><br> 
<div class="content" style="margin-top: 10px;">
    <form action="" method="POST" class="border p-4 rounded shadow text-start">
        <div class="mb-3">
            <label for="matakuliah" class="form-label">Mata Kuliah :</label>
            <input type="text" id="matakuliah" name="matakuliah" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="deskripsi" class="form-label">Deskripsi :</label>
            <textarea id="deskripsi" name="deskripsi" class="form-control" rows="3" required></textarea>
        </div>

        <div class="row">
                <div class="col-8"></div> <!-- Div kosong di sebelah kiri -->
                <div class="col-4 text-end"> <!-- Div berisi tombol di sebelah kanan -->
                    <button type="submit" class="btn btn-dark mb-3" name="submit">Tambah Data</button>
                    <button type="button" class="btn btn-secondary mb-3" onclick="window.history.back()">Kembali</button>
                </div>
            </div>
    </form>
</div>
<?php include "footer.php"; ?>