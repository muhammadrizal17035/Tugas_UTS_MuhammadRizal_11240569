<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

// ambil id dari URL
$id = $_GET['id'] ?? 0;

// ambil data siswa
$query = mysqli_query($conn, "SELECT * FROM siswa WHERE id='$id'");
$data = mysqli_fetch_assoc($query);

// kalau data tidak ditemukan
if (!$data) {
    echo "Data tidak ditemukan!";
    exit;
}

// proses update
if (isset($_POST['update'])) {
    $nim = $_POST['nim'];
    $nama = $_POST['nama'];
    $jurusan = $_POST['jurusan'];
    $nilai = $_POST['nilai'];

    mysqli_query($conn, "UPDATE siswa SET 
        nim='$nim',
        nama='$nama',
        jurusan='$jurusan',
        nilai='$nilai'
        WHERE id='$id'
    ");

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Siswa</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #0e5fda;
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-dark bg-success mb-4">
    <div class="container-fluid d-flex justify-content-between">
        <div class="d-flex align-items-center">
            <img src="logo.png" width="40" class="me-2">
            <span class="navbar-brand">STMIK El Rahma  Yogyakarta</span>
        </div>

        <a href="index.php" class="btn btn-light btn-sm">Kembali</a>
    </div>
</nav>

<!-- FORM -->
<div class="container d-flex justify-content-center">

    <div class="card shadow-lg p-4" style="width: 420px; border-radius: 12px;">
        
        <h4 class="text-center mb-4 fw-bold">Edit Data Siswa</h4>

        <form method="POST">
            
            <div class="mb-3">
                <label class="fw-semibold">NIM</label>
                <input type="text" name="nim" class="form-control" value="<?= $data['nim'] ?>" required>
            </div>

            <div class="mb-3">
                <label class="fw-semibold">Nama</label>
                <input type="text" name="nama" class="form-control" value="<?= $data['nama'] ?>" required>
            </div>

            <div class="mb-3">
                <label class="fw-semibold">Jurusan</label>
                <input type="text" name="jurusan" class="form-control" value="<?= $data['jurusan'] ?>" required>
            </div>

            <div class="mb-4">
                <label class="fw-semibold">Nilai</label>
                <input type="number" name="nilai" class="form-control" value="<?= $data['nilai'] ?>" required>
            </div>

            <button type="submit" name="update" class="btn btn-warning w-100 fw-bold mb-2">
                Update Data
            </button>

            <a href="index.php" class="btn btn-secondary w-100">
                ← Kembali
            </a>

        </form>

    </div>

</div>

</body>
</html>