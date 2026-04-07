<?php
include 'koneksi.php';

$id = $_GET['id'];

// hapus dari aspirasi dulu (relasi)
mysqli_query($koneksi, "DELETE FROM aspirasi WHERE id_pelaporan='$id'");

// hapus dari input
mysqli_query($koneksi, "DELETE FROM input_aspirasi WHERE id_pelaporan='$id'");

header("Location: data-pengaduan.php");
?>