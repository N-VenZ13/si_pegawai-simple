<?php 
include '../config/koneksi.php';

// Menangkap data dari form
$id         = $_POST['id_pegawai'];
$nama       = $_POST['nama'];
$jabatan    = $_POST['jabatan'];
$alamat     = $_POST['alamat'];
$no_hp      = $_POST['no_hp'];
$tgl_masuk  = $_POST['tgl_masuk'];

// Update data di database
$query = mysqli_query($koneksi, "UPDATE pegawai SET nama='$nama', jabatan='$jabatan', alamat='$alamat', no_hp='$no_hp', tgl_masuk='$tgl_masuk' WHERE id_pegawai='$id'");

if($query){
    header("location:index.php");
} else {
    echo "Gagal update data: " . mysqli_error($koneksi);
}
?>