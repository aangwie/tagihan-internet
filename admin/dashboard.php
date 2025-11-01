<?php
$page_title = "Dashboard";
include 'header.php';
?>

<h4 class="mb-4"><i class="bi bi-house-door"></i> Dashboard</h4>

<!-- Statistik Cards -->
<div class="row mb-4">
    <?php
    // Hitung penghasilan bulan ini
    $bulan_ini = date('Y-m-01');
    $query_penghasilan = "SELECT SUM(jumlah_tagihan) as total FROM tagihan 
                         WHERE status_pembayaran = 1 AND periode = '$bulan_ini'";
    $result_penghasilan = mysqli_query($koneksi, $query_penghasilan);
    $penghasilan = mysqli_fetch_assoc($result_penghasilan)['total'] ?? 0;
    
    // Hitung jumlah paket
    $query_paket = "SELECT COUNT(*) as total FROM paket_internet";
    $result_paket = mysqli_query($koneksi, $query_paket);
    $jumlah_paket = mysqli_fetch_assoc($result_paket)['total'];
    
    // Hitung jumlah pelanggan
    $query_pelanggan = "SELECT COUNT(*) as total FROM pelanggan";
    $result_pelanggan = mysqli_query($koneksi, $query_pelanggan);
    $jumlah_pelanggan = mysqli_fetch_assoc($result_pelanggan)['total'];
    
    // Hitung pelanggan belum bayar bulan ini
    $query_belum_bayar = "SELECT COUNT(*) as total FROM tagihan 
                         WHERE status_pembayaran = 0 AND periode = '$bulan_ini'";
    $result_belum_bayar = mysqli_query($koneksi, $query_belum_bayar);
    $belum_bayar = mysqli_fetch_assoc($result_belum_bayar)['total'];
    ?>
    
    <div class="col-md-3 mb-3">
        <div class="card shadow">
            <div class="card-body">
                <h6 class="text-muted">Penghasilan Bulan Ini</h6>
                <h3 class="text-success">Rp <?php echo number_format($penghasilan, 0, ',', '.'); ?></h3>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card shadow">
            <div class="card-body">
                <h6 class="text-muted">Jumlah Paket Internet</h6>
                <h3 class="text-primary"><?php echo $jumlah_paket; ?> Paket</h3>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card shadow">
            <div class="card-body">
                <h6 class="text-muted">Total Pelanggan</h6>
                <h3 class="text-info"><?php echo $jumlah_pelanggan; ?> Pelanggan</h3>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card shadow">
            <div class="card-body">
                <h6 class="text-muted">Belum Bayar Bulan Ini</h6>
                <h3 class="text-danger"><?php echo $belum_bayar; ?> Pelanggan</h3>
            </div>
        </div>
    </div>
</div>

<!-- Grafik Penghasilan -->
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card shadow">
            <div class="card-body">
                <h5 class="card-title">Grafik Penghasilan 6 Bulan Terakhir</h5>
                <canvas id="grafikPenghasilan" style="max-height: 400px;"></canvas>
            </div>
        </div>
    </div>
</div>

<script>
    // Grafik Penghasilan
    <?php
    // Ambil data penghasilan 6 bulan terakhir
    $bulan_labels = [];
    $penghasilan_data = [];
    
    for($i = 5; $i >= 0; $i--) {
        $bulan = date('Y-m-01', strtotime("-$i months"));
        $bulan_label = date('M Y', strtotime($bulan));
        
        $query_grafik = "SELECT SUM(jumlah_tagihan) as total FROM tagihan 
                        WHERE status_pembayaran = 1 AND periode = '$bulan'";
        $result_grafik = mysqli_query($koneksi, $query_grafik);
        $data_grafik = mysqli_fetch_assoc($result_grafik);
        
        $bulan_labels[] = $bulan_label;
        $penghasilan_data[] = $data_grafik['total'] ?? 0;
    }
    ?>
    
    // Delay Chart initialization until all scripts (Chart.js) have loaded
    window.addEventListener('load', function() {
        try {
            console.log('Initializing grafikPenghasilan...');
            const canvas = document.getElementById('grafikPenghasilan');
            if (!canvas) {
                console.error('Canvas #grafikPenghasilan not found');
                return;
            }

            const ctx = canvas.getContext('2d');
            // eslint-disable-next-line no-undef
            const grafikPenghasilan = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: <?php echo json_encode($bulan_labels); ?>,
                    datasets: [{
                        label: 'Penghasilan (Rp)',
                        data: <?php echo json_encode($penghasilan_data); ?>,
                        borderColor: '#059669',
                        backgroundColor: 'rgba(5, 150, 105, 0.1)',
                        tension: 0.4,
                        fill: true
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top'
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return 'Rp ' + value.toLocaleString('id-ID');
                                }
                            }
                        }
                    }
                }
            });
            console.log('grafikPenghasilan initialized');
        } catch (err) {
            console.error('Error initializing grafikPenghasilan:', err);
        }
    });
</script>

<?php include 'footer.php'; ?>
