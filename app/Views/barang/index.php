<?= $this->extend('templates/main'); ?>
<?= $this->section('content'); ?>

<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">Data Stok Barang</h1>

    <?php if(session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= session()->getFlashdata('success') ?>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    <?php endif; ?>

    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Barang & Aset</h6>
            <a href="<?= base_url('barang/create'); ?>" class="btn btn-primary btn-sm shadow-sm">
                <i class="fas fa-plus"></i> Tambah Barang
            </a>
        </div>
        <div class="card-body">
            
            <!-- Pencarian Server Side -->
            <form action="<?= base_url('barang'); ?>" method="get" class="form-inline mb-3">
                <input type="text" name="search" class="form-control form-control-sm mr-2" placeholder="Cari nama/kode/kategori/supplier..." value="<?= esc($keyword ?? '') ?>">
                <button type="submit" class="btn btn-primary btn-sm">
                    <i class="fas fa-search"></i> Cari
                </button>
                <?php if(!empty($keyword)): ?>
                    <a href="<?= base_url('barang'); ?>" class="btn btn-secondary btn-sm ml-2">
                        <i class="fas fa-redo"></i> Reset
                    </a>
                <?php endif; ?>
            </form>

            <?php if(!empty($keyword)): ?>
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> 
                    Menampilkan hasil pencarian untuk: <strong><?= esc($keyword); ?></strong>
                    <?php if(isset($pager) && method_exists($pager, 'getDetails')): ?>
                        <?php $details = $pager->getDetails('barang'); ?>
                        (<?= $details['total'] ?? 0; ?> data ditemukan)
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="table table-bordered table-hover table-sm" width="100%" cellspacing="0" style="font-size: 0.9rem;">
                    <thead class="thead-light">
                        <tr>
                            <th width="5%" class="text-center align-middle">No</th>
                            <th class="align-middle">Kode</th>
                            <th class="align-middle">Nama Barang</th>
                            <th class="align-middle">Supplier</th> 
                            <th class="text-center align-middle">Stok</th>
                            <th class="text-right align-middle">Harga Beli</th>
                            <th class="text-right align-middle bg-light text-primary font-weight-bold">Total Aset</th>
                            <th class="text-right align-middle">Harga Jual</th>
                            <th width="10%" class="text-center align-middle">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(count($barang) > 0): ?>
                            <?php 
                            // Hitung nomor urut berdasarkan halaman
                            $currentPage = 1;
                            if(isset($pager) && method_exists($pager, 'getCurrentPage')) {
                                $currentPage = $pager->getCurrentPage('barang');
                            }
                            $no = 1 + (10 * ($currentPage - 1)); 
                            
                            $total_stok = 0;
                            $total_aset_beli = 0; 
                            $total_aset_jual = 0; 

                            foreach ($barang as $b): 
                                $total_stok += $b['stok'];
                                $nilai_aset_item = $b['stok'] * $b['harga_beli']; 
                                $total_aset_beli += $nilai_aset_item;
                                $total_aset_jual += ($b['stok'] * $b['harga_jual']);

                                $stok = $b['stok'];
                                if ($stok <= 10) {
                                    $badge_class = 'badge-danger'; 
                                } elseif ($stok <= 50) {
                                    $badge_class = 'badge-warning';
                                } else {
                                    $badge_class = 'badge-success'; 
                                }
                            ?>
                            <tr>
                                <td class="text-center align-middle"><?= $no++; ?></td>
                                <td class="align-middle">
                                    <span class="badge <?= $badge_class; ?>">
                                        <?= esc($b['kode_barang']); ?>
                                    </span>
                                </td>
                                <td class="align-middle">
                                    <?= esc($b['nama_barang']); ?><br>
                                    <small class="text-muted"><?= esc($b['kategori']); ?></small>
                                </td>
                                <td class="align-middle">
                                    <?php if(!empty($b['nama_supplier'])): ?>
                                        <span class="badge badge-info"><?= esc($b['nama_supplier']); ?></span>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center align-middle">
                                    <span class="badge <?= $badge_class; ?>">
                                        <?= number_format($b['stok']); ?>
                                    </span>
                                </td>
                                <td class="text-right align-middle">Rp <?= number_format($b['harga_beli'], 0, ',', '.'); ?></td>
                                <td class="text-right align-middle font-weight-bold text-primary" style="background-color: #f8f9fc;">
                                    Rp <?= number_format($nilai_aset_item, 0, ',', '.'); ?>
                                </td>
                                <td class="text-right align-middle">Rp <?= number_format($b['harga_jual'], 0, ',', '.'); ?></td>
                                <td class="text-center align-middle">
                                    <a href="<?= base_url('barang/edit/' . $b['id_barang']); ?>" class="btn btn-warning btn-sm p-1" title="Edit">
                                        <i class="fas fa-edit fa-xs"></i>
                                    </a>
                                    <button onclick="confirmDelete('<?= $b['id_barang'] ?>', '<?= esc($b['nama_barang']) ?>')" class="btn btn-danger btn-sm p-1" title="Hapus">
                                        <i class="fas fa-trash fa-xs"></i>
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="9" class="text-center">
                                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                    <p class="text-muted">
                                        <?= !empty($keyword) ? 'Data tidak ditemukan' : 'Belum ada data barang'; ?>
                                    </p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                    
                    <?php if(count($barang) > 0): ?>
                    <tfoot class="bg-light" style="font-size: 0.85rem;">
                        <tr>
                            <th colspan="4" class="text-right align-middle font-weight-bold">Total Keseluruhan :</th>
                            <th class="text-center align-middle bg-info text-white">
                                <?= number_format($total_stok); ?>
                            </th>
                            <th class="text-center align-middle">-</th>
                            <th class="text-right align-middle bg-primary text-white">
                                <small>Total Modal</small><br>
                                Rp <?= number_format($total_aset_beli, 0, ',', '.'); ?>
                            </th>
                            <th class="text-right align-middle bg-success text-white">
                                <small>Potensi Omzet</small><br>
                                Rp <?= number_format($total_aset_jual, 0, ',', '.'); ?>
                            </th>
                            <th></th>
                        </tr>
                        <tr>
                            <th colspan="7" class="text-right align-middle font-weight-bold">
                                Estimasi Profit Bersih (Jika Terjual Semua) :
                            </th>
                            <th class="text-right align-middle bg-warning text-dark font-weight-bold" style="font-size: 1.1em;">
                                Rp <?= number_format($total_aset_jual - $total_aset_beli, 0, ',', '.'); ?>
                            </th>
                            <th></th>
                        </tr>
                    </tfoot>
                    <?php endif; ?>
                </table>
            </div>
            
            <!-- Pagination -->
            <?php if(count($barang) > 0 && isset($pager)): ?>
                <div class="row mt-3">
                    <div class="col-md-6">
                        <?php if(method_exists($pager, 'getDetails')): ?>
                            <?php 
                            $details = $pager->getDetails('barang');
                            $currentPage = $pager->getCurrentPage('barang');
                            $perPage = $pager->getPerPage('barang');
                            $total = $details['total'] ?? 0;
                            
                            $start = (($currentPage - 1) * $perPage) + 1;
                            $end = min($currentPage * $perPage, $total);
                            ?>
                            <p class="text-muted">
                                Menampilkan <?= $start; ?> sampai <?= $end; ?> dari <?= $total; ?> data
                            </p>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-6">
                        <?= $pager->links('barang', 'bootstrap_pagination'); ?>
                    </div>
                </div>
            <?php endif; ?>

            <div class="mt-2 small text-muted">
                <span class="mr-3"><i class="fas fa-circle text-danger"></i> Stok Kritis (<= 10)</span>
                <span class="mr-3"><i class="fas fa-circle text-warning"></i> Stok Menipis (11-50)</span>
                <span><i class="fas fa-circle text-success"></i> Stok Aman (> 50)</span>
            </div>
        </div>
    </div>

</div>

<script>
function confirmDelete(id, nama) {
    if (confirm('Apakah Anda yakin ingin menghapus barang "' + nama + '"?')) {
        window.location.href = '<?= base_url('/barang/delete/') ?>' + id;
    }
}
</script>

<?= $this->endSection(); ?>