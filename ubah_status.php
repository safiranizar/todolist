<?php
session_start();
include "koneksi.php";

$id_user = $_SESSION['id'];
$id_tugas = $_POST['id_tugas'];
$status = $_POST['status'];

$nama_file = $_FILES['file']['name'];
$tmp = $_FILES['file']['tmp_name'];

if($nama_file != ""){
    move_uploaded_file($tmp, "uploads/".$nama_file);
}

mysqli_query($koneksi,"
INSERT INTO pengumpulan (id_user, id_tugas, status, tanggal_kumpul, file)
VALUES ('$id_user','$id_tugas','$status',NOW(),'$nama_file')
ON DUPLICATE KEY UPDATE
status='$status',
tanggal_kumpul=NOW(),
file='$nama_file'
");

header("location:dashboard.php");
?>
