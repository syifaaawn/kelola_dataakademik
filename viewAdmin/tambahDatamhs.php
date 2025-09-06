<?php 
include "header.php"; 
include "../koneksi.php";

$target_dir = "uploads/";
$kelas_result = $conn->query("SELECT * FROM kelas");

if (isset($_POST['submit'])) {
    $nama           = $_POST['nama'];
    $nipd           = $_POST['nipd'];
    $tanggal_lahir  = $_POST['tanggal_lahir'];
    $alamat         = $_POST['alamat'];
    $kelas_id       = $_POST['kelas_id'];

    if ($kelas_id == "0" || empty($kelas_id)) {
        $_SESSION['alert'] = "<div class='alert alert-danger'>Kelas belum dipilih.</div>";
        header("Location: tambahDatamhs.php");
        exit();
    }

    $fileName = basename($_FILES["photoProfile"]["name"]);
    $imageFileType = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    $target_file = $target_dir . $nama . "." . $imageFileType;

    $check = getimagesize($_FILES["photoProfile"]["tmp_name"]);
    if (!$check) {
        $_SESSION['alert'] = "<div class='alert alert-danger'>File bukan gambar.</div>";
        header("Location: tampilDatamhs.php");
        exit();
    }

    if ($_FILES["photoProfile"]["size"] > 5000000) {
        $_SESSION['alert'] = "<div class='alert alert-danger'>File terlalu besar.</div>";
        header("Location: tampilDatamhs.php");
        exit();
    }

    if (!in_array($imageFileType, ["jpg", "jpeg", "png", "gif"])) {
        $_SESSION['alert'] = "<div class='alert alert-danger'>Format gambar tidak valid.</div>";
        header("Location: tampilDatamhs.php");
        exit();
    }

    if (move_uploaded_file($_FILES["photoProfile"]["tmp_name"], $target_file)) {
        $photoProfile = $nama . "." . $imageFileType;
        $sql = "INSERT INTO mhs (namaMhs, NIPD, tanggalLahir, Alamat, photoProfile, kelas_id) 
                VALUES ('$nama', '$nipd', '$tanggal_lahir', '$alamat', '$photoProfile', '$kelas_id')";

        if ($conn->query($sql) === TRUE) {
            $_SESSION['alert'] = "<div class='alert alert-success'>Data berhasil ditambahkan!
            </div>";
        } else {
            $_SESSION['alert'] = "<div class='alert alert-danger'>Error: " . $conn->error . "</div>";
        }
        } else {
            $_SESSION['alert'] = "<div class='alert alert-danger'>Gagal upload foto.</div>";
        }

    $conn->close();
    header("Location: tampilDatamhs.php");
    exit();
}
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Tambah Data Mahasiswa</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="text-center">
  <div class="header">
    <h4 class="judul">Data Mahasiswa</h4>
  </div>

  <br><br><br>

  <div class="content" style="margin-left: 250px; padding: 20px;">

    <?php
    if (isset($_SESSION['alert'])) {
        echo $_SESSION['alert'];
        unset($_SESSION['alert']);
    }
    ?>

    <form method="POST" enctype="multipart/form-data" class="text-start border p-4 rounded shadow">
      <div class="mb-3">
        <label class="form-label">Nama</label>
        <input type="text" name="nama" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">NIPD</label>
        <input type="text" name="nipd" class="form-control" maxlength="12" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Kelas</label>
        <select name="kelas_id" class="form-control" required>
          <option value="" disabled selected>Pilih Kelas</option>
          <?php while ($row = $kelas_result->fetch_assoc()) { ?>
            <option value="<?php echo $row['id']; ?>"><?php echo $row['nama_kelas']; ?></option>
          <?php } ?>
        </select>
      </div>

      <div class="mb-3">
        <label class="form-label">Tanggal Lahir</label>
        <input type="date" name="tanggal_lahir" class="form-control" required max="2006-12-31">
      </div>

      <div class="mb-3">
        <label class="form-label">Alamat</label>
        <textarea name="alamat" class="form-control" rows="2" required></textarea>
      </div>

      <div class="mb-3">
        <label class="form-label">Photo Profile</label>
        <input type="file" name="photoProfile" class="form-control" required>
      </div>

      <div class="text-end">
        <button type="submit" name="submit" class="btn btn-dark">Tambah Data</button>
        <a href="tampilDatamhs.php" class="btn btn-secondary">Kembali</a>
      </div>
    </form>
  </div>

<?php include "footer.php"; ?>
</body>
</html>
