<?php
// Memulai session untuk menyimpan data user yang login
session_start();

// Menyertakan file koneksi database (walaupun di file ini tidak dipakai, 
// tapi disertakan untuk antisipasi jika nanti butuh)
include "koneksi.php";

// PENGECEKAN SESSION: APAKAH SUDAH LOGIN? 
// Jika user sudah memiliki session 'role' (artinya sudah login)
if(isset($_SESSION['role'])){
    
    // Cek role user yang login
    if($_SESSION['role'] == "admin"){
        // Jika admin, langsung arahkan ke dashboard admin
        header("location:dashboard_admin.php");
    } else {
        // Jika user biasa, langsung arahkan ke dashboard user
        header("location:dashboard_user.php");
    }
    exit; // Hentikan eksekusi script setelah redirect
}
// Jika belum login, lanjutkan menampilkan halaman login di bawah
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<!-- CSS dengan parameter versi untuk menghindari cache browser -->
<link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
</head>
<body>

<!-- Container untuk form login -->
<div class="auth-container">
    <div class="auth-box">

        <h2>Login</h2>

        <!-- 
            FORM LOGIN
            - Method POST: data dikirim secara tersembunyi (tidak di URL)
            - Action ke "proses_login.php": file yang memproses validasi login
        -->
        <form method="POST" action="proses_login.php">

            <!-- Input field username -->
            <input type="text" name="username" placeholder="Username" required>

            <!-- Input field password (type password = karakter tersembunyi) -->
            <input type="password" name="password" placeholder="Password" required>

            <!-- Tombol submit untuk mengirim form -->
            <button type="submit">Login</button>

            <!-- Link ke halaman registrasi untuk user baru -->
            <p>
                Belum punya akun? 
                <a href="register.php">Daftar di sini</a>
            </p>

        </form>

    </div>
</div>

</body>
</html>