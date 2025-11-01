<?php
$page_title = "Generate Tagihan";
include 'header.php';
?>

<!-- Page Generate Tagihan -->
<div class="row mb-3">
    <div class="col-md-12">
        <h4><i class="bi bi-calendar-plus"></i> Generate Tagihan Bulanan</h4>
        <p class="text-muted">Generate tagihan otomatis untuk semua pelanggan berdasarkan bulan dan tahun yang dipilih</p>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-body">
                <h5 class="card-title">Form Generate Tagihan</h5>
                <form action="proses_generate.php" method="POST" id="formGenerate">
                    <div class="mb-3">
                        <label for="bulan" class="form-label">Bulan</label>
                        <select class="form-select" id="bulan" name="bulan" required>
                            <option value="">Pilih Bulan</option>
                            <option value="01">Januari</option>
                            <option value="02">Februari</option>
                            <option value="03">Maret</option>
                            <option value="04">April</option>
                            <option value="05">Mei</option>
                            <option value="06">Juni</option>
                            <option value="07">Juli</option>
                            <option value="08">Agustus</option>
                            <option value="09">September</option>
                            <option value="10">Oktober</option>
                            <option value="11">November</option>
                            <option value="12">Desember</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="tahun" class="form-label">Tahun</label>
                        <select class="form-select" id="tahun" name="tahun" required>
                            <option value="">Pilih Tahun</option>
                            <?php
                            $tahun_sekarang = date('Y');
                            for($i = $tahun_sekarang - 1; $i <= $tahun_sekarang + 1; $i++) {
                                $selected = ($i == $tahun_sekarang) ? 'selected' : '';
                                echo "<option value='$i' $selected>$i</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i> 
                        <strong>Info:</strong> Tagihan akan digenerate untuk semua pelanggan aktif berdasarkan paket yang mereka gunakan.
                    </div>
                    <button type="submit" class="btn btn-success w-100">
                        <i class="bi bi-calendar-check"></i> Generate Tagihan
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-body">
                <h5 class="card-title">Informasi Generate</h5>
                <div class="alert alert-warning">
                    <i class="bi bi-exclamation-triangle"></i> <strong>Perhatian!</strong>
                    <ul class="mt-2 mb-0">
                        <li>Generate tagihan akan membuat tagihan baru untuk SEMUA pelanggan</li>
                        <li>Pastikan periode bulan/tahun belum pernah digenerate sebelumnya</li>
                        <li>Jumlah tagihan diambil dari harga paket yang digunakan pelanggan</li>
                        <li>Status pembayaran default: Belum Lunas</li>
                    </ul>
                </div>
                
                <h6 class="mt-4">Statistik Pelanggan</h6>
                <?php
                $query_stat = "SELECT 
                                COUNT(*) as total_pelanggan,
                                SUM(pk.harga) as total_potensi
                               FROM pelanggan p
                               LEFT JOIN paket_internet pk ON p.paket_id = pk.id";
                $result_stat = mysqli_query($koneksi, $query_stat);
                $stat = mysqli_fetch_assoc($result_stat);
                ?>
                <table class="table table-sm">
                    <tr>
                        <td>Total Pelanggan</td>
                        <td><strong><?php echo $stat['total_pelanggan']; ?> pelanggan</strong></td>
                    </tr>
                    <tr>
                        <td>Potensi Pendapatan</td>
                        <td><strong>Rp <?php echo number_format($stat['total_potensi'], 0, ',', '.'); ?></strong></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Riwayat Generate -->
<div class="row mt-4">
    <div class="col-md-12">
        <div class="card shadow">
            <div class="card-body">
                <h5 class="card-title">Riwayat Generate Tagihan</h5>
                <div class="table-responsive">
                    <table id="tableRiwayat" class="table table-hover table-striped" style="width:100%">
                        <thead>
                            <tr>
                                <th>Periode</th>
                                <th>Jumlah Tagihan</th>
                                <th>Total Nominal</th>
                                <th>Sudah Bayar</th>
                                <th>Belum Bayar</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $query_riwayat = "SELECT 
                                                DATE_FORMAT(periode, '%Y-%m') as periode_group,
                                                DATE_FORMAT(periode, '%M %Y') as periode_text,
                                                COUNT(*) as jumlah,
                                                SUM(jumlah_tagihan) as total_nominal,
                                                SUM(CASE WHEN status_pembayaran = 1 THEN 1 ELSE 0 END) as sudah_bayar,
                                                SUM(CASE WHEN status_pembayaran = 0 THEN 1 ELSE 0 END) as belum_bayar
                                              FROM tagihan 
                                              GROUP BY periode_group 
                                              ORDER BY periode_group DESC";
                            $result_riwayat = mysqli_query($koneksi, $query_riwayat);
                            
                            while($row = mysqli_fetch_assoc($result_riwayat)) {
                                echo "<tr>
                                    <td>{$row['periode_text']}</td>
                                    <td>{$row['jumlah']} tagihan</td>
                                    <td>Rp " . number_format($row['total_nominal'], 0, ',', '.') . "</td>
                                    <td><span class='badge bg-success'>{$row['sudah_bayar']}</span></td>
                                    <td><span class='badge bg-danger'>{$row['belum_bayar']}</span></td>
                                    <td>
                                        <a href='index.php?page=tagihan&periode={$row['periode_group']}' class='btn btn-sm btn-info'>
                                            <i class='bi bi-eye'></i> Lihat
                                        </a>
                                    </td>
                                </tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        var dataTableConfig = {
            responsive: true,
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json'
            },
            pageLength: 10,
            order: [[0, 'desc']]
        };
        
        $('#tableRiwayat').DataTable(dataTableConfig);
    });
</script>

<?php include 'footer.php'; ?>
