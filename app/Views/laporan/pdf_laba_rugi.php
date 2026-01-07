<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Laba Rugi</title>
    <style>
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 12px; 
            color: #333;
            margin: 0;
            padding: 20px;
        }

        /* HEADER */
        .header { 
            text-align: center; 
            margin-bottom: 30px; 
            border-bottom: 3px double #333; 
            padding-bottom: 15px;
        }
        .header h1 { margin: 0; font-size: 26px; text-transform: uppercase; color: #333; letter-spacing: 2px; }
        .header p { margin: 2px 0; font-size: 11px; color: #555; }
        .header h2 { margin-top: 15px; margin-bottom: 5px; font-size: 18px; font-weight: 700; text-transform: uppercase; text-decoration: underline; }
        .header .periode { font-weight: bold; font-size: 13px; margin-top: 5px; }

        /* NAVIGASI */
        .no-print {
            background-color: #f4f4f4; padding: 10px 20px; margin-bottom: 20px;
            border-radius: 5px; border: 1px solid #ddd;
            display: flex; justify-content: space-between; align-items: center;
        }
        .btn-back { background-color: #6c757d; color: white; padding: 6px 12px; text-decoration: none; border-radius: 4px; font-weight: bold; }
        .btn-print { background-color: #333; color: white; padding: 6px 12px; border: none; border-radius: 4px; font-weight: bold; cursor: pointer; }

        /* STRUKTUR LAPORAN KEUANGAN */
        .financial-box { 
            width: 100%; 
            max-width: 800px; 
            margin: 0 auto; 
            border: 1px solid #000; 
            padding: 20px 40px; 
            background-color: #fff;
        }
        
        .section-title {
            font-weight: 800;
            font-size: 14px;
            text-transform: uppercase;
            border-bottom: 2px solid #000;
            margin-top: 20px;
            margin-bottom: 10px;
            padding-bottom: 5px;
            color: #000;
        }

        .row-item {
            display: flex;
            justify-content: space-between;
            padding: 5px 0;
            border-bottom: 1px dashed #ddd;
        }
        .label { padding-left: 10px; }
        .value { font-family: 'Courier New', monospace; font-weight: bold; font-size: 13px; }
        
        .subtotal {
            display: flex; justify-content: space-between;
            padding: 10px 0;
            margin-top: 5px;
            background-color: #f8f9fa;
            font-weight: bold;
            border-top: 1px solid #999;
        }

        .grand-total {
            display: flex; justify-content: space-between;
            padding: 15px 0;
            margin-top: 20px;
            border-top: 3px double #000;
            border-bottom: 3px double #000;
            font-size: 18px;
            font-weight: 800;
        }

        .profit { color: green; }
        .loss { color: red; }

        @media print {
            @page { margin: 1.5cm; size: A4; }
            .no-print { display: none; }
            .financial-box { border: none; padding: 0; }
        }
    </style>
</head>
<body>

    <div class="no-print">
        <span style="font-size: 14px; font-weight: bold;">Preview Laba Rugi</span>
        <div>
            <a href="<?= base_url('laporan') ?>" class="btn-back">Kembali</a>
            <button onclick="window.print()" class="btn-print">Cetak</button>
        </div>
    </div>

    <div class="header">
        <h1>URBAN MART</h1>
        <p>Jl. Raya Adiwerna No. 123, Tegal, Jawa Tengah</p>
        
        <h2>LAPORAN LABA RUGI (INCOME STATEMENT)</h2>
        <div class="periode">Periode: <?= date('d F Y', strtotime($tgl_awal)) ?> s/d <?= date('d F Y', strtotime($tgl_akhir)) ?></div>
    </div>

    <div class="financial-box">
        
        <!-- 1. PENDAPATAN -->
        <div class="section-title">I. PENDAPATAN (REVENUE)</div>
        <div class="row-item">
            <span class="label">Penjualan Barang (Omzet)</span>
            <span class="value">Rp <?= number_format($omzet, 0, ',', '.'); ?></span>
        </div>
        <?php if($pendapatan_lain > 0): ?>
        <div class="row-item">
            <span class="label">Pendapatan Lain-lain</span>
            <span class="value">Rp <?= number_format($pendapatan_lain, 0, ',', '.'); ?></span>
        </div>
        <?php endif; ?>
        <div class="subtotal">
            <span class="label">TOTAL PENDAPATAN</span>
            <span class="value">Rp <?= number_format($omzet + $pendapatan_lain, 0, ',', '.'); ?></span>
        </div>

        <!-- 2. HPP -->
        <div class="section-title">II. HARGA POKOK PENJUALAN (HPP)</div>
        <div class="row-item">
            <span class="label">HPP Barang Terjual</span>
            <span class="value">(Rp <?= number_format($hpp, 0, ',', '.'); ?>)</span>
        </div>
        
        <!-- LABA KOTOR -->
        <div class="subtotal" style="background-color: #e8f5e9; border-top: 1px solid #000;">
            <span class="label">LABA KOTOR (GROSS PROFIT)</span>
            <span class="value">Rp <?= number_format($laba_kotor, 0, ',', '.'); ?></span>
        </div>

        <!-- 3. BIAYA -->
        <div class="section-title">III. BIAYA OPERASIONAL (EXPENSES)</div>
        <div class="row-item">
            <span class="label">Total Biaya (Gaji, Listrik, Sewa, dll)</span>
            <span class="value">(Rp <?= number_format($biaya, 0, ',', '.'); ?>)</span>
        </div>

        <!-- LABA BERSIH -->
        <div class="grand-total">
            <span>LABA BERSIH (NET PROFIT)</span>
            <span class="value <?= ($laba_bersih >= 0) ? 'profit' : 'loss'; ?>">
                Rp <?= number_format($laba_bersih, 0, ',', '.'); ?>
            </span>
        </div>

    </div>

    <div style="margin-top: 50px; float: right; text-align: center; width: 200px;">
        <p>Adiwerna, <?= date('d F Y'); ?></p>
        <p>Pemilik Toko</p>
        <br><br><br>
        <p><b>( .......................... )</b></p>
    </div>

</body>
</html>