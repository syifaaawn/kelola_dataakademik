<!doctype html>
<html>
<?php
  include "header.php";
 $target_dir = "uploads/";

    $matakuliah_result = $conn->query("SELECT * FROM matakuliah");

    if (isset($_POST['submit'])) {
        $nama          = $_POST['nama'];
        $NID           = $_POST['NID'];
        $matkul        = $_POST['matkul'];
        $alamat        = $_POST['alamat'];

        // handle gambar
        $fileName = basename($_FILES["photoProfile"]["name"]);
        $uploadOk = 1;
        $imageFileType = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $target_file = $target_dir . $nama . "." . $imageFileType;


        // Check if file is an actual image
        $check = getimagesize($_FILES["photoProfile"]["tmp_name"]);
        if ($check !== false) {
            $uploadOk = 1;
        } else {
            $_SESSION['alert'] = "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
            File yang di Upload bukan berupa Gambar.
            <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>  
          </div>";
        $conn->close();
        header("Location: tampilDatadosen.php");
        exit();
        }
    
        // Check file size
        if ($_FILES["photoProfile"]["size"] > 5000000) {
            $_SESSION['alert'] = "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
            Maaf, file terlalu besar.
            <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
          </div>";
        $conn->close();
        header("Location: tampilDatadosen.php");
        exit();
        }
    
        // Allow certain file formats
        if (!in_array($imageFileType, ["jpg", "png", "jpeg", "gif"])) {
            $_SESSION['alert'] = "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
              Maaf, Hanya JPG, JPEG, PNG & GIF format yang diperbolehkan.
              <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
            </div>";
        $conn->close();
        header("Location: tampilDatadosen.php");
        exit();
        }
    
        // Process upload
        if ($uploadOk == 1) {
          if (move_uploaded_file($_FILES["photoProfile"]["tmp_name"], $target_file)) {
              $photoProfile = $nama . "." . $imageFileType;
              $sql = "INSERT INTO dosen (nama, NID, matkul, alamat, photoProfile) 
                      VALUES ('$nama', '$NID', '$matkul', '$alamat', '$photoProfile')";
          } else {
            $_SESSION['alert'] = "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
            Maaf, terjadi kesalahan saat mengupload foto Anda.
            <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
          </div>";
        $conn->close();
        header("Location: tampilDatadosen.php");
        exit();
          }
        }
      // end handle gambar
            if ($conn->query($sql) === TRUE) {
                $_SESSION['alert'] = "<div class='alert alert-success alert-dismissible fade show' role='alert'>
                                        Data berhasil di Tambah!
                                        <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                                      </div>";
                $conn->close();
                header("Location: tampilDatadosen.php");
                exit();
            } else {
                $_SESSION['alert'] = "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
                                        Error: ".$sql." - " . $conn->error . "
                                        <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                                      </div>";
                $conn->close();
                header("Location: tampilDatadosen.php");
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
        <h4 class = "judul"> Data Dosen ASE</h4>
    </div>
    <br><br><br> 
    <div class="content" style="margin-top: 10px;">
            <form action="" method="POST" class="border p-4 rounded shadow text-start" enctype="multipart/form-data">
              <div class="mb-3">
                <label for="" class="form-label">Nama : </label>
                <input type="text" for="" name="nama" class="form-control" required>
              </div>

                <div class="mb-3">
                    <label for="" class="form-label">NID : </label>
                    <input type="text" for="" name="NID" class="form-control" maxlength="12" required>
                </div>

                <div class="mb-3">
                    <label for="matkul" class="form-label">Mata Kuliah : </label>
                    <select name="matkul" class="form-control" required>
                        <option value="" disabled selected> Pilih Mata Kuliah </option>
                        <?php while ($row = $matakuliah_result->fetch_assoc()) { ?>

                            <option value="<?php echo $row['matakuliah']; ?>">
                                <?php echo $row['matakuliah']; ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">Alamat :</label>
                    <textarea name="alamat" id="" col="3" class="form-control" required></textarea>
                </div>
                
              <div class="mb-3">
                    <label for="" class="form-label">Photo Profile :</label>
                    <input name="photoProfile" type="file" class="form-control" required>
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
    </div>

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
