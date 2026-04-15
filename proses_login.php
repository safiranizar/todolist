<?php
// Mulai session
session_start();
// Panggil file koneksi database
include 'koneksi.php';

// Cek apakah form dikirim dengan metode POST
if($_SERVER['REQUEST_METHOD'] == "POST"){

    // Ambil username dari form dan bersihkan dari karakter jahat
    $u = mysqli_real_escape_string($koneksi, $_POST['username']);
    
    // Ambil password dari form dan bersihkan dari karakter jahat
    $p = mysqli_real_escape_string($koneksi, $_POST['password']);

    // Cari user di database berdasarkan username dan password
    $data = mysqli_query($koneksi, "SELECT * FROM user WHERE username='$u' AND password='$p'");
    
    // Jika user ditemukan
    if(mysqli_num_rows($data) > 0){
        // Ambil data user
        $user = mysqli_fetch_assoc($data);

        // Simpan id user ke session
        $_SESSION['id_user'] = $user['id_user'];
        
        // Simpan username ke session
        $_SESSION['username'] = $user['username'];
        
        // Simpan role (admin/user) ke session
        // strtolower = kecilkan semua huruf, trim = hapus spasi
        $_SESSION['role'] = strtolower(trim($user['role']));

        // Jika role nya admin, pindah ke halaman admin
        if($_SESSION['role'] == "admin"){
            header("location:dashboard_admin.php");
        } 
        // Jika role nya user, pindah ke halaman user
        else {
            header("location:dashboard_user.php");
        }
        exit;

    } 
    // Jika user tidak ditemukan
    else {
        // Tampilkan pesan error dan kembali ke login
        echo "<script>
                alert('Username atau password salah!');
                window.location='login.php';
              </script>";
    }
}
?>