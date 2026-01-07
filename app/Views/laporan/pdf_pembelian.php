<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pembelian</title>
    <style>
        /* Reset & Base Styles */
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 12px; 
            color: #333;
            margin: 0;
            padding: 20px;
        }

        /* Header Laporan */
        .header { 
            text-align: center; 
            margin-bottom: 20px; 
            border-bottom: 3px double #1cc88a; 
            padding-bottom: 15px;
        }
        .header h1 { 
            margin: 0; 
            font-size: 28px; 
            text-transform: uppercase; 
            color: #1cc88a; 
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
            background-color: #1cc88a; 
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
        .signature .line {
            border-bottom: 1px solid #333;
            margin-top: 60px;
            margin-bottom: 5px;
        }

        /* Tombol Navigasi */
        .no-print {
            background-color: #f4f4f4;
            color: #333;
            padding: 10px 20px;
            margin-bottom: 20px;
            border-radius: 5px;
            display: flex; justify-content: space-between; align-items: center;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .btn-back {
            background-color: #6c757d; color: white; padding: 8px 15px; text-decoration: none; border-radius: 4px; font-weight: bold; font-size: 12px;
        }
        .btn-print {
            background-color: #1cc88a; color: white; padding: 8px 15px; border: none; border-radius: 4px; font-weight: bold; cursor: pointer; font-size: 12px; margin-left: 10px;
        }
        .btn-print:hover { background-color: #17a673; }

        @media print {
            @page { margin: 1cm; size: A4; }
            body { padding: 0; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .no-print { display: none; }
            table { box-shadow: none; }
            th { background-color: #ddd !important; color: #000 !important; }
            .header h1 { color: #000; }
            .header { border-bottom: 2px solid #000; }
        }
    </style>
</head>
<body>

    <div class="no-print">
        <span style="font-size: 16px; font-weight: bold;">Preview Laporan Pembelian</span>
        <div>
            <a href="<?= base_url('laporan') ?>" class="btn-back">Kembali</a>
            <button onclick="window.print()" class="btn-print">Cetak</button>
        </div>
    </div>

    <div class="header">
        <h1>TOKO MAKMUR</h1>
        <p>Jl. Raya Adiwerna No. 123, Tegal, Jawa Tengah</p>
        <p>Telp: (0283) 123456 | Email: info@urbanmart.com</p>
        
        <h2>Laporan Pembelian Barang (Stok Masuk)</h2>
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
                <th>Supplier</th>
                <th class="text-center" width="10%">Qty Masuk</th>
                <th class="text-right" width="20%">Total Pembelian</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1; 
            $total_beli = 0;
            if(!empty($laporan)):
                foreach($laporan as $row): 
                    // PERBAIKAN: Gunakan 'subtotal' karena ini adalah detail item
                    $total_beli += $row['subtotal'];
            ?>
            <tr>
                <td class="text-center"><?= $no++; ?></td>
                <td><?= date('d/m/Y', strtotime($row['tanggal'])); ?></td>
                <td>
                    <?= $row['nama_barang']; ?>
                    <br><span style="font-size: 10px; color: #666;"><?= $row['kode_barang']; ?></span>
                </td>
                <td><?= $row['nama_supplier'] ?? 'Umum'; ?></td>
                <td class="text-center"><?= $row['qty']; ?> Unit</td>
                <!-- PERBAIKAN: Tampilkan subtotal -->
                <td class="text-right">Rp <?= number_format($row['subtotal'], 0, ',', '.'); ?></td>
            </tr>
            <?php 
                endforeach; 
            else:
            ?>
            <tr>
                <td colspan="6" class="text-center" style="padding: 20px; color: #777; font-style: italic;">
                    Tidak ada data pembelian pada periode ini.
                </td>
            </tr>
            <?php endif; ?>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="5" class="text-right" style="font-size: 13px;">TOTAL PENGELUARAN</th>
                <th class="text-right" style="font-size: 13px;">Rp <?= number_format($total_beli, 0, ',', '.'); ?></th>
            </tr>
        </tfoot>
    </table>

    <div class="signature">
        <p>Adiwerna, <?= date('d F Y'); ?></p>
        <p>Bagian Gudang</p>
        <div class="line"></div>
        <p><b>( .......................... )</b></p>
    </div>

</body>
</html>