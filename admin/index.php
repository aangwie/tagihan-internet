<?php
// Router sederhana untuk sistem admin
$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';

// Daftar halaman yang diizinkan
$allowed_pages = ['dashboard', 'tagihan', 'generate', 'pelanggan', 'paket', 'perusahaan', 'whatsapp'];

// Validasi halaman
if (in_array($page, $allowed_pages)) {
    $file = $page . '.php';
    if (file_exists($file)) {
        include $file;
    } else {
        // Jika file tidak ada, redirect ke dashboard
        header('Location: index.php');
        exit;
    }
} else {
    // Halaman tidak valid, redirect ke dashboard
    header('Location: index.php');
    exit;
}
?>
