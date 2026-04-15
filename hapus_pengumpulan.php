<?php
session_start();
include "koneksi.php";

// Cek login admin
if(!isset($_SESSION['role']) || $_SESSION['role'] != "admin"){
    header("location:login.php");
    exit;
}

// Cek ada id pengumpulan
if(!isset($_GET['id'])){
    header("location:dashboard_admin.php");
    exit;
}

$id = $_GET['id'];

// Ambil data status dan file
$data = mysqli_query($koneksi, "SELECT status, file FROM pengumpulan WHERE id='$id'");
$d = mysqli_fetch_assoc($data);

// Jika status Done, tidak bisa dihapus
if($d['status'] == 'Done') {
    echo "<script>alert('Tugas yang sudah selesai (Done) tidak bisa dihapus!'); window.location='dashboard_admin.php';</script>";
    exit;
}

// Hapus file dari folder uploads
if($d['file'] && file_exists("uploads/".$d['file'])){
    unlink("uploads/".$d['file']);
}

// Hapus data pengumpulan
mysqli_query($koneksi, "DELETE FROM pengumpulan WHERE id='$id'");

echo "<script>alert('Data pengumpulan berhasil dihapus!'); window.location='dashboard_admin.php';</script>";
exit;
?>