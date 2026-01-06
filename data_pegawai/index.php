<?php
session_start();
if ($_SESSION['status'] != "login") {
    header("location:../index.php?pesan=belum_login");
}
include '../config/koneksi.php';

// Set path naik satu folder (karena ini di dalam folder data_pegawai)
$path_url = "../";
include '../template/sidebar.php';
?>

<div class="card card-custom">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="m-0 fw-bold text-primary"><i class="bi bi-table"></i> Data Pegawai</h5>
        <div>
            <a href="tambah.php" class="btn btn-accent btn-sm"><i class="bi bi-plus-circle"></i> Tambah Pegawai</a>
            <a href="../cetak/cetak_pegawai.php" target="_blank" class="btn btn-dark btn-sm"><i class="bi bi-printer"></i> Cetak</a>
        </div>
    </div>
    
    <div class="card-body">
        <!-- Search Box -->
        <form action="index.php" method="GET" class="mb-4">
            <div class="input-group">
                <input type="text" name="cari" class="form-control" placeholder="Cari nama atau jabatan..." value="<?php if(isset($_GET['cari'])){ echo $_GET['cari']; } ?>">
                <button class="btn btn-primary-custom" type="submit"><i class="bi bi-search"></i> Cari</button>
                <?php if(isset($_GET['cari'])): ?>
                    <a href="index.php" class="btn btn-secondary"><i class="bi bi-x-circle"></i> Reset</a>
                <?php endif; ?>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nama Pegawai</th>
                        <th>Jabatan</th>
                        <th>Alamat</th>
                        <th>No. HP</th>
                        <th>Tgl Masuk</th>
                        <th width="120">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    if(isset($_GET['cari'])){
                        $cari = $_GET['cari'];
                        $query = "SELECT * FROM pegawai WHERE nama LIKE '%$cari%' OR jabatan LIKE '%$cari%' ORDER BY id_pegawai DESC";
                    } else {
                        $query = "SELECT * FROM pegawai ORDER BY id_pegawai DESC";
                    }
                    $data = mysqli_query($koneksi, $query);
                    
                    if(mysqli_num_rows($data) == 0){
                        echo "<tr><td colspan='7' class='text-center text-muted'>Data tidak ditemukan.</td></tr>";
                    }

                    while($d = mysqli_fetch_array($data)){
                    ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td class="fw-bold"><?php echo $d['nama']; ?></td>
                        <td><span class="badge bg-secondary"><?php echo $d['jabatan']; ?></span></td>
                        <td><?php echo $d['alamat']; ?></td>
                        <td><?php echo $d['no_hp']; ?></td>
                        <td><?php echo date('d-m-Y', strtotime($d['tgl_masuk'])); ?></td>
                        <td>
                            <a href="edit.php?id=<?php echo $d['id_pegawai']; ?>" class="btn btn-warning btn-sm text-white" title="Edit"><i class="bi bi-pencil-square"></i></a>
                            <a href="hapus.php?id=<?php echo $d['id_pegawai']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus data ini?')" title="Hapus"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../template/footer.php'; ?>