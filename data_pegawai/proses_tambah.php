<?php 
// Koneksi database
include '../config/koneksi.php';

// Menangkap data yang dikirim dari form
$nama       = $_POST['nama'];
$jabatan    = $_POST['jabatan'];
$alamat     = $_POST['alamat'];
$no_hp      = $_POST['no_hp'];
$tgl_masuk  = $_POST['tgl_masuk'];

// Input data ke database
$query = mysqli_query($koneksi, "INSERT INTO pegawai VALUES(NULL, '$nama', '$jabatan', '$alamat', '$no_hp', '$tgl_masuk')");

// Cek apakah berhasil
if($query){
    // Redirect ke halaman index pegawai
    header("location:index.php");
} else {
    // Tampilkan pesan error jika gagal
    echo "Gagal menyimpan data: " . mysqli_error($koneksi);
}
?>