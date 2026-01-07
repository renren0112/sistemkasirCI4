<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Supplier</title>
    <style>
        /* Gaya CSS sama dengan laporan lain agar konsisten */
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; font-size: 11px; color: #333; margin: 0; padding: 20px; }
        .header { text-align: center; margin-bottom: 25px; border-bottom: 3px double #36b9cc; padding-bottom: 15px; } /* Warna Info Teal */
        .header h1 { margin: 0; font-size: 26px; text-transform: uppercase; color: #36b9cc; font-weight: 800; letter-spacing: 1px; }
        .header p { margin: 2px 0; font-size: 11px; color: #555; }
        .header h2 { margin-top: 10px; font-size: 16px; font-weight: 700; text-transform: uppercase; color: #333; }
        .header .periode { margin-top: 5px; font-weight: bold; font-size: 12px; color: #555; background-color: #e0f7fa; display: inline-block; padding: 4px 15px; border-radius: 15px; border: 1px solid #b2ebf2; }

        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table, th, td { border: 1px solid #999; }
        th, td { padding: 8px 10px; text-align: left; vertical-align: top; }
        th { background-color: #36b9cc; color: #ffffff; text-transform: uppercase; font-size: 10px; text-align: center; font-weight: bold; }
        tr:nth-child(even) { background-color: #f8f9fa; }
        
        .text-center { text-align: center; }
        
        .no-print { background-color: #f4f4f4; padding: 10px 20px; margin-bottom: 20px; border-radius: 5px; display: flex; justify-content: space-between; align-items: center; border: 1px solid #ddd; }
        .btn-back { background-color: #6c757d; color: white; padding: 6px 12px; text-decoration: none; border-radius: 4px; font-weight: bold; font-size: 12px; }
        .btn-print { background-color: #36b9cc; color: white; padding: 6px 12px; border: none; border-radius: 4px; font-weight: bold; cursor: pointer; font-size: 12px; }

        @media print {
            @page { margin: 1cm; size: A4; }
            .no-print { display: none; }
            th { background-color: #eee !important; color: #000 !important; border: 1px solid #000; }
        }
    </style>
</head>
<body>

    <div class="no-print">
        <span style="font-size: 14px; font-weight: bold; color: #555;">Preview Laporan Supplier</span>
        <div>
            <a href="<?= base_url('laporan') ?>" class="btn-back">Kembali</a>
            <button onclick="window.print()" class="btn-print">Cetak</button>
        </div>
    </div>

    <div class="header">
        <h1>URBAN MART</h1>
        <p>Jl. Raya Adiwerna No. 123, Tegal, Jawa Tengah</p>
        <p>Telp: (0283) 123456 | Email: info@urbanmart.com</p>
        
        <h2>Laporan Data Master Supplier</h2>
        <div class="periode">Dicetak Per Tanggal: <?= date('d F Y'); ?></div>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="25%">Nama Supplier</th>
                <th width="15%">No. Telepon</th>
                <th width="35%">Alamat</th>
                <th width="20%">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1; 
            if(!empty($supplier)):
                foreach($supplier as $s): 
            ?>
            <tr>
                <td class="text-center"><?= $no++; ?></td>
                <td><strong><?= $s['nama_supplier']; ?></strong></td>
                <td><?= $s['no_telp']; ?></td>
                <td><?= $s['alamat']; ?></td>
                <td><?= $s['keterangan']; ?></td>
            </tr>
            <?php 
                endforeach; 
            else:
            ?>
            <tr>
                <td colspan="5" class="text-center" style="padding: 20px; font-style: italic;">Belum ada data supplier.</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div style="margin-top: 50px; float: right; text-align: center; width: 200px;">
        <p>Adiwerna, <?= date('d F Y'); ?></p>
        <p>Bagian Pembelian</p>
        <br><br><br>
        <p><b>( .......................... )</b></p>
    </div>

</body>
</html>