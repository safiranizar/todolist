<?php
session_start();
include "koneksi.php";

if(!isset($_SESSION['role']) || $_SESSION['role'] != "user"){
    header("location:login.php");
    exit;
}

$id_user = $_SESSION['id_user'];
$id_tugas = $_GET['id'];

// Cek apakah sudah pernah ada pengumpulan
$cek = mysqli_query($koneksi, "SELECT * FROM pengumpulan WHERE id_user='$id_user' AND id_tugas='$id_tugas'");

if(mysqli_num_rows($cek) == 0) {
    // Belum pernah, buat data baru dengan status In Progress
    mysqli_query($koneksi, "INSERT INTO pengumpulan (id_user, id_tugas, status) 
                             VALUES ('$id_user', '$id_tugas', 'In Progress')");
}

header("location:dashboard_user.php");
exit;
?>