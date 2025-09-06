<?php 
include "header.php"; 
include "../koneksi.php"; 
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Data Menu Navigasi</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="text-center">

<div class="content" style="margin-left: 250px; padding: 20px;">

  <h4 class="mb-4 text-start">Data Menu Navigasi</h4>

  <?php
  if (isset($_SESSION['alert'])) {
      echo $_SESSION['alert'];
      unset($_SESSION['alert']);
  }
  ?>

  <table class="table table-striped text-center">
    <thead>
      <tr>
        <th>No</th>
        <th>Nama Menu</th>
        <th>URL</th>
        <th>Parent</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>

    
      <?php
      $sql = "SELECT m.*, p.namaMenu AS parent_name
              FROM menu m
              LEFT JOIN menu p ON m.parent_id = p.id
              ORDER BY m.id ASC";
      $result = $conn->query($sql);
      $i = 1;

      while ($row = $result->fetch_assoc()) {
          echo "<tr>";
          echo "<th scope='row'>".$i++."</th>";
;
          echo "<td>".$row['namaMenu']."</td>";
          echo "<td>".$row['url']."</td>";
          echo "<td>".($row['parent_name'] ?? '-')."</td>";
          echo "<td>
                  <a href='ubahMenu.php?id=".$row['id']."' class='btn btn-dark me-1'>Ubah</a>
                  <a href='prosesHapus.php?id=".$row['id']."&tipe=menu' onclick=\"return confirm('Yakin ingin menghapus menu ini?')\" class='btn btn-danger '>Hapus</a>
                </td>";
          echo "</tr>";
      }
      ?>
    </tbody>
  </table>

  <a href="tambahMenu.php">
    <button class="btn btn-dark form-control mt-3">Tambah Menu</button>
  </a>

</div>

<?php include "footer.php"; ?>
</body>
</html>
