<?php
include "header.php";
include "../koneksi.php";

$target_dir = "uploads/";

// Ambil data dosen berdasarkan ID
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = "SELECT * FROM dosen WHERE id = '$id'";
    $result = $conn->query($query);
    $row = $result->fetch_assoc();

    // Ambil semua data matakuliah
    $matakuliah_result = $conn->query("SELECT * FROM matakuliah");
}

// Proses update data dosen
if (isset($_POST['update'])) {
    $nama         = $_POST['nama'];
    $nid          = $_POST['nid'];
    $matkul       = $_POST['matkul'];
    $alamat       = $_POST['alamat'];
    $photoProfile = $_POST['photoProfile']; // default tetap foto lama

    if (!empty($_FILES["photoProfile"]["name"])) {
        $fileName = basename($_FILES["photoProfile"]["name"]);
        $imageFileType = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $target_file = $target_dir . $nama . "." . $imageFileType;

        $check = getimagesize($_FILES["photoProfile"]["tmp_name"]);
        if (!$check) {
            $_SESSION['alert'] = "<div class='alert alert-danger'>File bukan gambar.</div>";
            header("Location: tampilDatadosen.php");
            exit();
        }

        if ($_FILES["photoProfile"]["size"] > 5000000) {
            $_SESSION['alert'] = "<div class='alert alert-danger'>File terlalu besar.</div>";
            header("Location: tampilDatadosen.php");
            exit();
        }

        if (!in_array($imageFileType, ["jpg", "jpeg", "png", "gif"])) {
            $_SESSION['alert'] = "<div class='alert alert-danger'>Format gambar tidak valid.</div>";
            header("Location: tampilDatadosen.php");
            exit();
        }

        if (move_uploaded_file($_FILES["photoProfile"]["tmp_name"], $target_file)) {
            $photoProfile = $nama . "." . $imageFileType;
        } else {
            $_SESSION['alert'] = "<div class='alert alert-danger'>Gagal upload foto baru.</div>";
            header("Location: tampilDatadosen.php");
            exit();
        }
    }

    $sql = "UPDATE dosen 
            SET nama='$nama', NID='$nid', matkul='$matkul', alamat='$alamat', photoProfile='$photoProfile' 
            WHERE id='$id'";
            $_SESSION['alert'] = ($conn->query($sql) === TRUE) 
        ? "<div class='alert alert-success'>Data berhasil diubah!</div>" 
        : "<div class='alert alert-danger'>Error: " . $conn->error . "</div>";

             

    if ($conn->query($sql) === TRUE) {
        $_SESSION['alert'] = "<div class='alert alert-success'>Data berhasil diubah!</div>";
    } else {
        $_SESSION['alert'] = "<div class='alert alert-danger'>Error: " . $conn->error . "</div>";
    }

    $conn->close();
    header("Location: tampilDatadosen.php");
    exit();
}
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Ubah Data Dosen</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="text-center">

<div class="header">
  <h4 class="judul">Ubah Data Dosen</h4>
</div>
<br><br><br>

<div class="content" style="margin-left: 250px; padding: 20px;">
  <form method="POST" enctype="multipart/form-data" class="text-start border p-4 rounded shadow">
    <input type="hidden" name="oldPhoto" value="<?php echo $row['photoProfile']; ?>">

    <div class="mb-3">
      <label class="form-label">Nama</label>
      <input type="text" name="nama" class="form-control" value="<?php echo $row['nama']; ?>" required>
    </div>

    <div class="mb-3">
      <label class="form-label">NID</label>
      <input type="text" name="nid" class="form-control" maxlength="12" value="<?php echo $row['NID']; ?>" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Mata Kuliah</label>
      <select name="matkul" class="form-control" required>
        <option value="" disabled>Pilih Mata Kuliah</option>
        <?php while ($mk = $matakuliah_result->fetch_assoc()) { ?>
          <option value="<?php echo $mk['matakuliah']; ?>" 
            <?php if ($mk['matakuliah'] == $row['matkul']) echo 'selected'; ?>>
            <?php echo $mk['matakuliah']; ?>
          </option>
        <?php } ?>
      </select>
    </div>

    <div class="mb-3">
      <label class="form-label">Alamat</label>
      <textarea name="alamat" class="form-control" required><?php echo $row['alamat']; ?></textarea>
    </div>

    <div class="mb-3">
      <label class="form-label">Photo Profile</label><br>
      <img src="uploads/<?php echo $row['photoProfile']; ?>" style="width: 120px; height: 120px; object-fit: cover;" class="mb-2 rounded">
      <input type="file" name="photoProfile" class="form-control">
      <small class="text-muted">Kosongkan jika tidak ingin mengganti foto.</small>
    </div>

    <div class="text-end">
      <button type="submit" name="update" class="btn btn-dark">Update Data</button>
      <a href="tampilDatadosen.php" class="btn btn-secondary">Kembali</a>
    </div>
  </form>
</div>

<?php include "footer.php"; ?>
</body>
</html>
