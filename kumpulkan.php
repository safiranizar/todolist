<?php
// Memulai session untuk mengetahui user yang login
session_start();
// Menghubungkan ke database
include "koneksi.php";

// Mengambil id user dari session
$id_user = $_SESSION['id_user'];
// Mengambil id tugas dari form yang dikirim
$id_tugas = $_POST['id_tugas'];

// Status langsung diubah menjadi Done (selesai)
// Jika ingin In Progress, ganti "Done" menjadi "In Progress"
$status = "Done";

// Mengambil nama asli file yang diupload user
$nama_file = $_FILES['file']['name'];
// Mengambil lokasi sementara file di server
$tmp_file = $_FILES['file']['tmp_name'];

// Membuat nama file unik agar tidak bentrok
// time() = timestamp saat ini, misal 1744700000
// str_replace() = mengganti spasi dengan underscore _
$nama_unik = time() . "_" . str_replace(' ', '_', $nama_file);

// Memindahkan file dari folder sementara ke folder uploads
move_uploaded_file($tmp_file, "uploads/" . $nama_unik);

// Mengecek apakah user sudah pernah upload tugas ini sebelumnya
$cek = mysqli_query($koneksi, "SELECT * FROM pengumpulan WHERE id_user='$id_user' AND id_tugas='$id_tugas'");

// Jika sudah pernah upload (data ditemukan)
if(mysqli_num_rows($cek) > 0){
    // Update data lama (timpa file lama dengan yang baru)
    mysqli_query($koneksi, "UPDATE pengumpulan 
        SET status='$status', file='$nama_unik', tanggal_kumpul=NOW()
        WHERE id_user='$id_user' AND id_tugas='$id_tugas'");
} 
// Jika belum pernah upload
else {
    // Insert data baru ke database
    mysqli_query($koneksi, "INSERT INTO pengumpulan (id_user, id_tugas, status, file, tanggal_kumpul)
        VALUES ('$id_user', '$id_tugas', '$status', '$nama_unik', NOW())");
}

// Menampilkan pesan sukses dan kembali ke dashboard user
echo "<script>alert('Tugas berhasil dikumpulkan!'); window.location='dashboard_user.php';</script>";
exit;
?>