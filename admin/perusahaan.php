<?php
$page_title = "Data Perusahaan";
include 'header.php';
?>

<!-- Page Data Perusahaan -->
<div class="row mb-3">
    <div class="col-md-12">
        <h4><i class="bi bi-building"></i> Data Perusahaan</h4>
        <p class="text-muted">Kelola informasi perusahaan untuk keperluan dokumen dan laporan</p>
    </div>
</div>

<?php
// Ambil data perusahaan
$query_perusahaan = "SELECT * FROM perusahaan LIMIT 1";
$result_perusahaan = mysqli_query($koneksi, $query_perusahaan);
$perusahaan = mysqli_fetch_assoc($result_perusahaan);
?>

<div class="row">
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-body">
                <h5 class="card-title">Informasi Perusahaan</h5>
                <form action="proses_perusahaan.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="<?php echo $perusahaan['id'] ?? ''; ?>">
                    
                    <div class="mb-3">
                        <label for="nama_perusahaan" class="form-label">Nama Perusahaan</label>
                        <input type="text" class="form-control" id="nama_perusahaan" name="nama_perusahaan" 
                               value="<?php echo $perusahaan['nama_perusahaan'] ?? ''; ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="alamat" class="form-label">Alamat</label>
                        <textarea class="form-control" id="alamat" name="alamat" rows="3" required><?php echo $perusahaan['alamat'] ?? ''; ?></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="telepon" class="form-label">Telepon</label>
                                <input type="text" class="form-control" id="telepon" name="telepon" 
                                       value="<?php echo $perusahaan['telepon'] ?? ''; ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email" 
                                       value="<?php echo $perusahaan['email'] ?? ''; ?>">
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="nama_pengelola" class="form-label">Nama Pengelola</label>
                        <input type="text" class="form-control" id="nama_pengelola" name="nama_pengelola" 
                               value="<?php echo $perusahaan['nama_pengelola'] ?? ''; ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="jabatan_pengelola" class="form-label">Jabatan Pengelola</label>
                        <input type="text" class="form-control" id="jabatan_pengelola" name="jabatan_pengelola" 
                               value="<?php echo $perusahaan['jabatan_pengelola'] ?? ''; ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label for="logo" class="form-label">Logo Perusahaan</label>
                        <input type="file" class="form-control" id="logo" name="logo" accept="image/*" onchange="previewLogo(this)">
                        <small class="text-muted">Format: JPG, PNG, GIF. Max: 2MB</small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="ttd" class="form-label">Tanda Tangan Pengelola</label>
                        <input type="file" class="form-control" id="ttd" name="ttd" accept="image/*" onchange="previewTTD(this)">
                        <small class="text-muted">Format: JPG, PNG, GIF. Max: 2MB. Background transparan disarankan.</small>
                    </div>
                    
                    <button type="submit" name="simpan" class="btn btn-success">
                        <i class="bi bi-save"></i> Simpan Data Perusahaan
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card shadow mb-3">
            <div class="card-body text-center">
                <h6 class="card-title">Logo Perusahaan</h6>
                <div id="logoPreview">
                    <?php if(!empty($perusahaan['logo'])): ?>
                        <img src="../uploads/<?php echo $perusahaan['logo']; ?>" alt="Logo" class="img-fluid mb-2" style="max-height: 150px;">
                        <p class="text-muted small mb-0"><?php echo $perusahaan['logo']; ?></p>
                    <?php else: ?>
                        <div class="bg-light p-4 rounded">
                            <i class="bi bi-image" style="font-size: 3rem; color: #ccc;"></i>
                            <p class="text-muted mt-2 mb-0">Belum ada logo</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <div class="card shadow">
            <div class="card-body text-center">
                <h6 class="card-title">Tanda Tangan</h6>
                <div id="ttdPreview">
                    <?php if(!empty($perusahaan['ttd'])): ?>
                        <img src="../uploads/<?php echo $perusahaan['ttd']; ?>" alt="TTD" class="img-fluid mb-2" style="max-height: 100px;">
                        <p class="text-muted small mb-0"><?php echo $perusahaan['ttd']; ?></p>
                    <?php else: ?>
                        <div class="bg-light p-4 rounded">
                            <i class="bi bi-pen" style="font-size: 3rem; color: #ccc;"></i>
                            <p class="text-muted mt-2 mb-0">Belum ada tanda tangan</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Preview Logo
    function previewLogo(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                $('#logoPreview').html('<img src="' + e.target.result + '" class="img-fluid mb-2" style="max-height: 150px;"><p class="text-muted small mb-0">' + input.files[0].name + '</p>');
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
    
    // Preview TTD
    function previewTTD(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                $('#ttdPreview').html('<img src="' + e.target.result + '" class="img-fluid mb-2" style="max-height: 100px;"><p class="text-muted small mb-0">' + input.files[0].name + '</p>');
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>

<?php include 'footer.php'; ?>
