<?php
require_once 'cek_session.php';
require_once '../config/koneksi.php';

if(isset($_POST['simpan'])) {
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $nama_perusahaan = mysqli_real_escape_string($koneksi, $_POST['nama_perusahaan']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $telepon = mysqli_real_escape_string($koneksi, $_POST['telepon']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $nama_pengelola = mysqli_real_escape_string($koneksi, $_POST['nama_pengelola']);
    $jabatan_pengelola = mysqli_real_escape_string($koneksi, $_POST['jabatan_pengelola']);
    
    // Buat folder uploads jika belum ada
    $upload_dir = '../uploads/';
    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }
    
    $logo_name = '';
    $ttd_name = '';
    
    // Ambil data lama untuk logo dan ttd
    if($id > 0) {
        $old_query = "SELECT logo, ttd FROM perusahaan WHERE id = $id";
        $old_result = mysqli_query($koneksi, $old_query);
        $old_data = mysqli_fetch_assoc($old_result);
        $logo_name = $old_data['logo'];
        $ttd_name = $old_data['ttd'];
    }
    
    // Upload Logo
    if(isset($_FILES['logo']) && $_FILES['logo']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['logo']['name'];
        $filetype = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if(in_array($filetype, $allowed) && $_FILES['logo']['size'] <= 2097152) { // 2MB
            // Hapus logo lama jika ada
            if($logo_name && file_exists($upload_dir . $logo_name)) {
                unlink($upload_dir . $logo_name);
            }
            
            $logo_name = 'logo_' . time() . '.' . $filetype;
            move_uploaded_file($_FILES['logo']['tmp_name'], $upload_dir . $logo_name);
        }
    }
    
    // Upload Tanda Tangan
    if(isset($_FILES['ttd']) && $_FILES['ttd']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['ttd']['name'];
        $filetype = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if(in_array($filetype, $allowed) && $_FILES['ttd']['size'] <= 2097152) { // 2MB
            // Hapus ttd lama jika ada
            if($ttd_name && file_exists($upload_dir . $ttd_name)) {
                unlink($upload_dir . $ttd_name);
            }
            
            $ttd_name = 'ttd_' . time() . '.' . $filetype;
            move_uploaded_file($_FILES['ttd']['tmp_name'], $upload_dir . $ttd_name);
        }
    }
    
    // Update atau Insert
    if($id > 0) {
        // Update
        $query = "UPDATE perusahaan SET 
                  nama_perusahaan = '$nama_perusahaan',
                  alamat = '$alamat',
                  telepon = '$telepon',
                  email = '$email',
                  nama_pengelola = '$nama_pengelola',
                  jabatan_pengelola = '$jabatan_pengelola',
                  logo = '$logo_name',
                  ttd = '$ttd_name'
                  WHERE id = $id";
    } else {
        // Insert
        $query = "INSERT INTO perusahaan (nama_perusahaan, alamat, telepon, email, nama_pengelola, jabatan_pengelola, logo, ttd) 
                  VALUES ('$nama_perusahaan', '$alamat', '$telepon', '$email', '$nama_pengelola', '$jabatan_pengelola', '$logo_name', '$ttd_name')";
    }
    
    if(mysqli_query($koneksi, $query)) {
        $_SESSION['success_message'] = "Data perusahaan berhasil disimpan!";
    } else {
        $_SESSION['error_message'] = "Error: " . mysqli_error($koneksi);
    }
    
    header("Location: index.php?page=perusahaan");
    exit;
}
?>