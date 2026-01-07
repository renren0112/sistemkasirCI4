<?= $this->extend('templates/main'); ?>
<?= $this->section('content'); ?>

<div class="container-fluid">

    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Detail Pembelian</h1>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-success text-white">
            <h6 class="m-0 font-weight-bold">Faktur Pembelian #<?= $pembelian['id_beli']; ?></h6>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-6">
                    <table class="table table-borderless table-sm">
                        <tr>
                            <td width="150"><strong>Tanggal</strong></td>
                            <td>: <?= date('d F Y', strtotime($pembelian['tanggal'])); ?></td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="thead-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Barang</th>
                            <th class="text-right">Harga Beli</th>
                            <th class="text-center">Qty Masuk</th>
                            <th class="text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1; 
                        foreach($detail as $d): 
                        ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= $d['nama_barang']; ?> <small>(<?= $d['kode_barang']; ?>)</small></td>
                            <td class="text-right">Rp <?= number_format($d['harga_beli'], 0, ',', '.'); ?></td>
                            <td class="text-center"><?= $d['qty']; ?></td>
                            <td class="text-right">Rp <?= number_format($d['subtotal'], 0, ',', '.'); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="4" class="text-right">Total Pengeluaran</th>
                            <th class="text-right bg-warning text-dark">Rp <?= number_format($pembelian['total'], 0, ',', '.'); ?></th>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <a href="<?= base_url('pembelian'); ?>" class="btn btn-secondary mt-3">Kembali</a>
        </div>
    </div>

</div>

<?= $this->endSection(); ?>