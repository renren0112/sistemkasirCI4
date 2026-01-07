<?= $this->extend('templates/main'); ?>
<?= $this->section('content'); ?>
<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">Riwayat Penjualan</h1>

    <?php if(session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= session()->getFlashdata('success') ?>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    <?php endif; ?>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <a href="<?= base_url('penjualan/create'); ?>" class="btn btn-primary btn-sm shadow-sm">
                <i class="fas fa-plus"></i> Transaksi Baru
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped" id="dataTable" width="100%" cellspacing="0">
                    <thead class="thead-light">
                        <tr>
                            <th width="5%" class="text-center">No</th>
                            <th>Tanggal</th>
                            <th>Total Transaksi</th>
                            <th width="15%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1; 
                        $grand_total = 0; // Variabel penampung total
                        
                        foreach ($penjualan as $p): 
                            $grand_total += $p['total']; // Jumlahkan
                        ?>
                        <tr>
                            <td class="text-center"><?= $no++ ?></td>
                            <td><?= date('d F Y', strtotime($p['tanggal'])) ?></td>
                            <td class="text-right">Rp <?= number_format($p['total'], 0, ',', '.') ?></td>
                            <td class="text-center">
                                <a href="<?= base_url('penjualan/detail/' . $p['id_jual']); ?>" class="btn btn-info btn-sm">
                                    <i class="fas fa-eye"></i> Detail
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    
                    <!-- FOOTER TOTAL -->
                    <tfoot class="bg-light">
                        <tr>
                            <th colspan="2" class="text-right font-weight-bold align-middle">Total Pendapatan :</th>
                            <th class="text-right bg-success text-white font-weight-bold align-middle">
                                Rp <?= number_format($grand_total, 0, ',', '.') ?>
                            </th>
                            <th></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

</div>
<?= $this->endSection(); ?>