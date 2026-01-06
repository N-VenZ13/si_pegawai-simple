<?php 
// Mengaktifkan session php
session_start();

// Menghubungkan dengan koneksi
include 'config/koneksi.php';

// Menangkap data yang dikirim dari form
$username = mysqli_real_escape_string($koneksi, $_POST['username']);
$password = md5($_POST['password']); // Password di-hash dengan MD5

// Menyeleksi data admin dengan username dan password yang sesuai
$data = mysqli_query($koneksi, "SELECT * FROM admin WHERE username='$username' AND password='$password'");

// Menghitung jumlah data yang ditemukan
$cek = mysqli_num_rows($data);

if($cek > 0){
    // Mengambil data admin
    $row = mysqli_fetch_assoc($data);

    // Membuat session login
    $_SESSION['username'] = $username;
    $_SESSION['nama_lengkap'] = $row['nama_lengkap'];
    $_SESSION['status'] = "login";

    // Redirect ke dashboard
    header("location:dashboard.php");
} else {
    // Redirect kembali ke login jika gagal
    header("location:index.php?pesan=gagal");
}
?>