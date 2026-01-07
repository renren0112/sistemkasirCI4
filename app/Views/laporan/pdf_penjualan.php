<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan</title>
    <style>
        /* Reset & Base Styles */
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 12px; 
            color: #333;
            margin: 0;
            padding: 20px;
        }

        /* Header Laporan yang Lebih Profesional */
        .header { 
            text-align: center; 
            margin-bottom: 20px; 
            border-bottom: 3px double #4e73df; /* Garis ganda agar lebih elegan */
            padding-bottom: 15px;
        }
        .header h1 { 
            margin: 0; 
            font-size: 28px; /* Lebih besar */
            text-transform: uppercase; 
            color: #4e73df; /* Warna biru tema */
            font-weight: 800;
            letter-spacing: 2px;
        }
        .header h2 {
            margin: 5px 0 0 0;
            font-size: 16px;
            font-weight: 600;
            color: #555;
            text-transform: uppercase;
        }
        .header p { 
            margin: 2px 0; 
            font-size: 11px;
            color: #777;
        }
        .header .periode {
            margin-top: 10px;
            font-weight: bold;
            font-size: 13px;
            color: #333;
            background-color: #f8f9fa;
            display: inline-block;
            padding: 5px 15px;
            border-radius: 15px;
            border: 1px solid #ddd;
        }

        /* Tabel Rapih */
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 20px; 
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.05);
        }
        table, th, td { border: 1px solid #ddd; }
        th, td { padding: 12px 15px; text-align: left; }
        th { 
            background-color: #4e73df; 
            color: #ffffff; 
            text-transform: uppercase;
            font-size: 11px;
            letter-spacing: 1px;
        }
        tr:nth-child(even) { background-color: #f8f9fa; }

        /* Utilities */
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .font-bold { font-weight: bold; }

        /* Tanda Tangan */
        .signature {
            margin-top: 50px;
            float: right;
            text-align: center;
            width: 200px;
        }
        .signature p { margin: 5px 0; }
        .signature .line {
            border-bottom: 1px solid #333;
            margin-top: 60px;
            margin-bottom: 5px;
        }

        /* Tombol Navigasi */
        .no-print {
            background-color: #f4f4f4; /* Ubah jadi warna terang */
            color: #333;
            padding: 10px 20px;
            /* Hapus position fixed agar tidak menutupi header */
            margin-bottom: 20px; 
            border-radius: 5px;
            display: flex; justify-content: space-between; align-items: center;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .btn-back {
            background-color: #6c757d; color: white; padding: 8px 15px; text-decoration: none; border-radius: 4px; font-weight: bold; font-size: 12px;
        }
        .btn-print {
            background-color: #4e73df; color: white; padding: 8px 15px; border: none; border-radius: 4px; font-weight: bold; cursor: pointer; font-size: 12px; margin-left: 10px;
        }
        .btn-print:hover { background-color: #2e59d9; }

        @media print {
            @page { margin: 1cm; size: A4; }
            body { padding: 0; -webkit-print-color-adjust: exact; }
            .no-print { display: none; }
            table { box-shadow: none; }
            th { background-color: #ddd !important; color: #000 !important; }
            .header h1 { color: #000; }
            .header { border-bottom: 2px solid #000; }
        }
    </style>
</head>
<body>

    <!-- Tombol Navigasi (Sekarang tidak menutupi header) -->
    <div class="no-print">
        <span style="font-size: 16px; font-weight: bold;">Preview Laporan Penjualan</span>
        <div>
            <a href="<?= base_url('laporan') ?>" class="btn-back">Kembali</a>
            <button onclick="window.print()" class="btn-print">Cetak</button>
        </div>
    </div>

    <!-- Spacer sudah tidak dibutuhkan lagi -->

    <div class="header">
        <h1>URBAN MART</h1>
        <p>Jl. Raya Adiwerna No. 123, Tegal, Jawa Tengah</p>
        <p>Telp: (0283) 123456 | Email: info@urbanmart.com</p>
        
        <h2>Laporan Transaksi Penjualan</h2>
        <div class="periode">
            Periode: <?= date('d F Y', strtotime($tgl_awal)) ?> s/d <?= date('d F Y', strtotime($tgl_akhir)) ?>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center" width="5%">No</th>
                <th width="15%">Tanggal</th>
                <th>Nama Barang</th>
                <th class="text-right" width="15%">Harga Satuan</th>
                <th class="text-center" width="10%">Qty</th>
                <th class="text-right" width="20%">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1; 
            $total_omzet = 0;
            if(!empty($laporan)):
                foreach($laporan as $row): 
                    $total_omzet += $row['subtotal'];
            ?>
            <tr>
                <td class="text-center"><?= $no++; ?></td>
                <td><?= date('d/m/Y', strtotime($row['tanggal'])); ?></td>
                <td><?= $row['nama_barang']; ?></td>
                <td class="text-right">Rp <?= number_format($row['harga_satuan'], 0, ',', '.'); ?></td>
                <td class="text-center"><?= $row['qty']; ?></td>
                <td class="text-right">Rp <?= number_format($row['subtotal'], 0, ',', '.'); ?></td>
            </tr>
            <?php 
                endforeach; 
            else:
            ?>
            <tr>
                <td colspan="6" class="text-center" style="padding: 20px; color: #777; font-style: italic;">
                    Tidak ada data penjualan pada periode ini.
                </td>
            </tr>
            <?php endif; ?>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="5" class="text-right" style="font-size: 13px;">TOTAL PENDAPATAN</th>
                <th class="text-right" style="font-size: 13px;">Rp <?= number_format($total_omzet, 0, ',', '.'); ?></th>
            </tr>
        </tfoot>
    </table>

    <div class="signature">
        <p>Adiwerna, <?= date('d F Y'); ?></p>
        <p>Mengetahui, Admin Toko</p>
        <div class="line"></div>
        <p><b>( .......................... )</b></p>
    </div>

</body>
</html>