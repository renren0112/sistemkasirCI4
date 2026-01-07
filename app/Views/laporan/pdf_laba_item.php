<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Analisa Laba Per Item</title>
    <style>
        /* Base Styles */
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 11px; 
            color: #333;
            margin: 0;
            padding: 20px;
        }

        /* Header Laporan */
        .header { 
            text-align: center; 
            margin-bottom: 25px; 
            border-bottom: 3px double #e74a3b; /* Warna Merah */
            padding-bottom: 15px;
        }
        .header h1 { 
            margin: 0; 
            font-size: 26px; 
            text-transform: uppercase; 
            color: #e74a3b; 
            font-weight: 800;
            letter-spacing: 1px;
        }
        .header p { margin: 2px 0; font-size: 11px; color: #555; }
        .header h2 {
            margin-top: 15px; margin-bottom: 5px; font-size: 16px; font-weight: 700;
            text-transform: uppercase; color: #333;
        }
        .header .periode {
            margin-top: 5px; font-weight: bold; font-size: 12px; color: #555;
            background-color: #f8f9fa; display: inline-block; padding: 4px 15px;
            border-radius: 15px; border: 1px solid #ddd;
        }

        /* Tabel */
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table, th, td { border: 1px solid #999; }
        th, td { padding: 6px 8px; text-align: left; vertical-align: top; }
        th { 
            background-color: #e74a3b; /* Header Merah */
            color: white; 
            text-transform: uppercase; 
            font-size: 10px; 
            text-align: center; 
            font-weight: bold;
        }
        tr:nth-child(even) { background-color: #f8f9fa; }
        
        /* Helper */
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .font-bold { font-weight: bold; }

        /* Tombol Navigasi */
        .no-print {
            background-color: #f4f4f4; padding: 10px 20px; margin-bottom: 20px;
            border-radius: 5px; border: 1px solid #ddd;
            display: flex; justify-content: space-between; align-items: center;
        }
        .btn-back { background-color: #6c757d; color: white; padding: 6px 12px; text-decoration: none; border-radius: 4px; font-weight: bold; font-size: 12px; }
        .btn-print { background-color: #e74a3b; color: white; padding: 6px 12px; border: none; border-radius: 4px; font-weight: bold; cursor: pointer; font-size: 12px; }

        @media print {
            @page { margin: 1cm; size: A4; }
            .no-print { display: none; }
            th { background-color: #eee !important; color: #000 !important; border: 1px solid #000; }
        }
    </style>
</head>
<body>

    <div class="no-print">
        <span style="font-size: 14px; font-weight: bold; color: #555;">Preview Laba Per Item</span>
        <div>
            <a href="<?= base_url('laporan') ?>" class="btn-back">Kembali</a>
            <button onclick="window.print()" class="btn-print">Cetak</button>
        </div>
    </div>

    <div class="header">
        <h1>URBAN MART</h1>
        <p>Jl. Raya Adiwerna No. 123, Tegal, Jawa Tengah</p>
        <p>Telp: (0283) 123456 | Email: info@urbanmart.com</p>
        
        <h2>Analisa Laba Penjualan (Per Item)</h2>
        <div class="periode">Periode: <?= date('d F Y', strtotime($tgl_awal)) ?> s/d <?= date('d F Y', strtotime($tgl_akhir)) ?></div>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="12%">Tanggal</th>
                <th>Nama Barang</th>
                <th width="8%">Qty</th>
                <th width="12%">Harga Jual</th>
                <th width="12%">HPP (Modal)</th>
                <th width="12%">Margin/Unit</th>
                <th width="15%">Total Laba</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1; 
            $total_laba = 0;
            if(!empty($laporan)):
                foreach($laporan as $row): 
                    $total_laba += $row['laba'];
            ?>
            <tr>
                <td class="text-center"><?= $no++; ?></td>
                <td class="text-center"><?= date('d/m/y', strtotime($row['tanggal'])); ?></td>
                <td>
                    <?= $row['nama_barang']; ?>
                    <br><span style="font-size:9px; color:#666;"><?= $row['kode_barang']; ?></span>
                </td>
                <td class="text-center"><?= $row['qty']; ?></td>
                <td class="text-right">Rp <?= number_format($row['harga_jual'], 0, ',', '.'); ?></td>
                <td class="text-right">Rp <?= number_format($row['hpp'], 0, ',', '.'); ?></td>
                <td class="text-right">Rp <?= number_format($row['harga_jual'] - $row['hpp'], 0, ',', '.'); ?></td>
                <td class="text-right font-bold" style="background-color: #ffe5e5;">
                    Rp <?= number_format($row['laba'], 0, ',', '.'); ?>
                </td>
            </tr>
            <?php endforeach; else: ?>
            <tr><td colspan="8" class="text-center" style="padding: 20px;">Tidak ada data penjualan pada periode ini.</td></tr>
            <?php endif; ?>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="7" class="text-right">TOTAL LABA KOTOR (GROSS PROFIT)</th>
                <th class="text-right">Rp <?= number_format($total_laba, 0, ',', '.'); ?></th>
            </tr>
        </tfoot>
    </table>

    <div style="margin-top: 50px; float: right; text-align: center; width: 200px;">
        <p>Adiwerna, <?= date('d F Y'); ?></p>
        <p>Admin Keuangan</p>
        <br><br><br>
        <p><b>( .......................... )</b></p>
    </div>

</body>
</html>