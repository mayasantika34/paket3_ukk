<?php
$koneksi = mysqli_connect("localhost", "root", "", "ukk_sarana");

if(!$koneksi){
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>                             