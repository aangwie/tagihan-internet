<?php
require_once 'cek_session.php';
require_once '../config/koneksi.php';

if(isset($_POST['bulan']) && isset($_POST['tahun'])) {
    $bulan = $_POST['bulan'];
    $tahun = $_POST['tahun'];
    $periode = "$tahun-$bulan-01";
    
    // Cek apakah periode sudah pernah digenerate
    $check_query = "SELECT COUNT(*) as total FROM tagihan WHERE periode = '$periode'";
    $check_result = mysqli_query($koneksi, $check_query);
    $check = mysqli_fetch_assoc($check_result);
    
    if($check['total'] > 0) {
        $_SESSION['error_message'] = "Tagihan untuk periode " . date('F Y', strtotime($periode)) . " sudah pernah digenerate!";
        header("Location: index.php?page=generate");
        exit;
    }
    
    // Ambil semua pelanggan
    $query = "SELECT p.*, pk.harga 
              FROM pelanggan p 
              LEFT JOIN paket_internet pk ON p.paket_id = pk.id 
              WHERE p.paket_id IS NOT NULL";
    $result = mysqli_query($koneksi, $query);
    
    $total_generated = 0;
    $errors = [];
    
    while($row = mysqli_fetch_assoc($result)) {
        $nomor_internet = $row['nomor_internet'];
        $nama_pelanggan = $row['nama_pelanggan'];
        $jumlah_tagihan = $row['harga'];
        
        $insert_query = "INSERT INTO tagihan (nomor_internet, nama_pelanggan, periode, jumlah_tagihan, status_pembayaran) 
                        VALUES ('$nomor_internet', '$nama_pelanggan', '$periode', $jumlah_tagihan, 0)";
        
        if(mysqli_query($koneksi, $insert_query)) {
            $total_generated++;
        } else {
            $errors[] = "Error untuk $nama_pelanggan: " . mysqli_error($koneksi);
        }
    }
    
    if(empty($errors)) {
        $_SESSION['success_message'] = "Berhasil generate $total_generated tagihan untuk periode " . date('F Y', strtotime($periode));
    } else {
        $_SESSION['error_message'] = "Generate selesai dengan beberapa error. Total berhasil: $total_generated";
    }
    
    header("Location: index.php?page=generate");
    exit;
}
?>