<?php
require_once 'cek_session.php';
require_once '../config/koneksi.php';

// Proses Tambah Paket
if(isset($_POST['tambah'])) {
    $nama_paket = mysqli_real_escape_string($koneksi, $_POST['nama_paket']);
    $kecepatan_bandwidth = mysqli_real_escape_string($koneksi, $_POST['kecepatan_bandwidth']);
    $harga = $_POST['harga'];
    $keterangan = mysqli_real_escape_string($koneksi, $_POST['keterangan']);
    
    $query = "INSERT INTO paket_internet (nama_paket, kecepatan_bandwidth, harga, keterangan) 
              VALUES ('$nama_paket', '$kecepatan_bandwidth', $harga, '$keterangan')";
    
    if(mysqli_query($koneksi, $query)) {
        header("Location: index.php?page=paket");
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}

// Proses Hapus Paket
if(isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    
    $query = "DELETE FROM paket_internet WHERE id = $id";
    
    if(mysqli_query($koneksi, $query)) {
        header("Location: index.php?page=paket");
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}

// Proses Update Paket
if(isset($_POST['update'])) {
    $id = (int)$_POST['id'];
    $nama_paket = mysqli_real_escape_string($koneksi, $_POST['nama_paket']);
    $kecepatan_bandwidth = mysqli_real_escape_string($koneksi, $_POST['kecepatan_bandwidth']);
    $harga = $_POST['harga'];
    $keterangan = mysqli_real_escape_string($koneksi, $_POST['keterangan']);
    
    $query = "UPDATE paket_internet SET 
              nama_paket = '$nama_paket',
              kecepatan_bandwidth = '$kecepatan_bandwidth',
              harga = $harga,
              keterangan = '$keterangan'
              WHERE id = $id";
    
    if(mysqli_query($koneksi, $query)) {
        header("Location: index.php?page=paket");
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}
?>