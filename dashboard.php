<?php 
session_start();
if($_SESSION['status'] != "login"){
    header("location:index.php?pesan=belum_login");
}
include 'config/koneksi.php';

// Hitung jumlah pegawai
$data_pegawai = mysqli_query($koneksi, "SELECT * FROM pegawai");
$jumlah_pegawai = mysqli_num_rows($data_pegawai);

// Set path untuk template (karena dashboard ada di root, path kosong)
$path_url = ""; 
include 'template/sidebar.php'; 
?>

<div class="row">
    <div class="col-md-12">
        <h2 class="mb-4">Dashboard Overview</h2>
    </div>
</div>

<div class="row">
    <!-- Card Statistik -->
    <div class="col-md-4">
        <div class="card card-custom bg-white border-start border-5 border-primary p-3">
            <div class="d-flex align-items-center">
                <div class="display-4 text-primary me-3">
                    <i class="bi bi-people"></i>
                </div>
                <div>
                    <h5 class="text-muted mb-0">Total Pegawai</h5>
                    <h2 class="fw-bold mb-0"><?php echo $jumlah_pegawai; ?></h2>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card card-custom bg-white border-start border-5 border-warning p-3">
            <div class="d-flex align-items-center">
                <div class="display-4 text-warning me-3">
                    <i class="bi bi-calendar-check"></i>
                </div>
                <div>
                    <h5 class="text-muted mb-0">Tanggal Hari Ini</h5>
                    <h4 class="fw-bold mb-0"><?php echo date('d M Y'); ?></h4>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-12 mt-5">
        <div class="card card-custom">
            <div class="card-body">
                <h4>Akses Sistem</h4>
                <p>Gunakan menu di sidebar sebelah kiri untuk mengelola data pegawai atau mencetak laporan.</p>
                <a href="data_pegawai/index.php" class="btn btn-primary-custom px-4">Kelola Data Sekarang</a>
            </div>
        </div>
    </div>
</div>

<?php include 'template/footer.php'; ?>