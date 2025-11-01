$(document).ready(function() {
    $('#cekTagihan').on('submit', function(e) {
        e.preventDefault();
        
        const nomorInternet = $('#nomorInternet').val();
        
        $.ajax({
            url: 'cek_tagihan.php',
            type: 'POST',
            data: {
                nomorInternet: nomorInternet
            },
            success: function(response) {
                console.log('Response from server:', response);
                const data = JSON.parse(response);
                console.log('Parsed data:', data);
                
                // Check if data has error
                if (data.error) {
                    alert('Data tidak ditemukan: ' + data.error);
                    return;
                }
                
                console.log('Status pembayaran:', data.status_pembayaran);
                console.log('Status pembayaran type:', typeof data.status_pembayaran);
                console.log('ID tagihan:', data.id);
                
                let statusClass = data.status === 'Lunas' ? 'status-lunas' : 'status-belum-lunas';
                
                // Tombol download invoice (hanya tampil jika lunas)
                let downloadButton = '';
                if (data.status_pembayaran == 1 || data.status_pembayaran === '1' || data.status_pembayaran === true) {
                    console.log('Showing download button!');
                    downloadButton = `
                        <div class="mt-3">
                            <a href="download_invoice.php?id=${data.id}" class="btn btn-primary w-100" download>
                                <i class="bi bi-download"></i> Download Invoice (PDF)
                            </a>
                        </div>
                    `;
                } else {
                    console.log('Download button NOT shown. Status:', data.status_pembayaran);
                }
                
                let html = `
                    <div class="table-responsive">
                        <table class="table table-borderless">
                            <tr>
                                <td>Nomor Internet</td>
                                <td>:</td>
                                <td>${data.nomor_internet}</td>
                            </tr>
                            <tr>
                                <td>Nama Pelanggan</td>
                                <td>:</td>
                                <td>${data.nama_pelanggan}</td>
                            </tr>
                            <tr>
                                <td>Status Pembayaran</td>
                                <td>:</td>
                                <td><span class="${statusClass}">${data.status}</span></td>
                            </tr>
                            <tr>
                                <td>Periode</td>
                                <td>:</td>
                                <td>${data.periode}</td>
                            </tr>
                            <tr>
                                <td>Jumlah Tagihan</td>
                                <td>:</td>
                                <td>Rp ${data.jumlah_tagihan}</td>
                            </tr>
                        </table>
                    </div>
                    ${downloadButton}
                `;
                
                $('#detailTagihan').html(html);
                $('#hasilPencarian').show();
                
                console.log('HTML rendered:', html);
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', error);
                console.error('Status:', status);
                console.error('Response:', xhr.responseText);
                alert('Terjadi kesalahan. Silakan coba lagi.');
            }
        });
    });
});