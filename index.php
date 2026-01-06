<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Administrator</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body class="bg-login">

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="card card-login">
                    <div class="login-header">
                        <i class="bi bi-person-circle" style="font-size: 3rem;"></i>
                        <h4 class="mt-2">Administrator</h4>
                        <small>Silakan login untuk masuk</small>
                    </div>
                    <div class="card-body p-4">
                        
                        <!-- Notifikasi -->
                        <?php 
                        if(isset($_GET['pesan'])){
                            if($_GET['pesan'] == "gagal"){
                                echo "<div class='alert alert-danger py-2 text-center'>Login Gagal!</div>";
                            } else if($_GET['pesan'] == "logout"){
                                echo "<div class='alert alert-success py-2 text-center'>Berhasil Logout.</div>";
                            } else if($_GET['pesan'] == "belum_login"){
                                echo "<div class='alert alert-warning py-2 text-center'>Anda harus login dulu.</div>";
                            }
                        }
                        ?>

                        <form action="login_proses.php" method="POST">
                            <div class="mb-3">
                                <label class="form-label text-muted">Username</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                                    <input type="text" name="username" class="form-control" placeholder="Masukkan username" required autofocus>
                                </div>
                            </div>
                            <div class="mb-4">
                                <label class="form-label text-muted">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                    <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary-custom w-100 py-2">MASUK SEKARANG</button>
                        </form>
                    </div>
                </div>
                <div class="text-center mt-3 text-white-50">
                    <small>&copy; 2026 Sistem Informasi Pegawai</small>
                </div>
            </div>
        </div>
    </div>

</body>
</html>