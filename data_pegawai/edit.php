<?php
session_start();
if ($_SESSION['status'] != "login") {
    header("location:../index.php?pesan=belum_login");
}

include '../config/koneksi.php';

// Ambil ID dari URL
$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM pegawai WHERE id_pegawai='$id'");
$d = mysqli_fetch_array($data);

if(!$d){
    header("location:index.php");
}

// Set path template
$path_url = "../";
include '../template/sidebar.php';
?>

<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card card-custom">
            <div class="card-header bg-white py-3">
                <h5 class="m-0 fw-bold text-primary"><i class="bi bi-pencil-square"></i> Edit Data Pegawai</h5>
            </div>
            <div class="card-body p-4">
                <form action="proses_edit.php" method="POST">
                    <!-- ID Hidden -->
                    <input type="hidden" name="id_pegawai" value="<?php echo $d['id_pegawai']; ?>">

                    <div class="row">
                        <!-- Kolom Kiri -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" name="nama" class="form-control" value="<?php echo $d['nama']; ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Jabatan</label>
                                <select name="jabatan" class="form-select" required>
                                    <option value="<?php echo $d['jabatan']; ?>" selected hidden><?php echo $d['jabatan']; ?> (Saat ini)</option>
                                    <option value="Manager">Manager</option>
                                    <option value="Supervisor">Supervisor</option>
                                    <option value="Staff Admin">Staff Admin</option>
                                    <option value="Staff Gudang">Staff Gudang</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Nomor HP</label>
                                <input type="number" name="no_hp" class="form-control" value="<?php echo $d['no_hp']; ?>" required>
                            </div>
                        </div>

                        <!-- Kolom Kanan -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Tanggal Masuk</label>
                                <input type="date" name="tgl_masuk" class="form-control" value="<?php echo $d['tgl_masuk']; ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Alamat Lengkap</label>
                                <textarea name="alamat" class="form-control" rows="4" required><?php echo $d['alamat']; ?></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end mt-4">
                        <a href="index.php" class="btn btn-secondary me-2"><i class="bi bi-arrow-left"></i> Batal</a>
                        <button type="submit" class="btn btn-primary-custom"><i class="bi bi-check-circle"></i> Update Data</button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../template/footer.php'; ?>