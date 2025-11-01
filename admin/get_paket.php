<?php
require_once 'cek_session.php';
require_once '../config/koneksi.php';

if(isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    
    $query = "SELECT * FROM paket_internet WHERE id = $id";
    $result = mysqli_query($koneksi, $query);
    
    if($row = mysqli_fetch_assoc($result)) {
        echo json_encode($row);
    } else {
        echo json_encode(['error' => 'Data tidak ditemukan']);
    }
}
?>