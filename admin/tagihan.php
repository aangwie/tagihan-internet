<?php
$page_title = "Data Tagihan";
include 'header.php';

// Ambil filter dari GET request
$filterBulan = isset($_GET['bulan']) ? $_GET['bulan'] : '';
$filterTahun = isset($_GET['tahun']) ? $_GET['tahun'] : '';
$filterStatus = isset($_GET['status']) ? $_GET['status'] : '';

// Build WHERE clause untuk query
$whereConditions = [];

if (!empty($filterBulan)) {
    $whereConditions[] = "MONTH(periode) = '$filterBulan'";
}

if (!empty($filterTahun)) {
    $whereConditions[] = "YEAR(periode) = '$filterTahun'";
}

if ($filterStatus === 'Lunas') {
    $whereConditions[] = "status_pembayaran = 1";
} elseif ($filterStatus === 'Belum Lunas') {
    $whereConditions[] = "status_pembayaran = 0";
}

$whereClause = '';
if (count($whereConditions) > 0) {
    $whereClause = 'WHERE ' . implode(' AND ', $whereConditions);
}
?>

<!-- Page Data Tagihan -->
<div class="row mb-3">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center">
            <h4><i class="bi bi-receipt"></i> Data Tagihan</h4>
            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#tambahTagihan">
                <i class="bi bi-plus-lg"></i> Tambah Tagihan
            </button>
        </div>
    </div>
</div>

<!-- Filter Bulan dan Tahun -->
<div class="card shadow mb-3">
    <div class="card-body">
        <form method="GET" action="index.php" id="formFilter">
            <input type="hidden" name="page" value="tagihan">
            <div class="row align-items-end">
                <div class="col-md-3">
                    <label class="form-label"><i class="bi bi-calendar"></i> Filter Bulan</label>
                    <select class="form-select" name="bulan" id="filterBulan">
                        <option value="">Semua Bulan</option>
                        <option value="01" <?php echo ($filterBulan == '01') ? 'selected' : ''; ?>>Januari</option>
                        <option value="02" <?php echo ($filterBulan == '02') ? 'selected' : ''; ?>>Februari</option>
                        <option value="03" <?php echo ($filterBulan == '03') ? 'selected' : ''; ?>>Maret</option>
                        <option value="04" <?php echo ($filterBulan == '04') ? 'selected' : ''; ?>>April</option>
                        <option value="05" <?php echo ($filterBulan == '05') ? 'selected' : ''; ?>>Mei</option>
                        <option value="06" <?php echo ($filterBulan == '06') ? 'selected' : ''; ?>>Juni</option>
                        <option value="07" <?php echo ($filterBulan == '07') ? 'selected' : ''; ?>>Juli</option>
                        <option value="08" <?php echo ($filterBulan == '08') ? 'selected' : ''; ?>>Agustus</option>
                        <option value="09" <?php echo ($filterBulan == '09') ? 'selected' : ''; ?>>September</option>
                        <option value="10" <?php echo ($filterBulan == '10') ? 'selected' : ''; ?>>Oktober</option>
                        <option value="11" <?php echo ($filterBulan == '11') ? 'selected' : ''; ?>>November</option>
                        <option value="12" <?php echo ($filterBulan == '12') ? 'selected' : ''; ?>>Desember</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label"><i class="bi bi-calendar-event"></i> Filter Tahun</label>
                    <select class="form-select" name="tahun" id="filterTahun">
                        <option value="">Semua Tahun</option>
                        <?php
                        $currentYear = date('Y');
                        for($i = $currentYear; $i >= $currentYear - 5; $i--) {
                            $selected = ($filterTahun == $i) ? 'selected' : '';
                            echo "<option value='$i' $selected>$i</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label"><i class="bi bi-check-circle"></i> Filter Status</label>
                    <select class="form-select" name="status" id="filterStatus">
                        <option value="">Semua Status</option>
                        <option value="Lunas" <?php echo ($filterStatus == 'Lunas') ? 'selected' : ''; ?>>Lunas</option>
                        <option value="Belum Lunas" <?php echo ($filterStatus == 'Belum Lunas') ? 'selected' : ''; ?>>Belum Lunas</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary w-100 mb-2" id="btnApplyFilter">
                        <i class="bi bi-funnel"></i> Terapkan Filter
                    </button>
                    <button type="button" class="btn btn-secondary w-100" id="btnResetFilter" onclick="resetFilter()">
                        <i class="bi bi-arrow-clockwise"></i> Reset Filter
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Tabel Data Tagihan -->
<div class="card shadow">
    <div class="card-body">
        <?php if (!empty($filterBulan) || !empty($filterTahun) || !empty($filterStatus)): ?>
            <div class="alert alert-info alert-dismissible fade show" role="alert">
                <i class="bi bi-info-circle"></i> 
                <strong>Filter Aktif:</strong>
                <?php 
                $filterInfo = [];
                if (!empty($filterBulan)) {
                    $bulanNames = [
                        '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
                        '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
                        '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
                    ];
                    $filterInfo[] = 'Bulan: ' . $bulanNames[$filterBulan];
                }
                if (!empty($filterTahun)) {
                    $filterInfo[] = 'Tahun: ' . $filterTahun;
                }
                if (!empty($filterStatus)) {
                    $filterInfo[] = 'Status: ' . $filterStatus;
                }
                echo implode(' | ', $filterInfo);
                ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <div class="table-responsive">
            <table id="tableTagihan" class="table table-hover table-striped" style="width:100%">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nomor Internet</th>
                        <th>Nama Pelanggan</th>
                        <th>Periode</th>
                        <th>Jumlah Tagihan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Query dengan filter
                    $query = "SELECT * FROM tagihan $whereClause ORDER BY periode DESC";
                    $result = mysqli_query($koneksi, $query);
                    $no = 1;

                    if(mysqli_num_rows($result) > 0) {
                        while($row = mysqli_fetch_assoc($result)) {
                            $status = $row['status_pembayaran'] ? 
                                '<span class="badge bg-success">Lunas</span>' : 
                                '<span class="badge bg-danger">Belum Lunas</span>';
                            
                            // Tombol toggle status
                            $statusButton = $row['status_pembayaran'] ? 
                                "<button class='btn btn-sm btn-outline-danger' onclick='toggleStatus({$row['id']}, 0, \"{$row['nama_pelanggan']}\")' title='Ubah ke Belum Lunas'>
                                    <i class='bi bi-x-circle'></i>
                                </button>" : 
                                "<button class='btn btn-sm btn-outline-success' onclick='toggleStatus({$row['id']}, 1, \"{$row['nama_pelanggan']}\")' title='Ubah ke Lunas'>
                                    <i class='bi bi-check-circle'></i>
                                </button>";
                            
                            echo "<tr>
                                <td>$no</td>
                                <td>{$row['nomor_internet']}</td>
                                <td>{$row['nama_pelanggan']}</td>
                                <td>" . date('F Y', strtotime($row['periode'])) . "</td>
                                <td>Rp " . number_format($row['jumlah_tagihan'], 0, ',', '.') . "</td>
                                <td>$status</td>
                                <td>
                                    $statusButton
                                    <button class='btn btn-sm btn-warning' onclick='editTagihan({$row['id']})'>
                                        <i class='bi bi-pencil'></i>
                                    </button>
                                    <button class='btn btn-sm btn-danger' onclick='hapusTagihan({$row['id']})'>
                                        <i class='bi bi-trash'></i>
                                    </button>
                                </td>
                            </tr>";
                            $no++;
                        }
                    } else {
                        echo "<tr><td colspan='7' class='text-center text-muted'>
                            <i class='bi bi-inbox' style='font-size: 3rem;'></i><br>
                            Tidak ada data tagihan yang sesuai dengan filter
                        </td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah Tagihan -->
<div class="modal fade" id="tambahTagihan" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Tagihan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="proses_tagihan.php" method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nomor Internet</label>
                        <select class="form-select" id="nomor_internet_select" name="nomor_internet" required>
                            <option value="">Pilih Nomor Internet</option>
                            <?php
                            $query = "SELECT * FROM pelanggan ORDER BY nama_pelanggan";
                            $result = mysqli_query($koneksi, $query);
                            while($row = mysqli_fetch_assoc($result)) {
                                echo "<option value='{$row['nomor_internet']}' data-nama='{$row['nama_pelanggan']}'>{$row['nomor_internet']} - {$row['nama_pelanggan']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Pelanggan</label>
                        <input type="text" class="form-control" id="nama_pelanggan_input" name="nama_pelanggan" readonly required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Periode</label>
                        <input type="month" class="form-control" name="periode" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jumlah Tagihan</label>
                        <input type="number" class="form-control" name="jumlah_tagihan" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status Pembayaran</label>
                        <select class="form-select" name="status_pembayaran">
                            <option value="0">Belum Lunas</option>
                            <option value="1">Lunas</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="tambah" class="btn btn-success">Tambah</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Fungsi Reset Filter (dipanggil dari onclick)
    function resetFilter() {
        console.log('Reset filter function called');
        window.location.href = 'index.php?page=tagihan';
    }

    // Fungsi Toggle Status Pembayaran
    function toggleStatus(id, newStatus, namaPelanggan) {
        const statusText = newStatus == 1 ? 'Lunas' : 'Belum Lunas';
        
        Swal.fire({
            title: 'Ubah Status Pembayaran?',
            html: `Apakah Anda yakin ingin mengubah status pembayaran<br><strong>${namaPelanggan}</strong><br>menjadi <strong>${statusText}</strong>?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: newStatus == 1 ? '#059669' : '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Ubah!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                // Kirim request untuk update status
                $.ajax({
                    url: 'proses_tagihan.php',
                    type: 'POST',
                    data: {
                        toggle_status: true,
                        id: id,
                        status: newStatus
                    },
                    dataType: 'json',
                    success: function(response) {
                        if(response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: response.message,
                                confirmButtonColor: '#059669'
                            }).then(() => {
                                // Reload halaman dengan filter yang sama
                                location.reload();
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal!',
                                text: response.message,
                                confirmButtonColor: '#dc3545'
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: 'Terjadi kesalahan: ' + error,
                            confirmButtonColor: '#dc3545'
                        });
                    }
                });
            }
        });
    }

    $(document).ready(function() {
        // Initialize DataTable
        $('#tableTagihan').DataTable({
            responsive: true,
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json',
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data per halaman",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                infoEmpty: "Menampilkan 0 sampai 0 dari 0 data",
                infoFiltered: "(difilter dari _MAX_ total data)",
                paginate: {
                    first: "Pertama",
                    last: "Terakhir",
                    next: "Selanjutnya",
                    previous: "Sebelumnya"
                },
                zeroRecords: "Tidak ada data yang ditemukan",
                emptyTable: "Tidak ada data tersedia"
            },
            pageLength: 10,
            lengthMenu: [[5, 10, 25, 50, -1], [5, 10, 25, 50, "Semua"]],
            order: [[3, 'desc']], // Sort by Periode column (descending)
            columnDefs: [
                { orderable: false, targets: -1 }
            ]
        });

        // Auto-submit saat dropdown berubah
        $('#filterBulan, #filterTahun, #filterStatus').on('change', function() {
            console.log('Filter changed, submitting form...');
            $('#formFilter').submit();
        });
    });
    
    // Auto fill nama pelanggan saat pilih nomor internet
    $('#nomor_internet_select').on('change', function() {
        var selectedOption = $(this).find('option:selected');
        var namaPelanggan = selectedOption.data('nama');
        $('#nama_pelanggan_input').val(namaPelanggan);
    });
</script>

<?php include 'footer.php'; ?>
