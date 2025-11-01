<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <title>Sistem Tagihan Internet</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- Custom CSS -->
    <link href="assets/css/style.css?v=<?php echo time(); ?>" rel="stylesheet">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #059669;">
        <div class="container">
            <a class="navbar-brand" href="#">Tagihan Internet</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="info.php">Info</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="admin/login.php">Login Admin</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-body">
                        <h3 class="text-center mb-4">Cek Tagihan Internet</h3>
                        <form id="cekTagihan" method="POST">
                            <div class="mb-3">
                                <label for="nomorInternet" class="form-label">Nomor Internet</label>
                                <input type="text" class="form-control" id="nomorInternet" name="nomorInternet" required>
                            </div>
                            <button type="submit" class="btn btn-success w-100" style="background-color: #059669;">
                                Cek Tagihan
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Hasil Pencarian -->
                <div id="hasilPencarian" class="mt-4" style="display: none;">
                    <div class="card shadow">
                        <div class="card-body">
                            <h5 class="card-title">Hasil Pencarian</h5>
                            <div id="detailTagihan"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS dan dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Custom JS with version to prevent cache -->
    <script src="assets/js/script.js?v=<?php echo time(); ?>"></script>
</body>
</html>