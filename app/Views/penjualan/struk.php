<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk #<?= $transaksi['id_jual'] ?></title>
    <style>
        @page {
            margin: 0;
            size: 58mm auto; /* Ukuran fix kertas thermal 58mm */
        }
        
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Courier New', Courier, monospace; /* Font monospace agar rapi */
            font-size: 11px; /* Ukuran font pas untuk 58mm */
            width: 58mm;
            margin: 0;
            padding: 3mm 4mm; /* Padding agar tinta tidak terlalu mepet pinggir */
            color: #000;
            background-color: #fff;
        }

        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-left { text-align: left; }
        .bold { font-weight: bold; }
        
        .line {
            border-bottom: 1px dashed #000;
            margin: 6px 0;
        }
        
        table { width: 100%; border-collapse: collapse; }
        td { 
            vertical-align: top; 
            font-size: 11px;
            padding: 1px 0;
        }
        
        /* Header toko */
        h2 { margin: 0 0 2px 0; font-size: 14px; }
        .alamat { font-size: 10px; margin-bottom: 2px; }

        @media print {
            body { margin: 0; padding-top: 0; }
            /* Sembunyikan elemen browser default */
            @page { margin: 0; }
        }
    </style>
</head>
<body onload="window.print()">

    <!-- Header Struk -->
    <div class="text-center">
        <h2>URBAN MART</h2>
        <div class="alamat">Jl. Raya Adiwerna No. 123</div>
        <div class="alamat">Tegal, Jawa Tengah</div>
    </div>

    <div class="line"></div>

    <!-- Info Transaksi -->
    <table>
        <tr>
            <td>Faktur</td>
            <td class="text-right">#<?= $transaksi['id_jual'] ?></td>
        </tr>
        <tr>
            <td>Tgl</td>
            <td class="text-right"><?= date('d/m/y H:i', strtotime($transaksi['tanggal'])) ?></td>
        </tr>
        <tr>
            <td>Kasir</td>
            <td class="text-right">Admin</td>
        </tr>
    </table>

    <div class="line"></div>

    <!-- Barang -->
    <table>
        <?php 
        $total_item = 0;
        $total_bayar = 0;
        foreach($detail as $d): 
            $total_item += $d['qty'];
            $total_bayar += $d['subtotal'];
        ?>
        <!-- Nama Barang -->
        <tr>
            <td colspan="2" class="bold"><?= $d['nama_barang'] ?></td>
        </tr>
        <!-- Qty x Harga = Subtotal -->
        <tr>
            <td><?= $d['qty'] ?> x <?= number_format($d['harga_satuan'], 0, ',', '.') ?></td>
            <td class="text-right"><?= number_format($d['subtotal'], 0, ',', '.') ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <div class="line"></div>

    <!-- Total -->
    <table>
        <tr>
            <td>Total Item</td>
            <td class="text-right"><?= $total_item ?></td>
        </tr>
        <tr>
            <td class="bold" style="font-size: 12px; padding-top: 5px;">TOTAL</td>
            <td class="text-right bold" style="font-size: 12px; padding-top: 5px;">Rp <?= number_format($total_bayar, 0, ',', '.') ?></td>
        </tr>
        <tr>
            <td>Tunai</td>
            <td class="text-right">Rp <?= number_format($total_bayar, 0, ',', '.') ?></td>
        </tr>
        <tr>
            <td>Kembali</td>
            <td class="text-right">Rp 0</td>
        </tr>
    </table>

    <div class="line"></div>

    <div class="text-center" style="margin-top: 10px; font-size: 10px;">
        <div>TERIMA KASIH</div>
        <div>Barang yg sudah dibeli</div>
        <div>tidak dapat ditukar/dikembalikan</div>
    </div>

</body>
</html>