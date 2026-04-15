<?php
include "koneksi.php";

$username = $_POST['username'];
$password = $_POST['password'];
$role = $_POST['role'];

// CEK APAKAH USERNAME SUDAH ADA 
$cek = mysqli_query($koneksi,"SELECT * FROM user WHERE username='$username'");

if(mysqli_num_rows($cek) > 0){
    echo "Username sudah digunakan!";
    exit;
}

// KALAU BELUM ADA → simpan
mysqli_query($koneksi,"
INSERT INTO user (username, password, role)
VALUES ('$username','$password','$role')
");

header("location:login.php");
?>
