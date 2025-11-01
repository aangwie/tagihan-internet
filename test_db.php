<?php
require_once 'config/koneksi.php';
$result = mysqli_query($koneksi, 'SELECT id FROM tagihan WHERE status_pembayaran = 1 LIMIT 1');
if ($row = mysqli_fetch_assoc($result)) {
    echo 'ID: ' . $row['id'];
} else {
    echo 'No paid bills found';
}
?>