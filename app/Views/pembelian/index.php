<?= $this->extend('templates/main'); ?>
<?= $this->section('content'); ?>

<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">Riwayat Pembelian Stok</h1>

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
            <a href="<?= base_url('pembelian/create'); ?>" class="btn btn-primary btn-sm shadow-sm">
                <i class="fas fa-plus"></i> Pembelian Baru
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped" id="dataTable" width="100%" cellspacing="0">
                    <thead class="thead-light">
                        <tr>
                            <th width="5%" class="text-center">No</th>
                            <th>Tanggal</th>
                            <!-- Kolom Supplier Ditambahkan -->
                            <th>Supplier</th>
                            <th>Total Pembelian</th>
                            <th width="15%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1; 
                        $grand_total = 0; 
                        foreach ($pembelian as $item): 
                            $grand_total += $item['total'];
                        ?>
                        <tr>
                            <td class="text-center"><?= $no++ ?></td>
                            <td><?= date('d F Y', strtotime($item['tanggal'])) ?></td>
                            
                            <!-- Menampilkan Nama Supplier -->
                            <td>
                                <?php if(!empty($item['nama_supplier'])): ?>
                                    <span class="badge badge-info"><?= $item['nama_supplier'] ?></span>
                                <?php else: ?>
                                    <span class="badge badge-secondary">Umum</span>
                                <?php endif; ?>
                            </td>

                            <td class="text-right">Rp <?= number_format($item['total'], 0, ',', '.') ?></td>
                            <td class="text-center">
                                <a href="<?= base_url('pembelian/detail/' . $item['id_beli']); ?>" class="btn btn-info btn-sm">
                                    <i class="fas fa-eye"></i> Detail
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    
                    <tfoot class="bg-light">
                        <tr>
                            <th colspan="3" class="text-right font-weight-bold align-middle">Total Pengeluaran :</th>
                            <th class="text-right bg-danger text-white font-weight-bold align-middle">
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