<?php
// Mulai session
session_start();
include "koneksi.php";

// Cek apakah admin yang login
if(!isset($_SESSION['username']) || $_SESSION['role'] != "admin"){
    header("location:login.php");
    exit;
}

// Cek apakah ada id tugas yang dikirim
if(!isset($_GET['id'])){
    header("location:dashboard_admin.php");
    exit;
}

$id = $_GET['id'];

// Ambil data tugas dari database berdasarkan id
$data = mysqli_query($koneksi, "SELECT * FROM tugas WHERE id='$id'");
$d = mysqli_fetch_array($data);

// Proses update jika tombol update ditekan
if(isset($_POST['update'])){
    $judul = $_POST['judul'];
    $deskripsi = $_POST['deskripsi'];
    $tanggal = $_POST['tanggal'];
    
    // Update data tugas di database
    mysqli_query($koneksi, "UPDATE tugas SET 
        judul='$judul', 
        deskripsi='$deskripsi', 
        tanggal='$tanggal' 
        WHERE id='$id'");
    
    // Kembali ke dashboard admin
    header("location:dashboard_admin.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Tugas</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="auth-container">
    <div class="auth-box">
        <h2>Edit Tugas</h2>
        
        <form method="POST">
            <label>Judul</label>
            <input type="text" name="judul" value="<?= $d['judul'] ?>" required>
            
            <label>Deskripsi</label>
            <textarea name="deskripsi" rows="4" required><?= $d['deskripsi'] ?></textarea>
            
            <label>Tanggal</label>
            <input type="date" name="tanggal" value="<?= $d['tanggal'] ?>" min="<?= date('Y-m-d'); ?>" required>
            
            <button type="submit" name="update">Update</button>
        </form>
    </div>
</div>

</body>
</html>