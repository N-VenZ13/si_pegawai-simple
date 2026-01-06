<?php
session_start();
if ($_SESSION['status'] != "login") {
    header("location:../index.php?pesan=belum_login");
}

include '../config/koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Pegawai</title>
    <style>
        /* Reset & Font Dasar */
        body {
            font-family: "Times New Roman", Times, serif;
            font-size: 12pt;
            margin: 20px auto;
            width: 210mm; /* Lebar A4 */
            color: #000;
        }

        /* --- Style Kop Surat --- */
        .kop-surat {
            width: 100%;
            border-bottom: 4px double #000; /* Garis ganda di bawah kop */
            padding-bottom: 10px;
            margin-bottom: 20px;
            display: table;
        }
        .kop-logo {
            display: table-cell;
            vertical-align: middle;
            width: 100px;
            text-align: left;
        }
        .kop-logo img {
            width: 80px;
        }
        .kop-text {
            display: table-cell;
            vertical-align: middle;
            text-align: center;
        }
        .kop-text h2 {
            margin: 0;
            font-size: 18pt;
            text-transform: uppercase;
            font-weight: bold;
        }
        .kop-text p {
            margin: 2px 0;
            font-size: 10pt;
        }

        /* --- Style Tabel Data --- */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        table, th, td {
            border: 1px solid black;
        }
        th, td {
            padding: 8px;
            vertical-align: middle;
        }
        th {
            background-color: #f0f0f0;
            text-align: center;
            font-weight: bold;
        }
        td {
            font-size: 11pt;
        }
        .center { text-align: center; }

        /* --- Tanda Tangan --- */
        .ttd-container {
            margin-top: 50px;
            width: 100%;
            display: table;
        }
        .ttd-box {
            display: table-cell;
            width: 60%;
        }
        .ttd-box-right {
            display: table-cell;
            width: 40%;
            text-align: center;
        }

        /* Hilangkan elemen non-cetak */
        @media print {
            .no-print { display: none; }
            @page { margin: 2cm; }
        }
    </style>
</head>
<body>

    <!-- Tombol Navigasi (Hilang saat diprint) -->
    <div class="no-print" style="position: fixed; top: 20px; right: 20px; background: #fff; border: 1px solid #ccc; padding: 10px; border-radius: 5px; box-shadow: 0 0 10px rgba(0,0,0,0.1);">
        <button onclick="window.print()" style="cursor:pointer; background: #0d6efd; color: white; border: none; padding: 8px 15px; border-radius: 4px;">Cetak PDF</button>
        <button onclick="window.close()" style="cursor:pointer; background: #dc3545; color: white; border: none; padding: 8px 15px; border-radius: 4px; margin-left: 5px;">Tutup</button>
    </div>

    <!-- KOP SURAT -->
    <div class="kop-surat">
        <div class="kop-logo">
            <!-- Ganti src dengan logo perusahaan Anda jika ada -->
            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/1/12/User_icon_2.svg/1024px-User_icon_2.svg.png" alt="Logo Perusahaan">
        </div>
        <div class="kop-text">
            <h2>PT. DATA TEKNOLOGI INDONESIA</h2>
            <p>Jalan Jenderal Sudirman No. 123, Kota Palembang, Sumatera Selatan</p>
            <p>Telp: (021) 555-0199 | Email: admin@perusahaan.com | Website: www.perusahaan.com</p>
        </div>
    </div>

    <!-- JUDUL LAPORAN -->
    <div style="text-align: center; margin-bottom: 20px;">
        <h3 style="text-decoration: underline; margin: 0;">LAPORAN DATA PEGAWAI</h3>
        <p style="margin: 5px 0;">Periode: <?php echo date("Y"); ?></p>
    </div>

    <!-- TABEL DATA -->
    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th>Nama Pegawai</th>
                <th>Jabatan</th>
                <th>Alamat Lengkap</th>
                <th>No. HP</th>
                <th>Tgl Masuk</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            // Ambil data
            $data = mysqli_query($koneksi, "SELECT * FROM pegawai ORDER BY nama ASC");
            
            if(mysqli_num_rows($data) > 0){
                while($d = mysqli_fetch_array($data)){
            ?>
            <tr>
                <td class="center"><?php echo $no++; ?></td>
                <td><?php echo $d['nama']; ?></td>
                <td class="center"><?php echo $d['jabatan']; ?></td>
                <td><?php echo $d['alamat']; ?></td>
                <td class="center"><?php echo $d['no_hp']; ?></td>
                <td class="center"><?php echo date('d-m-Y', strtotime($d['tgl_masuk'])); ?></td>
            </tr>
            <?php 
                }
            } else {
                echo "<tr><td colspan='6' class='center'>Tidak ada data pegawai.</td></tr>";
            }
            ?>
        </tbody>
    </table>

    <!-- TANDA TANGAN -->
    <div class="ttd-container">
        <div class="ttd-box"></div> <!-- Spasi Kosong Kiri -->
        <div class="ttd-box-right">
            <p>Jakarta, <?php echo date("d F Y"); ?></p>
            <p>Mengetahui,</p>
            <p style="margin-top: 10px;"><b>Kepala </b></p>
            <br><br><br>
            <p style="text-decoration: underline; font-weight: bold;"><?php echo $_SESSION['nama_lengkap']; ?></p>
            <p>NIP. 19850101 201001 1 001</p>
        </div>
    </div>

    <script>
        // Otomatis print saat dibuka
        window.print();
    </script>

</body>
</html>