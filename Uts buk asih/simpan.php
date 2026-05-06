<?php
include 'koneksi.php';

$nim = $_POST['nim'];
$nama = $_POST['nama'];
$jurusan = $_POST['jurusan'];
$nilai = $_POST['nilai'];

mysqli_query($conn, "INSERT INTO siswa VALUES('', '$nim', '$nama', '$jurusan', '$nilai')");

header("Location: index.php");
?>