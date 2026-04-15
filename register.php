<?php
include "koneksi.php";

if(isset($_POST['register'])){
    $u = $_POST['username'];
    $p = $_POST['password'];
    $r = $_POST['role'];

    // CEK USERNAME SUDAH ADA
    $cek = mysqli_query($koneksi, "SELECT * FROM user WHERE username='$u'");

    if(mysqli_num_rows($cek) > 0){
        $error = "Username sudah digunakan!";
    } else {

        mysqli_query($koneksi, "INSERT INTO user (username,password,role) 
        VALUES ('$u','$p','$r')");

        echo "<script>
                alert('Berhasil daftar!');
                window.location='login.php';
              </script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="auth-container">
    <div class="register-box">

        <h2>Register</h2>

        <!-- ALERT ERROR -->
        <?php if(isset($error)) { ?>
            <div class="alert alert-error">
                <?php echo $error; ?>
            </div>
        <?php } ?>

        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>

            <input type="password" name="password" placeholder="Password" required>

            <select name="role" required>
                <option value="">-- Pilih Role --</option>
                <option value="user">User</option>
                <option value="admin">Admin</option>
            </select>

            <button type="submit" name="register">Daftar</button>
        </form>

        <p>Sudah punya akun? <a href="login.php">Login</a></p>

    </div>
</div>

</body>
</html>
