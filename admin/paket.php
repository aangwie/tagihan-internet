<?php
$page_title = "Paket Internet";
include 'header.php';
?>

<!-- Page Paket Internet -->
<div class="row mb-3">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center">
            <h4><i class="bi bi-wifi"></i> Paket Internet</h4>
            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#tambahPaket">
                <i class="bi bi-plus-lg"></i> Tambah Paket
            </button>
        </div>
    </div>
</div>

<div class="card shadow">
    <div class="card-body">
        <div class="table-responsive">
            <table id="tablePaket" class="table table-hover table-striped" style="width:100%">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Paket</th>
                        <th>Kecepatan Bandwidth</th>
                        <th>Harga</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = "SELECT * FROM paket_internet ORDER BY harga ASC";
                    $result = mysqli_query($koneksi, $query);
                    $no = 1;

                    while($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>
                            <td>$no</td>
                            <td>{$row['nama_paket']}</td>
                            <td>{$row['kecepatan_bandwidth']}</td>
                            <td>Rp " . number_format($row['harga'], 0, ',', '.') . "</td>
                            <td>{$row['keterangan']}</td>
                            <td>
                                <button class='btn btn-sm btn-warning' onclick='editPaket({$row['id']})'>
                                    <i class='bi bi-pencil'></i>
                                </button>
                                <button class='btn btn-sm btn-danger' onclick='hapusPaket({$row['id']})'>
                                    <i class='bi bi-trash'></i>
                                </button>
                            </td>
                        </tr>";
                        $no++;
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah Paket -->
<div class="modal fade" id="tambahPaket" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Paket Internet</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="proses_paket.php" method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Paket</label>
                        <input type="text" class="form-control" name="nama_paket" placeholder="Contoh: Paket Basic" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kecepatan Bandwidth</label>
                        <input type="text" class="form-control" name="kecepatan_bandwidth" placeholder="Contoh: 10 Mbps" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Harga</label>
                        <input type="number" class="form-control" name="harga" placeholder="Contoh: 250000" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Keterangan</label>
                        <textarea class="form-control" name="keterangan" rows="3" placeholder="Deskripsi paket (opsional)"></textarea>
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
    // Initialize DataTable
    $(document).ready(function() {
        var dataTableConfig = {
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
            order: [[0, 'asc']],
            columnDefs: [
                { orderable: false, targets: -1 }
            ]
        };
        
        $('#tablePaket').DataTable(dataTableConfig);
    });
</script>

<?php include 'footer.php'; ?>
