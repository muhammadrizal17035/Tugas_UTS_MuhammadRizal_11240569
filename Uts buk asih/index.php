<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
}
include 'koneksi.php';

$data = mysqli_query($conn, "SELECT * FROM siswa");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Siswa </title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#2609ce;">

<!-- NAVBAR -->
<nav class="navbar navbar-dark bg-success">
    <div class="container-fluid d-flex justify-content-between">

        <!-- KIRI -->
        <div class="d-flex align-items-center">
            <img src="logo.png" width="40" class="me-2">
            <span class="navbar-brand mb-0 h1">STMIK El Rahma Yogyakarta</span>
        </div>

        <!-- KANAN -->
        <div>
            <span class="text-white me-3">Halo, Muhammad Rizal!</span>
            <a href="logout.php" class="btn btn-light btn-sm">Logout</a>
        </div>

    </div>
</nav>

<!-- CONTENT -->
<div class="container mt-4">

    <h3 class="mb-3">Data Siswa Stmik El Rahma</h3>

    <!-- Tombol -->
    <div class="d-flex justify-content-between mb-3">
        <a href="tambah.php" class="btn btn-success">+ Tambah Data</a>
    </div>

    <!-- TABEL -->
    <div class="card p-3 shadow-sm">
        <table class="table table-bordered table-striped">
            <tr>
                <th>NIM</th>
                <th>Nama</th>
                <th>Jurusan</th>
                <th>Nilai</th>
                <th>Aksi</th>
            </tr>

            <?php while($d = mysqli_fetch_array($data)) { ?>
            <tr>
                <td><?= $d['nim'] ?></td>
                <td><?= $d['nama'] ?></td>
                <td><?= $d['jurusan'] ?></td>
                <td><?= $d['nilai'] ?></td>
                <td>
                    <a href="edit.php?id=<?= $d['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a href="hapus.php?id=<?= $d['id'] ?>" class="btn btn-danger btn-sm">Hapus</a>
                </td>
            </tr>
            <?php } ?>
        </table>
    </div>

</div>

</body>
</html>