<?php

$page_title = "WhatsApp Gateway";
include 'header.php';

// Ambil data konfigurasi WhatsApp
$query_wa = "SELECT * FROM whatsapp_config WHERE id = 1";
$result_wa = mysqli_query($koneksi, $query_wa);
$wa_config = mysqli_fetch_assoc($result_wa);
?>

<div class="row mb-3">
    <div class="col-md-12">
        <h4><i class="bi bi-whatsapp"></i> WhatsApp Gateway</h4>
        <p class="text-muted">Konfigurasi dan testing koneksi WhatsApp Gateway API</p>
    </div>
</div>

<!-- Row untuk Config dan Test -->
<div class="row">
    <!-- Form Konfigurasi -->
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-gear"></i> Konfigurasi API</h5>
                <form action="proses_whatsapp.php" method="POST" id="formConfig">
                    <div class="mb-3">
                        <label for="api_url" class="form-label">API URL <span class="text-danger">*</span></label>
                        <input type="url" class="form-control" id="api_url" name="api_url" 
                               value="<?php echo $wa_config['api_url'] ?? ''; ?>" 
                               placeholder="https://api.example.com/send" required>
                        <small class="text-muted">Endpoint URL API WhatsApp Gateway</small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="api_key" class="form-label">API Key <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="api_key" name="api_key" 
                               value="<?php echo $wa_config['api_key'] ?? ''; ?>" 
                               placeholder="Masukkan API Key" required>
                        <small class="text-muted">API Key dari provider WhatsApp Gateway</small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="nomor_pengirim" class="form-label">Nomor Pengirim (Sender) <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nomor_pengirim" name="nomor_pengirim" 
                               value="<?php echo $wa_config['nomor_pengirim'] ?? ''; ?>" 
                               placeholder="628123456789" required>
                        <small class="text-muted">Nomor WhatsApp pengirim (format: 628xxx)</small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status">
                            <option value="1" <?php echo (isset($wa_config['status']) && $wa_config['status'] == 1) ? 'selected' : ''; ?>>Aktif</option>
                            <option value="0" <?php echo (isset($wa_config['status']) && $wa_config['status'] == 0) ? 'selected' : ''; ?>>Nonaktif</option>
                        </select>
                    </div>
                    
                    <div class="alert alert-info">
                        <strong><i class="bi bi-info-circle"></i> Spesifikasi API:</strong><br>
                        - Method: <code>POST</code><br>
                        - Header: <code>Content-Type: application/x-www-form-urlencoded</code><br>
                        - Parameters: <code>apikey, sender, receiver, message</code>
                    </div>
                    
                    <button type="submit" name="simpan" class="btn btn-success w-100">
                        <i class="bi bi-save"></i> Simpan Konfigurasi
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Form Testing -->
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-send"></i> Test Pengiriman</h5>
                <form id="formTest">
                    <div class="mb-3">
                        <label for="test_nomor" class="form-label">Nomor Penerima (Receiver)</label>
                        <input type="text" class="form-control" id="test_nomor" name="test_nomor" 
                               placeholder="628123456789" required>
                        <small class="text-muted">Nomor WhatsApp tujuan (format: 628xxx)</small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="test_pesan" class="form-label">Pesan (Message)</label>
                        <textarea class="form-control" id="test_pesan" name="test_pesan" rows="4" required 
                                  placeholder="Tulis pesan test di sini..."></textarea>
                    </div>
                    
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle"></i> 
                        <strong>Perhatian:</strong> Pastikan konfigurasi API sudah tersimpan dan status Aktif sebelum melakukan test.
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100" id="btnTest">
                        <i class="bi bi-send"></i> Kirim Test Pesan
                    </button>
                </form>
                
                <!-- Response Area -->
                <div id="responseArea" class="mt-3" style="display: none;">
                    <hr>
                    <h6>Response dari Server:</h6>
                    <div id="responseContent" class="p-3 bg-light rounded">
                        <pre id="responseJSON" style="margin: 0; font-size: 12px; max-height: 250px; overflow-y: auto;"></pre>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Status Connection Card -->
        <div class="card shadow mt-3">
            <div class="card-body">
                <h6 class="card-title"><i class="bi bi-broadcast"></i> Status Koneksi</h6>
                <div id="statusConnection">
                    <?php if(isset($wa_config['status']) && $wa_config['status'] == 1): ?>
                        <div class="alert alert-success mb-0">
                            <i class="bi bi-check-circle"></i> WhatsApp Gateway: <strong>Aktif</strong>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-secondary mb-0">
                            <i class="bi bi-x-circle"></i> WhatsApp Gateway: <strong>Nonaktif</strong>
                        </div>
                    <?php endif; ?>
                </div>
                
                <div class="mt-3">
                    <small class="text-muted">
                        <strong>API URL:</strong> <?php echo $wa_config['api_url'] ?? 'Belum dikonfigurasi'; ?><br>
                        <strong>Nomor Pengirim:</strong> <?php echo $wa_config['nomor_pengirim'] ?? '-'; ?><br>
                        <strong>Last Update:</strong> <?php echo isset($wa_config['updated_at']) ? date('d M Y H:i', strtotime($wa_config['updated_at'])) : '-'; ?>
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Kirim Tagihan Massal -->
<div class="row mt-4">
    <div class="col-md-12">
        <div class="card shadow">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-send-fill"></i> Kirim Tagihan Massal via WhatsApp</h5>
                <form id="formBulkSend" class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Bulan</label>
                        <select class="form-select" name="bulan" id="bulk_bulan" required>
                            <option value="">Pilih Bulan</option>
                            <?php
                            $bulan_list = [
                                '01' => 'Januari', '02' => 'Februari', '03' => 'Maret',
                                '04' => 'April', '05' => 'Mei', '06' => 'Juni',
                                '07' => 'Juli', '08' => 'Agustus', '09' => 'September',
                                '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
                            ];
                            foreach($bulan_list as $key => $value) {
                                $selected = ($key == date('m')) ? 'selected' : '';
                                echo "<option value='$key' $selected>$value</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Tahun</label>
                        <select class="form-select" name="tahun" id="bulk_tahun" required>
                            <?php
                            $current_year = date('Y');
                            for($i = $current_year; $i >= $current_year - 2; $i--) {
                                $selected = ($i == $current_year) ? 'selected' : '';
                                echo "<option value='$i' $selected>$i</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">&nbsp;</label>
                        <button type="submit" class="btn btn-success w-100" id="btnBulkSend">
                            <i class="bi bi-send-check"></i> Kirim Tagihan Massal
                        </button>
                    </div>
                </form>
                
                <div class="alert alert-info mt-3">
                    <i class="bi bi-info-circle"></i> 
                    Fitur ini akan mengirim notifikasi tagihan via WhatsApp ke semua pelanggan yang <strong>belum lunas</strong> untuk periode yang dipilih. Pastikan data nomor HP pelanggan sudah terisi dengan benar.
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Riwayat Pengiriman -->
<div class="row mt-4">
    <div class="col-md-12">
        <div class="card shadow">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-clock-history"></i> Riwayat Pengiriman</h5>
                <div class="table-responsive">
                    <table id="tableRiwayat" class="table table-hover table-striped" style="width:100%">
                        <thead>
                            <tr>
                                <th>Waktu</th>
                                <th>Nomor Tujuan</th>
                                <th>Pesan</th>
                                <th>Status</th>
                                <th>Response</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $query_log = "SELECT * FROM whatsapp_log ORDER BY created_at DESC LIMIT 100";
                            $result_log = mysqli_query($koneksi, $query_log);
                            
                            if(mysqli_num_rows($result_log) > 0) {
                                while($log = mysqli_fetch_assoc($result_log)) {
                                    $status_badge = $log['status'] == 'success' ? 
                                        '<span class="badge bg-success"><i class="bi bi-check-circle"></i> Sukses</span>' : 
                                        '<span class="badge bg-danger"><i class="bi bi-x-circle"></i> Gagal</span>';
                                    
                                    $pesan_short = strlen($log['pesan']) > 50 ? substr($log['pesan'], 0, 50) . '...' : $log['pesan'];
                                    
                                    echo "<tr>
                                        <td>" . date('d/m/Y H:i', strtotime($log['created_at'])) . "</td>
                                        <td>{$log['nomor_tujuan']}</td>
                                        <td>" . nl2br(htmlspecialchars($pesan_short)) . "</td>
                                        <td>{$status_badge}</td>
                                        <td>
                                            <button class='btn btn-sm btn-info' onclick='showResponse(" . htmlspecialchars(json_encode($log['response']), ENT_QUOTES) . ")'>
                                                <i class='bi bi-eye'></i> Lihat
                                            </button>
                                        </td>
                                    </tr>";
                                }
                            } else {
                                echo "<tr><td colspan='5' class='text-center text-muted py-4'>
                                    <i class='bi bi-inbox' style='font-size: 3rem;'></i><br>
                                    Belum ada riwayat pengiriman
                                </td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Response Detail -->
<div class="modal fade" id="modalResponse" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Response Detail</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <pre id="modalResponseContent" style="background: #f8f9fa; padding: 15px; border-radius: 5px; max-height: 400px; overflow-y: auto; font-size: 13px;"></pre>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- Custom CSS for Toast -->
<style>
.toast {
    min-width: 300px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    font-weight: 500;
}
.toast .toast-body {
    padding: 1rem;
    font-size: 0.95rem;
}
.toast .toast-body i.bi {
    font-size: 1.2rem;
    margin-right: 0.5rem;
    vertical-align: middle;
}
.toast.text-bg-success .btn-close {
    filter: brightness(0) invert(1);
}
.toast.text-bg-danger .btn-close {
    filter: brightness(0) invert(1);
}
.toast.text-bg-primary .btn-close {
    filter: brightness(0) invert(1);
}
</style>

<!-- Toast Container -->
<div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 9999;">
    <div id="toastNotification" class="toast align-items-center border-0" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body" id="toastMessage">
                <i class="bi" id="toastIcon"></i>
                <span id="toastText"></span>
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>

<script>
console.log('=== WHATSAPP SCRIPT LOADED ===');
console.log('jQuery version:', $.fn.jquery);
console.log('Bootstrap available:', typeof bootstrap !== 'undefined');

$(document).ready(function() {
    console.log('=== DOCUMENT READY ===');
    console.log('Form #formTest exists:', $('#formTest').length > 0);
    console.log('Button #btnTest exists:', $('#btnTest').length > 0);
    console.log('Toast #toastNotification exists:', $('#toastNotification').length > 0);
    console.log('Table #tableRiwayat exists:', $('#tableRiwayat').length > 0);
    console.log('DataTables available:', typeof $.fn.DataTable !== 'undefined');
    
    // Toast Helper Function
    function showToast(message, type = 'info', icon = 'bi-info-circle') {
        const toast = $('#toastNotification');
        const toastBody = toast.find('.toast-body');
        const toastIcon = $('#toastIcon');
        const toastText = $('#toastText');
        
        // Remove previous background classes
        toast.removeClass('text-bg-primary text-bg-success text-bg-danger text-bg-warning text-bg-info');
        toastIcon.removeClass('bi-info-circle bi-check-circle bi-exclamation-triangle bi-x-circle bi-hourglass-split');
        
        // Set type-specific styling
        switch(type) {
            case 'success':
                toast.addClass('text-bg-success');
                toastIcon.addClass('bi-check-circle');
                break;
            case 'error':
                toast.addClass('text-bg-danger');
                toastIcon.addClass('bi-x-circle');
                break;
            case 'warning':
                toast.addClass('text-bg-warning');
                toastIcon.addClass('bi-exclamation-triangle');
                break;
            case 'loading':
                toast.addClass('text-bg-primary');
                toastIcon.addClass('bi-hourglass-split');
                break;
            default:
                toast.addClass('text-bg-info');
                toastIcon.addClass('bi-info-circle');
        }
        
        // Set custom icon if provided
        if (icon && icon !== 'bi-info-circle') {
            toastIcon.removeClass().addClass('bi ' + icon + ' me-2');
        } else {
            toastIcon.addClass(' me-2');
        }
        
        // Set message
        toastText.html(message);
        
        // Show toast
        const bsToast = new bootstrap.Toast(toast[0], {
            autohide: type !== 'loading', // Don't auto-hide loading toasts
            delay: type === 'error' ? 5000 : 3000
        });
        bsToast.show();
        
        return bsToast;
    }
    
    // Initialize DataTable with Indonesian language (inline to avoid CORS issues)
    try {
        if ($.fn.DataTable) {
            $('#tableRiwayat').DataTable({
                responsive: true,
                language: {
                    "emptyTable": "Tidak ada data",
                    "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                    "infoEmpty": "Menampilkan 0 sampai 0 dari 0 data",
                    "infoFiltered": "(disaring dari _MAX_ total data)",
                    "lengthMenu": "Tampilkan _MENU_ data",
                    "loadingRecords": "Memuat...",
                    "processing": "Memproses...",
                    "search": "Cari:",
                    "zeroRecords": "Data tidak ditemukan",
                    "paginate": {
                        "first": "Pertama",
                        "last": "Terakhir",
                        "next": "Selanjutnya",
                        "previous": "Sebelumnya"
                    }
                },
                pageLength: 10,
                order: [[0, 'desc']]
            });
            console.log('DataTable initialized successfully');
        }
    } catch (error) {
        console.error('DataTable initialization error:', error);
        console.log('Continuing without DataTable...');
    }
    
    console.log('=== ATTACHING EVENT HANDLERS ===');
    
    // Test button click detection
    $('#btnTest').on('click', function(e) {
        console.log('=== BUTTON CLICKED (DIRECT) ===');
        console.log('Event:', e);
    });
    
    console.log('Button click handler attached');
    
    // Handle Test Form Submit
    $('#formTest').on('submit', function(e) {
        e.preventDefault();
        console.log('=== FORM TEST SUBMIT TRIGGERED ===');
        console.log('Event:', e);
        
        const btnTest = $('#btnTest');
        const originalText = btnTest.html();
        
        // Disable button and show loading
        btnTest.prop('disabled', true).html('<i class="bi bi-hourglass-split"></i> Mengirim...');
        console.log('Button disabled, loading state shown');
        
        // Show loading toast
        const loadingToast = showToast('Mengirim pesan ke WhatsApp Gateway...', 'loading', 'bi-hourglass-split');
        console.log('Loading toast displayed');
        
        // Hide previous response
        $('#responseArea').hide();
        
        // Prepare data
        const formData = {
            action: 'test_send',
            nomor_tujuan: $('#test_nomor').val(),
            pesan: $('#test_pesan').val()
        };
        
        // Debug log
        console.log('Sending AJAX request with data:', formData);
        
        // Send AJAX request
        $.ajax({
            url: 'proses_whatsapp.php',
            type: 'POST',
            data: formData,
            dataType: 'json',
            beforeSend: function() {
                console.log('AJAX request started...');
            },
            success: function(response) {
                console.log('AJAX success, response:', response);
                
                // Hide loading toast
                loadingToast.hide();
                
                // Show response area
                $('#responseArea').show();
                $('#responseJSON').text(JSON.stringify(response, null, 2));
                
                // Show Toast and SweetAlert based on status
                if(response.success) {
                    showToast('✓ Pesan berhasil dikirim!', 'success', 'bi-check-circle-fill');
                    
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        html: '<strong>' + (response.message || 'Pesan berhasil dikirim!') + '</strong>' +
                              (response.api_response ? '<br><br><small class="text-muted">Response: ' + JSON.stringify(response.api_response) + '</small>' : ''),
                        confirmButtonColor: '#059669'
                    });
                    
                    // Reload table after 2 seconds
                    setTimeout(function() {
                        location.reload();
                    }, 2000);
                } else {
                    showToast('✗ Gagal mengirim pesan!', 'error', 'bi-x-circle-fill');
                    
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        html: '<strong>' + (response.message || 'Gagal mengirim pesan') + '</strong>' +
                              (response.error ? '<br><br><small class="text-muted">Error: ' + response.error + '</small>' : ''),
                        confirmButtonColor: '#dc3545'
                    });
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX error:', {xhr: xhr, status: status, error: error});
                console.error('Response Text:', xhr.responseText);
                
                // Hide loading toast
                loadingToast.hide();
                
                // Show error toast
                showToast('✗ Koneksi error! Cek console untuk detail.', 'error', 'bi-exclamation-triangle-fill');
                
                $('#responseArea').show();
                $('#responseJSON').text('Error: ' + error + '\n\nStatus: ' + status + '\n\nHTTP Code: ' + xhr.status + '\n\nResponse: ' + xhr.responseText);
                
                Swal.fire({
                    icon: 'error',
                    title: 'Error Koneksi!',
                    html: '<strong>Terjadi kesalahan saat mengirim request</strong><br><br>' +
                          '<small class="text-muted">HTTP ' + xhr.status + ': ' + error + '</small><br>' +
                          '<small class="text-muted">Periksa console (F12) untuk detail lengkap</small>',
                    confirmButtonColor: '#dc3545'
                });
            },
            complete: function() {
                // Re-enable button
                btnTest.prop('disabled', false).html(originalText);
            }
        });
    });
    
    console.log('Form submit handler attached');
    console.log('=== ALL HANDLERS ATTACHED SUCCESSFULLY ===');
    
    // Handle Bulk Send Form Submit
    $('#formBulkSend').on('submit', function(e) {
        e.preventDefault();
        
        const bulan = $('#bulk_bulan').val();
        const tahun = $('#bulk_tahun').val();
        const bulanText = $('#bulk_bulan option:selected').text();
        
        Swal.fire({
            title: 'Kirim Tagihan Massal?',
            html: `Apakah Anda yakin ingin mengirim tagihan periode <strong>${bulanText} ${tahun}</strong> ke semua pelanggan yang belum lunas?<br><br><small class="text-muted">Proses ini mungkin memakan waktu beberapa menit.</small>`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#059669',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Kirim!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                const btnBulkSend = $('#btnBulkSend');
                const originalText = btnBulkSend.html();
                
                // Show loading toast
                const bulkLoadingToast = showToast('Memproses pengiriman massal...', 'loading', 'bi-hourglass-split');
                
                // Show loading
                Swal.fire({
                    title: 'Mengirim Pesan...',
                    html: 'Mohon tunggu, sedang mengirim tagihan ke pelanggan.<br><div class="spinner-border spinner-border-sm mt-2" role="status"></div>',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    showConfirmButton: false
                });
                
                btnBulkSend.prop('disabled', true).html('<i class="bi bi-hourglass-split"></i> Mengirim...');
                
                // Send AJAX request
                $.ajax({
                    url: 'proses_whatsapp.php',
                    type: 'POST',
                    data: {
                        action: 'send_bulk',
                        bulan: bulan,
                        tahun: tahun
                    },
                    dataType: 'json',
                    success: function(response) {
                        // Hide loading toast
                        bulkLoadingToast.hide();
                        
                        if(response.success) {
                            let errorHtml = '';
                            if(response.errors && response.errors.length > 0) {
                                errorHtml = '<br><br><small class="text-muted">Beberapa pesan gagal dikirim:<br>' + 
                                           response.errors.join('<br>') + '</small>';
                            }
                            
                            // Show success toast
                            showToast(`✓ Berhasil kirim ${response.success_count} pesan!`, 'success', 'bi-check-circle-fill');
                            
                            Swal.fire({
                                icon: 'success',
                                title: 'Pengiriman Selesai!',
                                html: `<strong>Sukses:</strong> ${response.success_count} pesan<br>
                                       <strong>Gagal:</strong> ${response.failed_count} pesan${errorHtml}`,
                                confirmButtonColor: '#059669'
                            }).then(() => {
                                location.reload();
                            });
                        } else {
                            // Show error toast
                            showToast('✗ Pengiriman massal gagal!', 'error', 'bi-x-circle-fill');
                            
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal!',
                                text: response.message,
                                confirmButtonColor: '#dc3545'
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        // Hide loading toast
                        bulkLoadingToast.hide();
                        
                        // Show error toast
                        showToast('✗ Koneksi error!', 'error', 'bi-exclamation-triangle-fill');
                        
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: 'Terjadi kesalahan: ' + error,
                            confirmButtonColor: '#dc3545'
                        });
                    },
                    complete: function() {
                        btnBulkSend.prop('disabled', false).html(originalText);
                    }
                });
            }
        });
    });
});

// Show response detail in modal
function showResponse(response) {
    try {
        const formatted = JSON.stringify(JSON.parse(response), null, 2);
        $('#modalResponseContent').text(formatted);
    } catch(e) {
        $('#modalResponseContent').text(response);
    }
    
    const modal = new bootstrap.Modal($('#modalResponse'));
    modal.show();
}
</script>
