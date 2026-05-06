<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Data</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<div class="card p-4 shadow mx-auto" style="max-width: 500px;">
    <h3 class="mb-3 text-center">Tambah Data Siswa</h3>

    <form method="POST" action="simpan.php">
        <div class="mb-3">
            <label>NIM</label>
            <input type="text" name="nim" class="form-control">
        </div>

        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control">
        </div>

        <div class="mb-3">
            <label>Jurusan</label>
            <input type="text" name="jurusan" class="form-control">
        </div>

        <div class="mb-3">
            <label>Nilai</label>
            <input type="number" name="nilai" class="form-control">
        </div>

        <button type="submit" class="btn btn-success w-100">Simpan</button>
        <a href="index.php" class="btn btn-secondary w-100 mt-2">Kembali</a>
    </form>
</div>

</body>
</html>