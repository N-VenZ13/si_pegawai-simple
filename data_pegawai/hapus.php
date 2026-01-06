<?php 
include '../config/koneksi.php';

// Menangkap ID dari URL
$id = $_GET['id'];

// Menghapus data dari database
$query = mysqli_query($koneksi, "DELETE FROM pegawai WHERE id_pegawai='$id'");

if($query){
    header("location:index.php");
} else {
    echo "Gagal menghapus data: " . mysqli_error($koneksi);
}
?>