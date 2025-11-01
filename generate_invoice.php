<?php
require_once 'config/koneksi.php';

// Get tagihan ID
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id === 0) {
    die('ID tagihan tidak valid');
}

// Ambil data tagihan
$query = "SELECT t.*, p.nama_perusahaan, p.alamat as alamat_perusahaan, p.telepon as telepon_perusahaan, p.email as email_perusahaan 
          FROM tagihan t
          LEFT JOIN perusahaan p ON p.id = 1
          WHERE t.id = $id AND t.status_pembayaran = 1";
$result = mysqli_query($koneksi, $query);

if (mysqli_num_rows($result) === 0) {
    die('Data tagihan tidak ditemukan atau belum lunas');
}

$data = mysqli_fetch_assoc($result);

// Generate PDF menggunakan HTML dan dompdf library
// Untuk sementara kita akan menggunakan custom HTML to PDF converter sederhana
// Atau bisa gunakan library seperti TCPDF, mPDF, atau dompdf

// Jika ingin menggunakan HTML biasa yang akan di-print
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #<?php echo str_pad($data['id'], 6, '0', STR_PAD_LEFT); ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            padding: 40px;
            color: #333;
        }
        
        .header-bar {
            background-color: #2D3E8F;
            height: 8px;
            margin-bottom: 30px;
        }
        
        .company-info {
            margin-bottom: 40px;
        }
        
        .company-name {
            font-size: 24px;
            font-weight: bold;
            color: #2D3E8F;
            margin-bottom: 5px;
        }
        
        .company-address {
            color: #666;
            font-size: 12px;
            line-height: 1.6;
        }
        
        .invoice-title {
            font-size: 36px;
            font-weight: bold;
            color: #2D3E8F;
            margin-bottom: 5px;
        }
        
        .submitted-date {
            color: #E91E63;
            font-size: 14px;
            margin-bottom: 30px;
        }
        
        .invoice-details {
            display: table;
            width: 100%;
            margin-bottom: 40px;
        }
        
        .invoice-col {
            display: table-cell;
            vertical-align: top;
            width: 33.33%;
        }
        
        .detail-label {
            font-weight: bold;
            font-size: 14px;
            margin-bottom: 5px;
        }
        
        .detail-value {
            color: #666;
            font-size: 13px;
            line-height: 1.6;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        th {
            background-color: #f5f5f5;
            padding: 12px;
            text-align: left;
            font-size: 13px;
            border-bottom: 2px solid #ddd;
        }
        
        td {
            padding: 12px;
            border-bottom: 1px solid #eee;
            font-size: 13px;
        }
        
        .text-right {
            text-align: right;
        }
        
        .subtotal-row td {
            border-bottom: none;
            padding-top: 20px;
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
            font-size: 28px;
            color: #E91E63;
            font-weight: bold;
            text-align: right;
            margin-top: 20px;
        }
        
        .notes {
            color: #999;
            font-size: 12px;
            margin-top: 20px;
        }
        
        @media print {
            body {
                padding: 20px;
            }
            
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="header-bar"></div>
    
    <div class="company-info">
        <div class="company-name"><?php echo htmlspecialchars($data['nama_perusahaan'] ?? 'PT ABC'); ?></div>
        <div class="company-address">
            <?php echo nl2br(htmlspecialchars($data['alamat_perusahaan'] ?? 'Jl. Terang Benderang<br>Blok 30H nomor B10, Gotham City<br>01234 456 789')); ?>
        </div>
    </div>
    
    <div class="invoice-title">Invoice</div>
    <div class="submitted-date">Submitted on <?php echo date('d/m/Y', strtotime($data['created_at'] ?? date('Y-m-d'))); ?></div>
    
    <div class="invoice-details">
        <div class="invoice-col">
            <div class="detail-label">Invoice for</div>
            <div class="detail-value">
                <?php echo htmlspecialchars($data['nama_pelanggan']); ?><br>
                <?php echo htmlspecialchars($data['nomor_internet']); ?>
            </div>
        </div>
        <div class="invoice-col">
            <div class="detail-label">Invoice #</div>
            <div class="detail-value"><?php echo str_pad($data['id'], 6, '0', STR_PAD_LEFT); ?></div>
            <br>
            <div class="detail-label">Due date</div>
            <div class="detail-value"><?php echo date('d/m/Y', strtotime($data['periode'])); ?></div>
        </div>
        <div class="invoice-col">
            <div class="detail-label">Project</div>
            <div class="detail-value">Tagihan Internet<br><?php echo date('F Y', strtotime($data['periode'])); ?></div>
        </div>
    </div>
    
    <table>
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
                <td class="text-right">Rp<?php echo number_format($data['jumlah_tagihan'], 0, ',', '.'); ?></td>
                <td class="text-right">Rp<?php echo number_format($data['jumlah_tagihan'], 0, ',', '.'); ?></td>
            </tr>
            <tr class="subtotal-row">
                <td colspan="3" class="text-right">Subtotal</td>
                <td class="text-right">Rp<?php echo number_format($data['jumlah_tagihan'], 0, ',', '.'); ?></td>
            </tr>
            <?php 
            $ppn = $data['jumlah_tagihan'] * 0.11;
            $total = $data['jumlah_tagihan'] + $ppn;
            ?>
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
    
    <div class="no-print" style="margin-top: 40px; text-align: center;">
        <button onclick="window.print()" style="padding: 10px 30px; background-color: #2D3E8F; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 14px;">
            Print / Save as PDF
        </button>
        <button onclick="window.close()" style="padding: 10px 30px; background-color: #666; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 14px; margin-left: 10px;">
            Close
        </button>
    </div>
    
    <script>
        // Auto print dialog on load (optional)
        // window.onload = function() { window.print(); };
    </script>
</body>
</html>
