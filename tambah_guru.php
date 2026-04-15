<?php
// Koneksi ke database
include "koneksi.php";

// Cek apakah tombol simpan sudah ditekan
if(isset($_POST['simpan'])){
    // Ambil data dari form
    $judul = $_POST['judul'];
    $deskripsi = $_POST['deskripsi'];
    $tanggal = $_POST['tanggal'];

    // Simpan data ke database tabel tugas
    $query = mysqli_query($koneksi, "INSERT INTO tugas (judul, deskripsi, tanggal) 
    VALUES ('$judul','$deskripsi','$tanggal')");

    // Jika berhasil, pindah ke dashboard admin
    if($query){
        header("location:dashboard_admin.php");
    } else {
        // Jika gagal, tampilkan pesan error
        echo "Gagal: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Tugas</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="auth-container">
    <div class="auth-box">
        <h2>Tambah Tugas</h2>

        <form method="POST">
            <!-- Label Judul -->
            <label>Judul Tugas</label>
            <input type="text" name="judul" placeholder="Masukkan judul tugas" required>

            <!-- Label Deskripsi -->
            <label>Deskripsi</label>
            <textarea name="deskripsi" placeholder="Masukkan deskripsi tugas" rows="4" required></textarea>

            <!-- Label Tanggal -->
            <label>Tanggal</label>
             <input type="date" name="tanggal" min="<?= date('Y-m-d'); ?>" required>

            <!-- Tombol simpan -->
            <button type="submit" name="simpan">Simpan</button>
        </form>
    </div>
</div>

</body>
</html>