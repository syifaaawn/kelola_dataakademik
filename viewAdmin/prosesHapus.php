<?php
include "header.php";
include "../koneksi.php"; // Pastikan koneksi disertakan

if (isset($_GET['id']) && isset($_GET['tipe'])) {
    $id = $_GET['id'];
    $tipe = $_GET['tipe'];

    // Tentukan tabel dan redirect berdasarkan tipe
    if ($tipe === 'mhs') {
        $tabel = 'mhs';
        $redirect = 'tampilDatamhs.php';
        $label = 'mahasiswa';
    } elseif ($tipe === 'dosen') {
        $tabel = 'dosen';
        $redirect = 'tampilDatadosen.php';
        $label = 'dosen';
    } elseif ($tipe === 'matakuliah') {
        $tabel = 'matakuliah';
        $redirect = 'tampilDatamatkul.php';
        $label = 'matakuliah';
    } elseif ($tipe === 'jadwal_kuliah') {
        $tabel = 'jadwal_kuliah';
        $redirect = 'tampiljadwal.php';
        $label = 'jadwal kuliah';
    } elseif ($tipe === 'menu') {
        $tabel = 'menu';
        $redirect = 'tampilMenu.php';
        $label = 'menu';
    } else {
        $_SESSION['alert'] = "<div class='alert alert-warning alert-dismissible fade show' role='alert'>
                                Tipe data tidak dikenali!
                                <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                              </div>";
        header("Location: tampilDatamhs.php");
        exit();
    }

    // Jalankan query hapus
    $sql = "DELETE FROM $tabel WHERE id = '$id'";
    if ($conn->query($sql) === TRUE) {
        $_SESSION['alert'] = "<div class='alert alert-success alert-dismissible fade show' role='alert'>
                                Data $label berhasil dihapus!
                                <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                              </div>";
    } else {
        $_SESSION['alert'] = "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
                                Gagal menghapus $label: " . $conn->error . "
                                <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                              </div>";
    }

    $conn->close();
    header("Location: $redirect");
    exit();

} else {
    $_SESSION['alert'] = "<div class='alert alert-warning alert-dismissible fade show' role='alert'>
                            Data tidak lengkap!
                            <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                          </div>";
    header("Location: tampilDatamhs.php");
    exit();
}
?>
