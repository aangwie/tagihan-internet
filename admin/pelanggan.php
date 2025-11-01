<?php
$page_title = "Data Pelanggan";
include 'header.php';
?>

<!-- Page Data Pelanggan -->
<div class="row mb-3">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center">
            <h4><i class="bi bi-people"></i> Data Pelanggan</h4>
            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#tambahPelanggan">
                <i class="bi bi-plus-lg"></i> Tambah Pelanggan
            </button>
        </div>
    </div>
</div>

<div class="card shadow">
    <div class="card-body">
        <div class="table-responsive">
            <table id="tablePelanggan" class="table table-hover table-striped" style="width:100%">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nomor Internet</th>
                        <th>Nama Pelanggan</th>
                        <th>Alamat</th>
                        <th>Nomor HP</th>
                        <th>Paket</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = "SELECT p.*, pk.nama_paket FROM pelanggan p 
                              LEFT JOIN paket_internet pk ON p.paket_id = pk.id 
                              ORDER BY p.id DESC";
                    $result = mysqli_query($koneksi, $query);
                    $no = 1;

                    while($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>
                            <td>$no</td>
                            <td>{$row['nomor_internet']}</td>
                            <td>{$row['nama_pelanggan']}</td>
                            <td>{$row['alamat']}</td>
                            <td>{$row['nomor_hp']}</td>
                            <td>{$row['nama_paket']}</td>
                            <td>
                                <button class='btn btn-sm btn-warning' onclick='editPelanggan({$row['id']})'>
                                    <i class='bi bi-pencil'></i>
                                </button>
                                <button class='btn btn-sm btn-danger' onclick='hapusPelanggan({$row['id']})'>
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

<!-- Modal Tambah Pelanggan -->
<div class="modal fade" id="tambahPelanggan" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Pelanggan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="proses_pelanggan.php" method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nomor Internet</label>
                        <input type="text" class="form-control" name="nomor_internet" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Pelanggan</label>
                        <input type="text" class="form-control" name="nama_pelanggan" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea class="form-control" name="alamat" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nomor HP</label>
                        <input type="text" class="form-control" name="nomor_hp" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Paket Internet</label>
                        <select class="form-select" name="paket_id" required>
                            <option value="">Pilih Paket</option>
                            <?php
                            $query_paket = "SELECT * FROM paket_internet ORDER BY nama_paket";
                            $result_paket = mysqli_query($koneksi, $query_paket);
                            while($paket = mysqli_fetch_assoc($result_paket)) {
                                echo "<option value='{$paket['id']}'>{$paket['nama_paket']} - {$paket['kecepatan_bandwidth']}</option>";
                            }
                            ?>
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
        
        $('#tablePelanggan').DataTable(dataTableConfig);
    });
</script>

<?php include 'footer.php'; ?>
