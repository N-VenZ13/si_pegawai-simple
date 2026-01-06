<?php
session_start();
if ($_SESSION['status'] != "login") {
    header("location:../index.php?pesan=belum_login");
}

// Set path template
$path_url = "../";
include '../template/sidebar.php';
?>

<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card card-custom">
            <div class="card-header bg-white py-3">
                <h5 class="m-0 fw-bold text-primary"><i class="bi bi-person-plus-fill"></i> Form Tambah Pegawai</h5>
            </div>
            <div class="card-body p-4">
                <form action="proses_tambah.php" method="POST">
                    
                    <div class="row">
                        <!-- Kolom Kiri -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" name="nama" class="form-control" placeholder="Contoh: Budi Santoso" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Jabatan</label>
                                <select name="jabatan" class="form-select" required>
                                    <option value="">-- Pilih Jabatan --</option>
                                    <option value="Manager">Manager</option>
                                    <option value="Supervisor">Supervisor</option>
                                    <option value="Staff Admin">Staff Admin</option>
                                    <option value="Staff Gudang">Staff Gudang</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Nomor HP</label>
                                <input type="number" name="no_hp" class="form-control" placeholder="08xxxx" required>
                            </div>
                        </div>

                        <!-- Kolom Kanan -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Tanggal Masuk</label>
                                <input type="date" name="tgl_masuk" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Alamat Lengkap</label>
                                <textarea name="alamat" class="form-control" rows="4" placeholder="Masukkan alamat lengkap..." required></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end mt-4">
                        <a href="index.php" class="btn btn-secondary me-2"><i class="bi bi-arrow-left"></i> Kembali</a>
                        <button type="submit" class="btn btn-primary-custom"><i class="bi bi-save"></i> Simpan Data</button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../template/footer.php'; ?>