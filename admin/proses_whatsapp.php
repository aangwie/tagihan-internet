<?php
session_start();
require_once '../config/koneksi.php';

// Cek session untuk AJAX request (return JSON jika belum login)
if (!isset($_SESSION['admin_login'])) {
    // Jika request AJAX (ada parameter action), return JSON
    if (isset($_POST['action'])) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Silakan login terlebih dahulu!']);
        exit();
    }
    // Jika bukan AJAX, redirect ke login
    header("Location: login.php");
    exit();
}

// SAVE CONFIG - Simpan/Update Konfigurasi
if (isset($_POST['simpan'])) {
    $api_url = mysqli_real_escape_string($koneksi, trim($_POST['api_url'] ?? ''));
    $api_key = mysqli_real_escape_string($koneksi, trim($_POST['api_key'] ?? ''));
    $nomor_pengirim = mysqli_real_escape_string($koneksi, trim($_POST['nomor_pengirim'] ?? ''));
    $status = isset($_POST['status']) ? intval($_POST['status']) : 0;
    
    if (empty($api_url) || empty($api_key) || empty($nomor_pengirim)) {
        $_SESSION['flash_message'] = 'Semua field harus diisi!';
        $_SESSION['flash_type'] = 'error';
        header("Location: index.php?page=whatsapp");
        exit();
    }
    
    // Cek apakah sudah ada konfigurasi
    $check = mysqli_query($koneksi, "SELECT id FROM whatsapp_config LIMIT 1");
    $existing = mysqli_fetch_assoc($check);
    
    if ($existing) {
        // Update existing
        $query = "UPDATE whatsapp_config SET 
                  api_url = '$api_url', 
                  api_key = '$api_key', 
                  nomor_pengirim = '$nomor_pengirim', 
                  status = $status, 
                  updated_at = NOW() 
                  WHERE id = " . $existing['id'];
    } else {
        // Insert new
        $query = "INSERT INTO whatsapp_config (api_url, api_key, nomor_pengirim, status, created_at, updated_at) 
                  VALUES ('$api_url', '$api_key', '$nomor_pengirim', $status, NOW(), NOW())";
    }
    
    if (mysqli_query($koneksi, $query)) {
        $_SESSION['flash_message'] = 'Konfigurasi WhatsApp Gateway berhasil disimpan!';
        $_SESSION['flash_type'] = 'success';
    } else {
        $_SESSION['flash_message'] = 'Gagal menyimpan konfigurasi: ' . mysqli_error($koneksi);
        $_SESSION['flash_type'] = 'error';
    }
    
    header("Location: index.php?page=whatsapp");
    exit();
}

// TEST SEND - Kirim Pesan Test
if (isset($_POST['action']) && $_POST['action'] == 'test_send') {
    header('Content-Type: application/json');
    
    $nomor_tujuan = trim($_POST['nomor_tujuan'] ?? '');
    $pesan = trim($_POST['pesan'] ?? '');
    
    if (empty($nomor_tujuan) || empty($pesan)) {
        echo json_encode(['success' => false, 'message' => 'Nomor tujuan dan pesan harus diisi!']);
        exit();
    }
    
    // Ambil konfigurasi WhatsApp
    $config_query = "SELECT * FROM whatsapp_config WHERE status = 1 LIMIT 1";
    $config_result = mysqli_query($koneksi, $config_query);
    
    if (mysqli_num_rows($config_result) == 0) {
        echo json_encode(['success' => false, 'message' => 'Konfigurasi WhatsApp tidak ditemukan atau sedang nonaktif!']);
        exit();
    }
    
    $config = mysqli_fetch_assoc($config_result);
    
    // Kirim ke WhatsApp API dengan metode POST dan content-type: application/json
    $api_url = $config['api_url'];
    
    // Data yang akan dikirim dalam format JSON (sesuai yang berhasil di proyek lain)
    $post_data = [
        'api_key' => $config['api_key'],
        'sender' => $config['nomor_pengirim'],
        'number' => $nomor_tujuan,
        'message' => $pesan
    ];
    
    // Setup cURL dengan JSON
    $ch = curl_init($api_url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($post_data));
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json'
    ]);
    
    // Eksekusi request
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curl_error = curl_error($ch);
    curl_close($ch);
    
    // Proses response
    if ($response === false) {
        $status = 'failed';
        $result = [
            'success' => false, 
            'message' => 'Gagal terhubung ke API: ' . $curl_error,
            'http_code' => 0
        ];
    } else {
        $response_data = json_decode($response, true);
        
        if ($http_code == 200 || $http_code == 201) {
            $status = 'success';
            $result = [
                'success' => true, 
                'message' => 'Pesan berhasil dikirim!', 
                'http_code' => $http_code,
                'response' => $response_data
            ];
        } else {
            $status = 'failed';
            $result = [
                'success' => false, 
                'message' => 'Gagal mengirim pesan. HTTP Code: ' . $http_code, 
                'http_code' => $http_code,
                'response' => $response_data
            ];
        }
    }
    
    // Log ke database
    $nomor_tujuan_esc = mysqli_real_escape_string($koneksi, $nomor_tujuan);
    $pesan_esc = mysqli_real_escape_string($koneksi, $pesan);
    $response_json = mysqli_real_escape_string($koneksi, json_encode($result));
    
    $log_query = "INSERT INTO whatsapp_log (nomor_tujuan, pesan, status, response, created_at) 
                  VALUES ('$nomor_tujuan_esc', '$pesan_esc', '$status', '$response_json', NOW())";
    mysqli_query($koneksi, $log_query);
    
    echo json_encode($result);
    exit();
}

// SEND BULK - Kirim Tagihan Massal
if (isset($_POST['action']) && $_POST['action'] == 'send_bulk') {
    header('Content-Type: application/json');
    
    $bulan = $_POST['bulan'] ?? '';
    $tahun = $_POST['tahun'] ?? '';
    
    if (empty($bulan) || empty($tahun)) {
        echo json_encode(['success' => false, 'message' => 'Bulan dan tahun harus dipilih!']);
        exit();
    }
    
    // Ambil konfigurasi WhatsApp
    $config_query = "SELECT * FROM whatsapp_config WHERE status = 1 LIMIT 1";
    $config_result = mysqli_query($koneksi, $config_query);
    
    if (mysqli_num_rows($config_result) == 0) {
        echo json_encode(['success' => false, 'message' => 'Konfigurasi WhatsApp tidak ditemukan atau sedang nonaktif!']);
        exit();
    }
    
    $config = mysqli_fetch_assoc($config_result);
    
    // Ambil data tagihan yang belum lunas untuk bulan/tahun tertentu
    $periode = $tahun . '-' . $bulan . '-01';
    $query_tagihan = "SELECT t.*, p.no_hp 
                      FROM tagihan t
                      LEFT JOIN pelanggan p ON t.nomor_internet = p.nomor_internet
                      WHERE t.status_pembayaran = 0 
                      AND t.periode = '$periode'
                      AND p.no_hp IS NOT NULL 
                      AND p.no_hp != ''";
    
    $result_tagihan = mysqli_query($koneksi, $query_tagihan);
    
    if (mysqli_num_rows($result_tagihan) == 0) {
        echo json_encode(['success' => false, 'message' => 'Tidak ada tagihan yang perlu dikirim untuk periode ini!']);
        exit();
    }
    
    $success_count = 0;
    $failed_count = 0;
    $errors = [];
    
    while ($tagihan = mysqli_fetch_assoc($result_tagihan)) {
        // Format pesan
        $periode_text = date('F Y', strtotime($tagihan['periode']));
        $jumlah = number_format($tagihan['jumlah_tagihan'], 0, ',', '.');
        
        $pesan = "Yth. {$tagihan['nama_pelanggan']}\n\n";
        $pesan .= "Tagihan Internet bulan {$periode_text}\n";
        $pesan .= "Nomor: {$tagihan['nomor_internet']}\n";
        $pesan .= "Jumlah: Rp {$jumlah}\n\n";
        $pesan .= "Mohon segera melakukan pembayaran.\n";
        $pesan .= "Terima kasih.";
        
        // Data untuk API dalam format JSON
        $post_data = [
            'api_key' => $config['api_key'],
            'sender' => $config['nomor_pengirim'],
            'number' => $tagihan['no_hp'],
            'message' => $pesan
        ];
        
        // Setup cURL dengan JSON
        $ch = curl_init($config['api_url']);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($post_data));
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json'
        ]);
        
        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($response !== false && ($http_code == 200 || $http_code == 201)) {
            $success_count++;
            $log_status = 'success';
        } else {
            $failed_count++;
            $log_status = 'failed';
            $errors[] = "Gagal kirim ke {$tagihan['nama_pelanggan']} ({$tagihan['no_hp']})";
        }
        
        // Log ke database
        $nomor_esc = mysqli_real_escape_string($koneksi, $tagihan['no_hp']);
        $pesan_esc = mysqli_real_escape_string($koneksi, $pesan);
        $response_esc = mysqli_real_escape_string($koneksi, $response);
        
        $log_query = "INSERT INTO whatsapp_log (nomor_tujuan, pesan, status, response, created_at) 
                      VALUES ('$nomor_esc', '$pesan_esc', '$log_status', '$response_esc', NOW())";
        mysqli_query($koneksi, $log_query);
        
        // Delay 1 detik antar pengiriman untuk menghindari spam
        sleep(1);
    }
    
    echo json_encode([
        'success' => true,
        'message' => "Pengiriman selesai! Sukses: $success_count, Gagal: $failed_count",
        'success_count' => $success_count,
        'failed_count' => $failed_count,
        'errors' => $errors
    ]);
    exit();
}

// Invalid action
header('Content-Type: application/json');
echo json_encode(['success' => false, 'message' => 'Action tidak valid!']);
exit();
?>
