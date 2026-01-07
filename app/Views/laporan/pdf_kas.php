<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Arus Kas</title>
    <style>
        /* Reset & Base Styles */
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 11px; 
            color: #333;
            margin: 0;
            padding: 20px;
        }

        /* HEADER LAPORAN (RATA TENGAH & RAPI) */
        .header { 
            text-align: center; 
            margin-bottom: 25px; 
            border-bottom: 3px double #f6c23e; /* Garis ganda warna tema */
            padding-bottom: 15px;
            width: 100%;
        }
        .header h1 { 
            margin: 0 0 5px 0; 
            font-size: 26px; 
            text-transform: uppercase; 
            color: #f6c23e; 
            font-weight: 800;
            letter-spacing: 1px;
        }
        .header p { 
            margin: 2px 0; 
            font-size: 11px; 
            color: #555; 
        }
        /* Judul Dokumen */
        .header h2 {
            margin-top: 15px;
            margin-bottom: 5px;
            font-size: 16px;
            font-weight: 700;
            text-transform: uppercase;
            text-decoration: underline;
            color: #333;
        }
        /* Badge Periode */
        .header .periode {
            margin-top: 5px;
            font-weight: bold;
            font-size: 12px;
            color: #555;
            background-color: #fff3cd; /* Background kuning tipis */
            display: inline-block;
            padding: 4px 15px;
            border-radius: 15px;
            border: 1px solid #ffeeba;
        }

        /* TABEL JURNAL */
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 10px; 
        }
        table, th, td { 
            border: 1px solid #999; /* Border lebih tegas */
        }
        th, td { 
            padding: 6px 8px; /* Padding pas agar muat banyak */
            text-align: left; 
            vertical-align: top; 
        }
        th { 
            background-color: #f6c23e; 
            color: #ffffff; 
            text-transform: uppercase; 
            font-size: 10px; 
            text-align: center;
            font-weight: bold;
        }
        
        /* Helper Classes */
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .font-bold { font-weight: bold; }
        .no-border-bottom { border-bottom: none !important; }
        .no-border-top { border-top: none !important; }
        
        /* Tombol Navigasi */
        .no-print {
            background-color: #f8f9fa;
            border: 1px solid #ddd;
            padding: 10px 20px;
            margin-bottom: 20px;
            border-radius: 5px;
            display: flex; justify-content: space-between; align-items: center;
        }
        .btn-back { background-color: #6c757d; color: white; padding: 6px 12px; text-decoration: none; border-radius: 4px; font-weight: bold; font-size: 12px; }
        .btn-print { background-color: #f6c23e; color: white; padding: 6px 12px; border: none; border-radius: 4px; font-weight: bold; cursor: pointer; font-size: 12px; }

        @media print {
            @page { margin: 1.5cm; size: A4; }
            .no-print { display: none; }
            body { padding: 0; }
            th { background-color: #eee !important; color: #000 !important; border: 1px solid #000; }
        }
    </style>
</head>
<body>

    <div class="no-print">
        <span style="font-size: 14px; font-weight: bold; color: #555;">Preview Jurnal Kas</span>
        <div>
            <a href="<?= base_url('laporan') ?>" class="btn-back">Kembali</a>
            <button onclick="window.print()" class="btn-print">Cetak</button>
        </div>
    </div>

    <div class="header">
        <h1>URBAN MART</h1>
        <p>Jl. Raya Adiwerna No. 123, Tegal, Jawa Tengah</p>
        <p>Telp: (0283) 123456 | Email: info@urbanmart.com</p>
        
        <h2>Laporan Arus Kas (Jurnal Umum)</h2>
        <div class="periode">
            Periode: <?= date('d F Y', strtotime($tgl_awal)) ?> s/d <?= date('d F Y', strtotime($tgl_akhir)) ?>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="12%">Tanggal</th>
                <th>Keterangan / Akun</th>
                <th width="10%">Ref</th>
                <th width="15%">Debet</th>
                <th width="15%">Kredit</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1; 
            $total_debet = 0;
            $total_kredit = 0;

            if(!empty($laporan)):
                foreach($laporan as $row): 
                    
                    // LOGIKA NAMA AKUN
                    $ket = $row['keterangan'];
                    // Default nama akun lawan
                    $akun_lawan = $ket; 

                    // Standarisasi nama akun otomatis
                    if (strpos($ket, 'Penjualan Faktur') !== false) {
                        $akun_lawan = "Penjualan Barang";
                    } elseif (strpos($ket, 'Pembelian Stok') !== false) {
                        $akun_lawan = "Persediaan Barang";
                    } else if (strpos($ket, 'Modal') !== false) {
                         $akun_lawan = "Modal Disetor";
                    }

                    if ($row['jenis'] == 'Masuk') {
                        $akun_debit  = "Kas";
                        $akun_kredit = $akun_lawan; 
                        $kode_ref    = "JKM";
                        $total_debet += $row['jumlah'];
                    } else {
                        $akun_debit  = $akun_lawan; 
                        $akun_kredit = "Kas";
                        $kode_ref    = "JKK";
                        $total_kredit += $row['jumlah'];
                    }
            ?>
            <!-- Baris 1: DEBIT -->
            <tr>
                <td class="text-center no-border-bottom"><?= $no++; ?></td>
                <td class="text-center no-border-bottom"><?= date('d/m/y', strtotime($row['tanggal'])); ?></td>
                <td class="no-border-bottom">
                    <span class="font-bold"><?= $akun_debit; ?></span>
                    <?php if($akun_debit != $ket && $akun_debit == "Kas"): ?>
                        <br><span style="font-size: 9px; color: #555; font-style: italic;"><?= $ket; ?></span>
                    <?php endif; ?>
                </td>
                <td class="text-center no-border-bottom"><?= $kode_ref; ?></td>
                <td class="text-right font-bold no-border-bottom">
                    Rp <?= number_format($row['jumlah'], 0, ',', '.'); ?>
                </td>
                <td class="text-right no-border-bottom">-</td>
            </tr>

            <!-- Baris 2: KREDIT -->
            <tr>
                <td class="no-border-top"></td>
                <td class="no-border-top"></td>
                <!-- INDENTASI RAPIH: 30px -->
                <td class="no-border-top" style="padding-left: 30px;">
                    <?= $akun_kredit; ?>
                    <?php if($akun_kredit != $ket && $akun_kredit == "Kas"): ?>
                        <br><span style="font-size: 9px; color: #555; font-style: italic; padding-left: 5px;"><?= $ket; ?></span>
                    <?php endif; ?>
                </td>
                <td class="no-border-top"></td>
                <td class="text-right no-border-top">-</td>
                <td class="text-right font-bold no-border-top">
                    Rp <?= number_format($row['jumlah'], 0, ',', '.'); ?>
                </td>
            </tr>
            <?php 
                endforeach; 
            else:
            ?>
            <tr>
                <td colspan="6" class="text-center" style="padding: 20px;">Tidak ada data transaksi.</td>
            </tr>
            <?php endif; ?>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="4" class="text-right">TOTAL</th>
                <th class="text-right">Rp <?= number_format($total_debet, 0, ',', '.'); ?></th>
                <th class="text-right">Rp <?= number_format($total_kredit, 0, ',', '.'); ?></th>
            </tr>
            <tr>
                <th colspan="6" class="text-center" style="background-color: #eee; color: #000; border-top: 2px solid #555;">
                    SALDO KAS AKHIR: Rp <?= number_format($total_debet - $total_kredit, 0, ',', '.'); ?>
                </th>
            </tr>
        </tfoot>
    </table>

    <div class="signature">
        <p>Adiwerna, <?= date('d F Y'); ?></p>
        <p>Bagian Keuangan</p>
        <div class="line" style="margin-top: 60px; border-bottom: 1px solid #000; width: 150px; margin-left: auto; margin-right: auto;"></div>
        <p><b>( .......................... )</b></p>
    </div>

</body>
</html>