// Debug: tampilkan semua error di development
error_reporting(E_ALL);
ini_set('display_errors', 1);
<?php
require_once __DIR__ . '/vendor/autoload.php';
use Dompdf\Dompdf;
// Pastikan tidak ada output sebelum header
if (ob_get_length()) ob_end_clean();
require_once 'config/koneksi.php';

// Get tagihan ID
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id === 0) {
    die('ID tagihan tidak valid');
}

// Ambil data tagihan
$query = "SELECT t.*, p.nama_perusahaan, p.logo, p.ttd, p.alamat as alamat_perusahaan, p.telepon as telepon_perusahaan, p.email as email_perusahaan 
          FROM tagihan t
          LEFT JOIN perusahaan p ON p.id = 1
          WHERE t.id = $id AND t.status_pembayaran = 1";
$result = mysqli_query($koneksi, $query);

if (mysqli_num_rows($result) === 0) {
    die('Data tagihan tidak ditemukan atau belum lunas');
}

$data = mysqli_fetch_assoc($result);

// Calculate totals
$subtotal = floatval($data['jumlah_tagihan']);
$ppn = $subtotal * 0.11;
$total = $subtotal + $ppn;

// Set content type for download (header dikirim setelah PDF siap)
// Header akan dikirim setelah PDF siap di-render

// ...existing code...

// Generate HTML content
ob_start();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        @page {
            margin: 10mm;
        }
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            font-size: 11pt;
            color: #333;
        }
        .header-bar {
            background-color: #2D3E8F;
            height: 6px;
            margin-bottom: 20px;
        }
        .company-info {
            margin-bottom: 30px;
            display: flex;
            align-items: center;
        }
        .company-logo {
            width: 70px;
            height: 70px;
            object-fit: contain;
            margin-right: 20px;
        }
        .company-details {
            flex: 1;
        }
        .company-name {
            font-size: 18pt;
            font-weight: bold;
            color: #2D3E8F;
            margin-bottom: 5px;
        }
        .company-address {
            color: #666;
            font-size: 9pt;
            line-height: 1.5;
        }
        .invoice-title {
            font-size: 28pt;
            font-weight: bold;
            color: #2D3E8F;
            margin-bottom: 5px;
        }
        .submitted-date {
            color: #E91E63;
            font-size: 10pt;
            margin-bottom: 25px;
        }
        .invoice-details {
            width: 100%;
            margin-bottom: 30px;
        }
        .invoice-details td {
            vertical-align: top;
            width: 33.33%;
            padding-right: 15px;
        }
        .detail-label {
            font-weight: bold;
            font-size: 10pt;
            margin-bottom: 5px;
        }
        .detail-value {
            color: #666;
            font-size: 9pt;
            line-height: 1.5;
        }
        table.items {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        table.items th {
            background-color: #f5f5f5;
            padding: 10px;
            text-align: left;
            font-size: 10pt;
            border-bottom: 2px solid #ddd;
        }
        table.items td {
            padding: 10px;
            border-bottom: 1px solid #eee;
            font-size: 10pt;
        }
        .text-right {
            text-align: right;
        }
        .subtotal-row td {
            border-bottom: none;
            padding-top: 15px;
        }
        .tax-row td {
            border-bottom: 2px solid #ddd;
            padding-bottom: 10px;
        }
        .total-row {
            font-weight: bold;
        }
        .total-row td {
            padding-top: 10px;
            border-bottom: none;
        }
        .grand-total {
            font-size: 22pt;
            color: #E91E63;
            font-weight: bold;
            text-align: right;
            margin-top: 20px;
        }
        .notes {
            color: #999;
            font-size: 9pt;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="header-bar"></div>
    
    <div class="company-info">
        <img src="uploads/<?php echo htmlspecialchars($data['logo'] ?? 'PT ABC'); ?>" class="company-logo" alt="Logo Perusahaan" />
        <div class="company-details">
            <div class="company-name"><?php echo htmlspecialchars($data['nama_perusahaan'] ?? 'PT ABC'); ?></div>
            <div class="company-address">
                <?php echo nl2br(htmlspecialchars($data['alamat_perusahaan'] ?? "Jl. Terang Benderang\nBlok 30H nomor B10, Gotham City\n01234 456 789")); ?>
            </div>
        </div>
    </div>
    
    <div class="invoice-title">Invoice</div>
    <div class="submitted-date">Submitted on <?php echo date('d/m/Y', strtotime($data['created_at'] ?? date('Y-m-d'))); ?></div>
    
    <table class="invoice-details">
        <tr>
            <td>
                <div class="detail-label">Invoice for</div>
                <div class="detail-value">
                    <?php echo htmlspecialchars($data['nama_pelanggan']); ?><br>
                    <?php echo htmlspecialchars($data['nomor_internet']); ?>
                </div>
            </td>
            <td>
                <div class="detail-label">Invoice #</div>
                <div class="detail-value"><?php echo str_pad($data['id'], 6, '0', STR_PAD_LEFT); ?></div>
                <br>
                <div class="detail-label">Due date</div>
                <div class="detail-value"><?php echo date('d/m/Y', strtotime($data['periode'])); ?></div>
            </td>
            <td>
                <div class="detail-label">Project</div>
                <div class="detail-value">Tagihan Internet<br><?php echo date('F Y', strtotime($data['periode'])); ?></div>
            </td>
        </tr>
    </table>
    
    <table class="items">
        <thead>
            <tr>
                <th>Description</th>
                <th class="text-right">Qty</th>
                <th class="text-right">Unit price</th>
                <th class="text-right">Total price</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Layanan Internet - <?php echo date('F Y', strtotime($data['periode'])); ?></td>
                <td class="text-right">1</td>
                <td class="text-right">Rp<?php echo number_format($subtotal, 0, ',', '.'); ?></td>
                <td class="text-right">Rp<?php echo number_format($subtotal, 0, ',', '.'); ?></td>
            </tr>
            <tr class="subtotal-row">
                <td colspan="3" class="text-right">Subtotal</td>
                <td class="text-right">Rp<?php echo number_format($subtotal, 0, ',', '.'); ?></td>
            </tr>
            <tr class="tax-row">
                <td colspan="3" class="text-right">PPN 11%</td>
                <td class="text-right">Rp<?php echo number_format($ppn, 0, ',', '.'); ?></td>
            </tr>
            <tr class="total-row">
                <td colspan="3" class="text-right"><strong>Total</strong></td>
                <td class="text-right"><strong>Rp<?php echo number_format($total, 0, ',', '.'); ?></strong></td>
            </tr>
        </tbody>
    </table>
    
    <div class="notes">Notes:</div>
    
    <div class="grand-total">Rp<?php echo number_format($total, 0, ',', '.'); ?></div>
    <div style="margin-top:40px;text-align:right;">
        <div style="font-size:10pt;color:#333;">Pengelola</div>
        <img src="uploads/ttd_1760567749.png" style="width:120px;height:auto;" alt="Tanda Tangan Pengelola" />
        <div style="margin-top:5px;font-size:10pt;color:#333;">(<?php echo htmlspecialchars($data['nama_perusahaan'] ?? 'PT ABC'); ?>)</div>
    </div>
</body>
</html>
    <?php
    $html = ob_get_clean();
    
    // Use DomPDF if available
    if (class_exists('Dompdf\\Dompdf')) {
        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        // Bersihkan output buffer sebelum kirim PDF
        if (ob_get_length()) ob_end_clean();
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="Invoice-' . str_pad($data['id'], 6, '0', STR_PAD_LEFT) . '.pdf"');
        header('Cache-Control: private, max-age=0, must-revalidate');
        header('Pragma: public');
        echo $dompdf->output();
        exit;
    } else {
        // Fallback: PDF library not installed
        echo "PDF Library not installed. Please install DomPDF via composer require dompdf/dompdf.";
        exit;
    }
?>
