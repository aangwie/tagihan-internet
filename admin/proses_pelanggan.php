<?php
require_once 'cek_session.php';
require_once '../config/koneksi.php';

// Proses Tambah Pelanggan
if(isset($_POST['tambah'])) {
    $nomor_internet = mysqli_real_escape_string($koneksi, $_POST['nomor_internet']);
    $nama_pelanggan = mysqli_real_escape_string($koneksi, $_POST['nama_pelanggan']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $nomor_hp = mysqli_real_escape_string($koneksi, $_POST['nomor_hp']);
    $paket_id = (int)$_POST['paket_id'];
    
    $query = "INSERT INTO pelanggan (nomor_internet, nama_pelanggan, alamat, nomor_hp, paket_id) 
              VALUES ('$nomor_internet', '$nama_pelanggan', '$alamat', '$nomor_hp', $paket_id)";
    
    if(mysqli_query($koneksi, $query)) {
        header("Location: index.php?page=pelanggan");
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}

// Proses Hapus Pelanggan
if(isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    
    $query = "DELETE FROM pelanggan WHERE id = $id";
    
    if(mysqli_query($koneksi, $query)) {
        header("Location: index.php?page=pelanggan");
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}

// Proses Update Pelanggan
if(isset($_POST['update'])) {
    $id = (int)$_POST['id'];
    $nomor_internet = mysqli_real_escape_string($koneksi, $_POST['nomor_internet']);
    $nama_pelanggan = mysqli_real_escape_string($koneksi, $_POST['nama_pelanggan']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $nomor_hp = mysqli_real_escape_string($koneksi, $_POST['nomor_hp']);
    $paket_id = (int)$_POST['paket_id'];
    
    $query = "UPDATE pelanggan SET 
              nomor_internet = '$nomor_internet',
              nama_pelanggan = '$nama_pelanggan',
              alamat = '$alamat',
              nomor_hp = '$nomor_hp',
              paket_id = $paket_id
              WHERE id = $id";
    
    if(mysqli_query($koneksi, $query)) {
        header("Location: index.php?page=pelanggan");
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}
?>