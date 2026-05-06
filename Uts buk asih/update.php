<?php
include 'koneksi.php';

$id = $_POST['id'];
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
?>