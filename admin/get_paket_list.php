<?php
require_once 'cek_session.php';
require_once '../config/koneksi.php';

$query = "SELECT id, nama_paket, kecepatan_bandwidth FROM paket_internet ORDER BY nama_paket ASC";
$result = mysqli_query($koneksi, $query);

$paketList = array();
while($row = mysqli_fetch_assoc($result)) {
    $paketList[] = $row;
}

echo json_encode($paketList);
?>