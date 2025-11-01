<?php
require_once 'cek_session.php';
require_once '../config/koneksi.php';

// Proses Tambah Tagihan
if(isset($_POST['tambah'])) {
    $nomor_internet = mysqli_real_escape_string($koneksi, $_POST['nomor_internet']);
    $nama_pelanggan = mysqli_real_escape_string($koneksi, $_POST['nama_pelanggan']);
    $periode = $_POST['periode'] . '-01';  // Menambahkan tanggal 01 untuk format DATE
    $jumlah_tagihan = $_POST['jumlah_tagihan'];
    $status_pembayaran = $_POST['status_pembayaran'];
    
    $query = "INSERT INTO tagihan (nomor_internet, nama_pelanggan, periode, jumlah_tagihan, status_pembayaran) 
              VALUES ('$nomor_internet', '$nama_pelanggan', '$periode', $jumlah_tagihan, $status_pembayaran)";
    
    if(mysqli_query($koneksi, $query)) {
        $_SESSION['success_message'] = 'Data tagihan berhasil ditambahkan!';
        header("Location: index.php?page=tagihan");
    } else {
        $_SESSION['error_message'] = 'Gagal menambahkan data: ' . mysqli_error($koneksi);
        header("Location: index.php?page=tagihan");
    }
}

// Proses Hapus Tagihan
if(isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    
    $query = "DELETE FROM tagihan WHERE id = $id";
    
    if(mysqli_query($koneksi, $query)) {
        $_SESSION['success_message'] = 'Data tagihan berhasil dihapus!';
        header("Location: index.php?page=tagihan");
    } else {
        $_SESSION['error_message'] = 'Gagal menghapus data: ' . mysqli_error($koneksi);
        header("Location: index.php?page=tagihan");
    }
}

// Proses Update Tagihan
if(isset($_POST['update'])) {
    $id = (int)$_POST['id'];
    $nomor_internet = mysqli_real_escape_string($koneksi, $_POST['nomor_internet']);
    $nama_pelanggan = mysqli_real_escape_string($koneksi, $_POST['nama_pelanggan']);
    $periode = $_POST['periode'] . '-01';
    $jumlah_tagihan = $_POST['jumlah_tagihan'];
    $status_pembayaran = $_POST['status_pembayaran'];
    
    $query = "UPDATE tagihan SET 
              nomor_internet = '$nomor_internet',
              nama_pelanggan = '$nama_pelanggan',
              periode = '$periode',
              jumlah_tagihan = $jumlah_tagihan,
              status_pembayaran = $status_pembayaran
              WHERE id = $id";
    
    if(mysqli_query($koneksi, $query)) {
        $_SESSION['success_message'] = 'Data tagihan berhasil diupdate!';
        header("Location: index.php?page=tagihan");
    } else {
        $_SESSION['error_message'] = 'Gagal mengupdate data: ' . mysqli_error($koneksi);
        header("Location: index.php?page=tagihan");
    }
}

// Proses Toggle Status Pembayaran (AJAX)
if(isset($_POST['toggle_status'])) {
    header('Content-Type: application/json');
    
    $id = (int)$_POST['id'];
    $status = (int)$_POST['status'];
    
    // Validasi status (hanya 0 atau 1)
    if($status !== 0 && $status !== 1) {
        echo json_encode([
            'success' => false,
            'message' => 'Status tidak valid!'
        ]);
        exit;
    }
    
    $query = "UPDATE tagihan SET status_pembayaran = $status WHERE id = $id";
    
    if(mysqli_query($koneksi, $query)) {
        $statusText = $status == 1 ? 'Lunas' : 'Belum Lunas';
        echo json_encode([
            'success' => true,
            'message' => "Status pembayaran berhasil diubah menjadi $statusText!"
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Gagal mengubah status: ' . mysqli_error($koneksi)
        ]);
    }
    exit;
}
?>