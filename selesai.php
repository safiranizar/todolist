<?php
// Memulai session untuk mengetahui user yang login
session_start();
// Menghubungkan ke database
include "koneksi.php";

// Mengambil id user dari session
$id_user = $_SESSION['id_user'];
// Mengambil id tugas dari URL (method GET)
$id_tugas = $_GET['id'];

// Mengupdate status tugas menjadi Done (selesai)
// WHERE digunakan untuk memastikan hanya tugas milik user ini yang diupdate
mysqli_query($koneksi,"
UPDATE pengumpulan 
SET status='Done' 
WHERE id_user='$id_user' AND id_tugas='$id_tugas'
");

// Setelah update, kembali ke halaman dashboard user
header("location:dashboard_user.php");
// Menghentikan eksekusi kode setelah redirect
exit;
?>