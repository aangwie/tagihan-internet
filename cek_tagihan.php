<?php
require_once 'config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nomorInternet = mysqli_real_escape_string($koneksi, $_POST['nomorInternet']);
    
    $query = "SELECT * FROM tagihan WHERE nomor_internet = '$nomorInternet' ORDER BY periode DESC LIMIT 1";
    $result = mysqli_query($koneksi, $query);
    
    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        
        // Convert status_pembayaran to integer for consistency
        $status_pembayaran = intval($row['status_pembayaran']);
        
        $response = array(
            'id' => intval($row['id']),
            'nomor_internet' => $row['nomor_internet'],
            'nama_pelanggan' => $row['nama_pelanggan'],
            'status' => $status_pembayaran == 1 ? 'Lunas' : 'Belum Lunas',
            'status_pembayaran' => $status_pembayaran,
            'periode' => $row['periode'],
            'jumlah_tagihan' => number_format($row['jumlah_tagihan'], 0, ',', '.'),
            'jumlah_tagihan_raw' => floatval($row['jumlah_tagihan'])
        );
        
        echo json_encode($response);
    } else {
        echo json_encode(array('error' => 'Data tidak ditemukan'));
    }
}
?>