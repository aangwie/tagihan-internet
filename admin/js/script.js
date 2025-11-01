// Fungsi untuk mengedit tagihan
function editTagihan(id) {
    $.ajax({
        url: 'get_tagihan.php',
        type: 'GET',
        data: { id: id },
        success: function(response) {
            const data = JSON.parse(response);
            
            // Buat modal edit
            let modalHtml = `
            <div class="modal fade" id="editTagihan" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Edit Tagihan</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <form action="proses_tagihan.php" method="POST">
                            <div class="modal-body">
                                <input type="hidden" name="id" value="${data.id}">
                                <div class="mb-3">
                                    <label class="form-label">Nomor Internet</label>
                                    <input type="text" class="form-control" name="nomor_internet" value="${data.nomor_internet}" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Nama Pelanggan</label>
                                    <input type="text" class="form-control" name="nama_pelanggan" value="${data.nama_pelanggan}" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Periode</label>
                                    <input type="month" class="form-control" name="periode" value="${data.periode.substring(0, 7)}" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Jumlah Tagihan</label>
                                    <input type="number" class="form-control" name="jumlah_tagihan" value="${data.jumlah_tagihan}" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Status Pembayaran</label>
                                    <select class="form-select" name="status_pembayaran">
                                        <option value="0" ${data.status_pembayaran == 0 ? 'selected' : ''}>Belum Lunas</option>
                                        <option value="1" ${data.status_pembayaran == 1 ? 'selected' : ''}>Lunas</option>
                                    </select>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" name="update" class="btn btn-success">Update</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>`;
            
            // Hapus modal lama jika ada
            $('#editTagihan').remove();
            
            // Tambahkan modal baru ke body
            $('body').append(modalHtml);
            
            // Tampilkan modal
            new bootstrap.Modal($('#editTagihan')).show();
        },
        error: function() {
            alert('Terjadi kesalahan saat mengambil data tagihan');
        }
    });
}

// Fungsi untuk menghapus tagihan
function hapusTagihan(id) {
    Swal.fire({
        title: 'Hapus Tagihan?',
        text: "Data tagihan yang dihapus tidak dapat dikembalikan!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: '<i class="bi bi-trash"></i> Ya, Hapus!',
        cancelButtonText: '<i class="bi bi-x-circle"></i> Batal',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            // Show loading
            Swal.fire({
                title: 'Menghapus...',
                text: 'Mohon tunggu sebentar',
                icon: 'info',
                allowOutsideClick: false,
                allowEscapeKey: false,
                showConfirmButton: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            // Redirect untuk hapus
            window.location.href = 'proses_tagihan.php?hapus=' + id;
        }
    });
}

// Fungsi untuk mengedit pelanggan
function editPelanggan(id) {
    $.ajax({
        url: 'get_pelanggan.php',
        type: 'GET',
        data: { id: id },
        success: function(response) {
            const data = JSON.parse(response);
            
            // Ambil daftar paket untuk select option
            $.ajax({
                url: 'get_paket_list.php',
                type: 'GET',
                success: function(paketList) {
                    const paketOptions = JSON.parse(paketList);
                    let paketSelect = '<option value="">Pilih Paket</option>';
                    paketOptions.forEach(paket => {
                        const selected = paket.id == data.paket_id ? 'selected' : '';
                        paketSelect += `<option value="${paket.id}" ${selected}>${paket.nama_paket} - ${paket.kecepatan_bandwidth}</option>`;
                    });
                    
                    let modalHtml = `
                    <div class="modal fade" id="editPelanggan" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Edit Pelanggan</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <form action="proses_pelanggan.php" method="POST">
                                    <div class="modal-body">
                                        <input type="hidden" name="id" value="${data.id}">
                                        <div class="mb-3">
                                            <label class="form-label">Nomor Internet</label>
                                            <input type="text" class="form-control" name="nomor_internet" value="${data.nomor_internet}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Nama Pelanggan</label>
                                            <input type="text" class="form-control" name="nama_pelanggan" value="${data.nama_pelanggan}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Alamat</label>
                                            <textarea class="form-control" name="alamat" rows="3" required>${data.alamat}</textarea>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Nomor HP</label>
                                            <input type="text" class="form-control" name="nomor_hp" value="${data.nomor_hp}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Paket Internet</label>
                                            <select class="form-select" name="paket_id" required>
                                                ${paketSelect}
                                            </select>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" name="update" class="btn btn-success">Update</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>`;
                    
                    $('#editPelanggan').remove();
                    $('body').append(modalHtml);
                    new bootstrap.Modal($('#editPelanggan')).show();
                }
            });
        },
        error: function() {
            alert('Terjadi kesalahan saat mengambil data pelanggan');
        }
    });
}

// Fungsi untuk menghapus pelanggan
function hapusPelanggan(id) {
    Swal.fire({
        title: 'Hapus Pelanggan?',
        text: "Data pelanggan dan riwayat tagihannya akan terhapus!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: '<i class="bi bi-trash"></i> Ya, Hapus!',
        cancelButtonText: '<i class="bi bi-x-circle"></i> Batal',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            // Show loading
            Swal.fire({
                title: 'Menghapus...',
                text: 'Mohon tunggu sebentar',
                icon: 'info',
                allowOutsideClick: false,
                allowEscapeKey: false,
                showConfirmButton: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            // Redirect untuk hapus
            window.location.href = 'proses_pelanggan.php?hapus=' + id;
        }
    });
}

// Fungsi untuk mengedit paket
function editPaket(id) {
    $.ajax({
        url: 'get_paket.php',
        type: 'GET',
        data: { id: id },
        success: function(response) {
            const data = JSON.parse(response);
            
            let modalHtml = `
            <div class="modal fade" id="editPaket" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Edit Paket Internet</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <form action="proses_paket.php" method="POST">
                            <div class="modal-body">
                                <input type="hidden" name="id" value="${data.id}">
                                <div class="mb-3">
                                    <label class="form-label">Nama Paket</label>
                                    <input type="text" class="form-control" name="nama_paket" value="${data.nama_paket}" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Kecepatan Bandwidth</label>
                                    <input type="text" class="form-control" name="kecepatan_bandwidth" value="${data.kecepatan_bandwidth}" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Harga</label>
                                    <input type="number" class="form-control" name="harga" value="${data.harga}" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Keterangan</label>
                                    <textarea class="form-control" name="keterangan" rows="3">${data.keterangan || ''}</textarea>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" name="update" class="btn btn-success">Update</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>`;
            
            $('#editPaket').remove();
            $('body').append(modalHtml);
            new bootstrap.Modal($('#editPaket')).show();
        },
        error: function() {
            alert('Terjadi kesalahan saat mengambil data paket');
        }
    });
}

// Fungsi untuk menghapus paket
function hapusPaket(id) {
    Swal.fire({
        title: 'Hapus Paket?',
        text: "Paket yang dihapus tidak dapat dikembalikan!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: '<i class="bi bi-trash"></i> Ya, Hapus!',
        cancelButtonText: '<i class="bi bi-x-circle"></i> Batal',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            // Show loading
            Swal.fire({
                title: 'Menghapus...',
                text: 'Mohon tunggu sebentar',
                icon: 'info',
                allowOutsideClick: false,
                allowEscapeKey: false,
                showConfirmButton: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            // Redirect untuk hapus
            window.location.href = 'proses_paket.php?hapus=' + id;
        }
    });
}