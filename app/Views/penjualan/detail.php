<?= $this->extend('templates/main'); ?>
<?= $this->section('content'); ?>

<div class="container-fluid">

    <!-- Judul & Tombol Kembali -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Detail Transaksi</h1>
        <a href="<?= base_url('penjualan'); ?>" class="btn btn-secondary btn-sm shadow-sm">
            <i class="fas fa-arrow-left"></i> Kembali ke Daftar
        </a>
    </div>

    <!-- Card Utama -->
    <div class="card shadow mb-4">
        <!-- Header Card: Warna Biru -->
        <div class="card-header py-3 bg-primary d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-white">
                <i class="fas fa-file-invoice-dollar mr-2"></i>Faktur #<?= $transaksi['id_jual']; ?>
            </h6>
            <span class="badge badge-light text-primary px-3 py-2">
                <?= date('d F Y', strtotime($transaksi['tanggal'])); ?>
            </span>
        </div>
        
        <div class="card-body">
            
            <!-- Tabel Rincian -->
            <div class="table-responsive">
                <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                    <thead class="bg-light text-dark">
                        <tr>
                            <!-- Lebar kolom diatur agar proporsional -->
                            <th style="width: 5%; text-align: center;">No</th>
                            <th style="width: 40%;">Nama Barang</th>
                            <th style="width: 20%; text-align: right;">Harga Satuan</th>
                            <th style="width: 10%; text-align: center;">Qty</th>
                            <th style="width: 25%; text-align: right;">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1; 
                        $grand_total = 0;
                        if(!empty($detail)):
                            foreach($detail as $d): 
                                $grand_total += $d['subtotal'];
                        ?>
                        <tr>
                            <td class="text-center align-middle"><?= $no++; ?></td>
                            <td class="align-middle">
                                <!-- Menampilkan Nama Barang -->
                                <span class="font-weight-bold text-dark"><?= $d['nama_barang']; ?></span>
                                <br>
                                <small class="text-muted">Kode: <?= $d['kode_barang'] ?? '-' ?></small>
                            </td>
                            <td class="text-right align-middle">Rp <?= number_format($d['harga_satuan'], 0, ',', '.'); ?></td>
                            <td class="text-center align-middle">
                                <span class="badge badge-secondary" style="font-size: 14px;"><?= $d['qty']; ?></span>
                            </td>
                            <td class="text-right align-middle font-weight-bold text-gray-800">
                                Rp <?= number_format($d['subtotal'], 0, ',', '.'); ?>
                            </td>
                        </tr>
                        <?php 
                            endforeach; 
                        else:
                        ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted font-italic">Detail barang tidak ditemukan.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                    
                    <!-- Footer Total yang Lebih Tegas -->
                    <tfoot class="bg-light">
                        <tr>
                            <td colspan="4" class="text-right align-middle text-uppercase font-weight-bold" style="font-size: 14px;">
                                Total Pembayaran :
                            </td>
                            <td class="text-right bg-primary text-white font-weight-bold" style="font-size: 16px;">
                                Rp <?= number_format($grand_total, 0, ',', '.'); ?>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
            
            <hr>
            
            <!-- Tombol Aksi di Bawah -->
            <div class="row">
                <div class="col-md-6 text-muted font-italic">
                    <small>* Barang yang sudah dibeli tidak dapat ditukar atau dikembalikan.</small>
                </div>
                <div class="col-md-6 text-right">
                    <!-- Tombol Cetak Struk -->
                    <a href="<?= base_url('penjualan/cetak_struk/' . $transaksi['id_jual']); ?>" target="_blank" class="btn btn-warning shadow-sm px-4">
                        <i class="fas fa-print mr-2"></i> Cetak Struk
                    </a>
                </div>
            </div>

        </div>
    </div>

</div>


<?= $this->endSection(); ?>