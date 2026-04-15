<?php
// Mulai session dan koneksi database
session_start();
include "koneksi.php";

// Cek apakah user sudah login
if(!isset($_SESSION['role']) || $_SESSION['role'] != "user"){
    header("location:login.php");
    exit;
}

// Cek apakah id user ada di session
if(!isset($_SESSION['id_user'])){
    header("location:login.php");
    exit;
}

// Ambil id user dari session
$id_user = $_SESSION['id_user'];

// Hitung tugas yang sudah selesai (status Done)
$done = mysqli_fetch_array(mysqli_query($koneksi,"
    SELECT COUNT(*) as jml 
    FROM pengumpulan 
    WHERE id_user='$id_user' AND status='Done'
"));

// Hitung tugas yang sedang dikerjakan (status In Progress)
$progress = mysqli_fetch_array(mysqli_query($koneksi,"
    SELECT COUNT(*) as jml 
    FROM pengumpulan 
    WHERE id_user='$id_user' AND status='In Progress'
"));

// Hitung tugas yang belum dikerjakan (belum ada di tabel pengumpulan)
$open = mysqli_fetch_array(mysqli_query($koneksi,"
    SELECT COUNT(*) as jml 
    FROM tugas 
    WHERE id NOT IN (
        SELECT id_tugas FROM pengumpulan WHERE id_user='$id_user'
    )
"));
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard User</title>
<link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
</head>
<body>

<div class="header">DASHBOARD USER</div>

<div class="container">
    <!-- Sapaan user -->
    <p>Halo, <b><?= $_SESSION['username'] ?> (user)</b></p>
    
    <!-- Tombol logout -->
    <a class="btn btn-logout" href="logout.php">Logout</a>

    <!-- 3 kartu statistik untuk user -->
    <div class="card-wrapper">
        <div class="card">
            <b>Open</b><br>
            <span><?= $open['jml'] ?></span>
        </div>
        <div class="card">
            <b>In Progress</b><br>
            <span><?= $progress['jml'] ?></span>
        </div>
        <div class="card">
            <b>Done</b><br>
            <span><?= $done['jml'] ?></span>
        </div>
    </div>

    <!-- Tabel daftar tugas -->
    <div class="table-responsive">
        <table class="table-data">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul</th>
                    <th>Deskripsi</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                
                // Query ambil semua tugas dan cek status user
                // LEFT JOIN digunakan agar semua tugas tetap muncul meskipun belum dikerjakan
                $data = mysqli_query($koneksi,"
                    SELECT 
                        tugas.id,
                        tugas.judul,
                        tugas.deskripsi,
                        tugas.tanggal,
                        pengumpulan.status,
                        pengumpulan.file,
                        pengumpulan.id as id_pengumpulan
                    FROM tugas
                    LEFT JOIN pengumpulan 
                        ON tugas.id = pengumpulan.id_tugas 
                        AND pengumpulan.id_user='$id_user'
                    ORDER BY tugas.tanggal DESC
                ");

                // Looping tampilkan setiap tugas
                while($d = mysqli_fetch_array($data)){
                    
                    // Cek status tugas (Done, In Progress, atau Belum dikerjakan)
                    $status_tugas = !empty($d['status']) ? $d['status'] : "Belum dikerjakan";
                    
                    // Class warna untuk status (hijau, oranye, merah)
                    $status_class = "";
                    if($status_tugas == "Done") {
                        $status_class = "status-done";
                    } elseif($status_tugas == "In Progress") {
                        $status_class = "status-progress";
                    } else {
                        $status_class = "status-open";
                    }
                    
                    // Ambil ekstensi file untuk menentukan tampilan
                    $ekstensi = strtolower(pathinfo($d['file'], PATHINFO_EXTENSION));
                    // Daftar ekstensi gambar
                    $image_ext = array('jpg', 'jpeg', 'png', 'gif', 'webp');
                ?>
                <tr>
                    <td data-label="No"><?= $no++ ?></td>
                    <!--  XSS DI SINI -->
                    <td data-label="Judul"><?= htmlspecialchars($d['judul']) ?></td> 
                    <td data-label="Deskripsi" class="deskripsi-cell"><?= nl2br(htmlspecialchars($d['deskripsi'])) ?></td>
                    <td data-label="Tanggal"><?= $d['tanggal'] ?></td>
                    <td data-label="Status" class="<?= $status_class ?>"><?= $status_tugas ?></td>
                    <td data-label="Aksi">
                        
                        <!-- Jika status Done (tugas sudah selesai) -->
                        <?php if($status_tugas == "Done") { ?>
                            <button class="btn-disabled" disabled>Sudah Selesai</button>
                            <?php if(!empty($d['file'])){ 
                                if(in_array($ekstensi, $image_ext)) { ?>
                                    <!-- Jika file gambar: tombol Lihat akan membuka pop up -->
                                    <a href="javascript:void(0)" class="btn btn-info" onclick="openModal('uploads/<?= $d['file'] ?>')">Lihat</a>
                                <?php } else { ?>
                                    <!-- Jika file PDF/Word/Excel: tombol Lihat File buka tab baru -->
                                    <a class="btn btn-info" href="uploads/<?= $d['file'] ?>" target="_blank">Lihat File</a>
                                <?php } ?>
                            <?php } ?>
                            
                        <!-- Jika status In Progress (sedang dikerjakan) -->
                        <?php } elseif($status_tugas == "In Progress") { ?>
                            <!-- Form upload file (file belum bisa dilihat sampai status Done) -->
                            <form action="kumpulkan.php" method="POST" enctype="multipart/form-data" class="form-upload">
                                <input type="hidden" name="id_tugas" value="<?= $d['id'] ?>">
                                <input type="file" name="file" class="input-file" required 
                                       accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png,.gif">
                                <button type="submit" class="btn btn-primary">Kumpulkan</button>
                                <br>
                                <small class="info-file">* Format: PDF, Word, Excel, Gambar (Max 5MB)</small>
                            </form>
                            
                        <!-- Jika status Belum dikerjakan -->
                        <?php } else { ?>
                            <!-- Tombol Kerjakan untuk memulai mengerjakan tugas -->
                            <!-- Akan mengarah ke mulai.php yang mengubah status jadi In Progress -->
                            <a href="mulai.php?id=<?= $d['id'] ?>" class="btn btn-primary">Kerjakan</a>
                        <?php } ?>
                        
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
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