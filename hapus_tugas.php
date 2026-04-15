<?php
session_start();
include "koneksi.php";

// Cek login admin
if(!isset($_SESSION['role']) || $_SESSION['role'] != "admin"){
    header("location:login.php");
    exit;
}

// Cek ada id tugas
if(!isset($_GET['id'])){
    header("location:dashboard_admin.php");
    exit;
}

$id_tugas = $_GET['id'];

// Ambil semua file yang terkait dengan tugas ini
$query_file = mysqli_query($koneksi, "SELECT file FROM pengumpulan WHERE id_tugas='$id_tugas'");
while($file_data = mysqli_fetch_assoc($query_file)) {
    if(!empty($file_data['file']) && file_exists("uploads/".$file_data['file'])){
        unlink("uploads/".$file_data['file']);
    }
}

// Hapus semua data pengumpulan yang terkait
mysqli_query($koneksi, "DELETE FROM pengumpulan WHERE id_tugas='$id_tugas'");

// Hapus tugas dari database
mysqli_query($koneksi, "DELETE FROM tugas WHERE id='$id_tugas'");

echo "<script>alert('Tugas berhasil dihapus untuk SEMUA user!'); window.location='dashboard_admin.php';</script>";
exit;
?>