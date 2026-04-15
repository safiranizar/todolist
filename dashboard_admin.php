<?php
// Mulai session untuk menyimpan data login
session_start();
include "koneksi.php";

// Cek apakah user sudah login sebagai admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin"){ 
    header("location:login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard Admin</title>
<link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
</head>
<body>

<div class="header">DASHBOARD ADMIN</div>

<div class="container">
    <!-- Tampilkan nama admin yang login -->
    <p>Halo, <b><?= $_SESSION['username'] ?></b></p>

    <!-- Tombol untuk buat tugas baru dan logout -->
    <a class="btn btn-tambah" href="tambah_guru.php">Buat Tugas</a>
    <a class="btn btn-logout" href="logout.php">Logout</a>

    <?php
    // Hitung jumlah total tugas dari tabel tugas
    $total_tugas = mysqli_fetch_array(mysqli_query($koneksi, "SELECT COUNT(*) as jml FROM tugas"));
    
    // Hitung jumlah user biasa (bukan admin)
    $total_user = mysqli_fetch_array(mysqli_query($koneksi, "SELECT COUNT(*) as jml FROM user WHERE role='user'"));
    
    // Hitung jumlah admin
    $total_admin = mysqli_fetch_array(mysqli_query($koneksi, "SELECT COUNT(*) as jml FROM user WHERE role='admin'"));
    
    // Hitung jumlah data pengumpulan tugas
    $total_pengumpulan = mysqli_fetch_array(mysqli_query($koneksi, "SELECT COUNT(*) as jml FROM pengumpulan"));
    ?>

    <!-- 4 kartu statistik untuk menampilkan angka penting -->
    <div class="card-wrapper">
        <div class="card">
            <b>Total Task</b><br>
            <span><?= $total_tugas['jml'] ?></span>
        </div>
        <div class="card">
            <b>Total User</b><br>
            <span><?= $total_user['jml'] ?></span>
        </div>
        <div class="card">
            <b>Admin Aktif</b><br>
            <span><?= $total_admin['jml'] ?></span>
        </div>
        <div class="card">
            <b>Pengumpulan</b><br>
            <span><?= $total_pengumpulan['jml'] ?></span>
        </div>
    </div>

    <div class="main">
        
        <!-- Bagian kiri: Tabel daftar pengumpulan tugas dari user -->
        <div class="content">
            <b>Daftar Pengumpulan Tugas dari User</b>
            <div class="table-responsive">
                <table class="table-pengumpulan">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>User</th>
                            <th>Tugas</th>
                            <th>Deskripsi</th>
                            <th>Status</th>
                            <th>Tgl Kumpul</th>
                            <th>File</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        // Query menggabungkan 3 tabel: pengumpulan, user, dan tugas
                        $query = mysqli_query($koneksi, "
                            SELECT 
                                p.id,
                                p.status,
                                p.tanggal_kumpul,
                                p.file,
                                u.username,
                                t.judul as tugas_judul,
                                t.deskripsi as tugas_deskripsi,
                                t.id as tugas_id
                            FROM pengumpulan p
                            JOIN user u ON p.id_user = u.id_user
                            JOIN tugas t ON p.id_tugas = t.id
                            ORDER BY p.tanggal_kumpul DESC
                        ");
                        
                        // Jika ada data pengumpulan, tampilkan satu per satu
                        if(mysqli_num_rows($query) > 0) {
                            while($d = mysqli_fetch_array($query)) {
                                // Ambil ekstensi file untuk menentukan tampilan
                                $ekstensi = strtolower(pathinfo($d['file'], PATHINFO_EXTENSION));
                                // Daftar ekstensi gambar
                                $image_ext = array('jpg', 'jpeg', 'png', 'gif', 'webp');
                        ?>
                        <tr>
                            <td data-label="No"><?= $no++ ?></td>
                            <td data-label="User"><?= $d['username'] ?></td>
                            <td data-label="Tugas"><?= $d['tugas_judul'] ?></td>
                            <td data-label="Deskripsi" class="deskripsi-cell"><?= nl2br(htmlspecialchars($d['tugas_deskripsi'])) ?></td>
                            <td data-label="Status"><?= $d['status'] ?></td>
                            <td data-label="Tgl Kumpul"><?= $d['tanggal_kumpul'] ?></td>
                            <td data-label="File">
                                <?php if(!empty($d['file'])) { 
                                    // Hanya tampilkan file jika status sudah Done
                                    if($d['status'] == 'Done') {
                                        if(in_array($ekstensi, $image_ext)) { ?>
                                            <!-- Jika file gambar: tombol Lihat akan membuka pop up -->
                                            <a href="javascript:void(0)" class="btn btn-info" onclick="openModal('uploads/<?= $d['file'] ?>')">Lihat</a>
                                        <?php } else { ?>
                                            <!-- Jika file PDF/Word/Excel: tombol Lihat File buka tab baru -->
                                            <a class="btn btn-info" href="uploads/<?= $d['file'] ?>" target="_blank">Lihat File</a>
                                        <?php } 
                                    } else { ?>
                                        <!-- Jika status belum Done, file belum bisa dilihat -->
                                        <span style="color: gray;">Belum bisa dilihat</span>
                                    <?php } ?>
                                <?php } else { ?>
                                    Tidak ada file
                                <?php } ?>
                            </td>
                            <td data-label="Aksi">
                                <!-- Tombol edit untuk mengubah data tugas -->
                                <a class="btn btn-edit" href="edit_tugas.php?id=<?= $d['tugas_id'] ?>">Edit</a>
                                <!-- Tombol hapus untuk menghapus data pengumpulan user ini saja -->
                                <a class="btn btn-hapus" href="hapus_pengumpulan.php?id=<?= $d['id'] ?>" onclick="return confirm('Yakin hapus tugas ini untuk user <?= $d['username'] ?>?')">Hapus</a>
                            </td>
                        </tr>
                        <?php 
                            }
                        } else {
                            // Jika tidak ada data pengumpulan
                            echo "<td><td colspan='8' class='text-center'>Belum ada pengumpulan tugas<\/td><\/tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Bagian kanan: Tabel daftar semua user -->
        <div class="sidebar-user">
            <b>Daftar User</b>
            <div class="table-responsive">
                <table class="table-user">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Username</th>
                            <th>Role</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Ambil semua data user dari database, urutkan berdasarkan id
                        $user = mysqli_query($koneksi, "SELECT * FROM user ORDER BY id_user");
                        
                        // Jika ada data user, tampilkan satu per satu
                        if(mysqli_num_rows($user) > 0) {
                            while($u = mysqli_fetch_array($user)) {
                        ?>
                        <tr>
                            <td data-label="ID"><?= $u['id_user'] ?></td>
                            <td data-label="Username"><?= $u['username'] ?></td>
                            <td data-label="Role"><?= $u['role'] ?></td>
                        </tr>
                        <?php 
                            }
                        } else {
                            // Jika belum ada user
                            echo "<td><td colspan='3' class='text-center'>Belum ada user<\/td><\/tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal pop up untuk melihat gambar -->
<div id="imageModal" class="modal">
    <span class="close" onclick="closeModal()">&times;</span>
    <img class="modal-content" id="modalImage">
</div>

<script>
// Fungsi untuk membuka modal dengan gambar yang dipilih
function openModal(imageSrc) {
    document.getElementById("imageModal").style.display = "block";
    document.getElementById("modalImage").src = imageSrc;
}

// Fungsi untuk menutup modal
function closeModal() {
    document.getElementById("imageModal").style.display = "none";
}

// Tutup modal jika klik di luar gambar
window.onclick = function(event) {
    var modal = document.getElementById("imageModal");
    if (event.target == modal) {
        modal.style.display = "none";
    }
}
</script>

</body>
</html>