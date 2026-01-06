<?php
// Tentukan path dasar secara sederhana
// Jika file ini di-include dari root, $path kosong. Jika dari subfolder, $path = "../"
$path = isset($path_url) ? $path_url : ""; 
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Informasi Pegawai</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <!-- Custom CSS -->
    <link href="<?php echo $path; ?>assets/css/style.css" rel="stylesheet">
</head>
<body>

<div class="wrapper">
    <!-- Sidebar -->
    <nav id="sidebar">
        <div class="sidebar-header">
            <h3><i class="bi bi-buildings-fill"></i> SI PEGAWAI</h3>
            <small>Administrator</small>
        </div>

        <ul class="list-unstyled components">
            <li>
                <a href="<?php echo $path; ?>dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
            </li>
            <li>
                <a href="<?php echo $path; ?>data_pegawai/index.php"><i class="bi bi-people-fill"></i> Data Pegawai</a>
            </li>
            <li>
                <a href="<?php echo $path; ?>cetak/cetak_pegawai.php" target="_blank"><i class="bi bi-printer-fill"></i> Cetak Laporan</a>
            </li>
            <li class="mt-5">
                <a href="<?php echo $path; ?>logout.php" class="text-warning"><i class="bi bi-box-arrow-left"></i> Logout</a>
            </li>
        </ul>
    </nav>

    <!-- Page Content -->
    <div id="content">
        <!-- Navbar Atas (Mobile Toggle & User Info) -->
        <nav class="navbar navbar-expand-lg navbar-light bg-white rounded shadow-sm mb-4">
            <div class="container-fluid">
                <span class="navbar-text">
                    Selamat Datang, <b><?php echo $_SESSION['nama_lengkap']; ?></b> 👋
                </span>
            </div>
        </nav>