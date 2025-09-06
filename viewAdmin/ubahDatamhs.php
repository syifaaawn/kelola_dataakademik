<?php 
include "header.php"; 
include "../koneksi.php";
$target_dir = "uploads/";

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $result = $conn->query("SELECT * FROM mhs WHERE id = '$id'");
    $row = $result->fetch_assoc();
    $kelas_result = $conn->query("SELECT * FROM kelas");
}

if (isset($_POST['update'])) {
    $nama           = $_POST['nama'];
    $nipd           = $_POST['nipd'];
    $tanggal_lahir  = $_POST['tanggal_lahir'];
    $alamat         = $_POST['alamat'];
    $kelas_id       = $_POST['kelas_id'];
    $photoProfile   = $row['photoProfile'];

    if (!empty($_FILES["photoProfile"]["name"])) {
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
        } else {
            $_SESSION['alert'] = "<div class='alert alert-danger'>Gagal upload foto baru.</div>";
            header("Location: tampilDatamhs.php");
            exit();
        }
    }


    $sql = "UPDATE mhs SET namaMhs='$nama', NIPD='$nipd', tanggalLahir='$tanggal_lahir', Alamat='$alamat', photoProfile='$photoProfile', kelas_id='$kelas_id' WHERE id='$id'";
    $_SESSION['alert'] = ($conn->query($sql) === TRUE) 
        ? "<div class='alert alert-success'>Data berhasil diubah!</div>" 
        : "<div class='alert alert-danger'>Error: " . $conn->error . "</div>";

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
  <title>Ubah Data Mahasiswa</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="text-center">

<div class="header">
  <h4 class="judul">Ubah Data Mahasiswa</h4>
</div>
<br><br><br>

<div class="content" style="margin-left: 250px; padding: 20px;">
  <form method="POST" enctype="multipart/form-data" class="text-start border p-4 rounded shadow">
    <div class="mb-3">
      <label class="form-label">Nama</label>
      <input type="text" name="nama" class="form-control" value="<?= $row['namaMhs'] ?>" required>
    </div>

    <div class="mb-3">
      <label class="form-label">NIPD</label>
      <input type="text" name="nipd" class="form-control" maxlength="12" value="<?= $row['NIPD'] ?>" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Kelas</label>
      <select name="kelas_id" class="form-control" required>
        <option value="" disabled>Pilih Kelas</option>
        <?php while ($kelas = $kelas_result->fetch_assoc()) { ?>
          <option value="<?= $kelas['id'] ?>" <?= ($kelas['id'] == $row['kelas_id']) ? 'selected' : '' ?>>
            <?= $kelas['nama_kelas'] ?>
          </option>
        <?php } ?>
      </select>
    </div>

    <div class="mb-3">
      <label class="form-label">Tanggal Lahir</label>
      <input type="date" name="tanggal_lahir" class="form-control" value="<?= $row['tanggalLahir'] ?>" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Alamat</label>
      <textarea name="alamat" class="form-control" rows="2" required><?= $row['alamat'] ?></textarea>
    </div>

    <div class="mb-3">
      <label class="form-label">Photo Profile</label><br>
      <img src="uploads/<?= $row['photoProfile'] ?>" width="120" height="120" class="mb-2 rounded">
      <input type="file" name="photoProfile" class="form-control">
      <small class="text-muted">Kosongkan jika tidak ingin mengganti foto.</small>
    </div>

    <div class="text-end">
      <button type="submit" name="update" class="btn btn-dark">Update Data</button>
      <a href="tampilDatamhs.php" class="btn btn-secondary">Kembali</a>
    </div>
  </form>
</div>

<?php include "footer.php"; ?>
</body>
</html>
