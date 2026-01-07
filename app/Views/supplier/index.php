<?= $this->extend('templates/main'); ?>
<?= $this->section('content'); ?>
<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">Data Supplier</h1>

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
            <div class="row">
                <div class="col-md-6">
                    <a href="<?= base_url('supplier/create'); ?>" class="btn btn-primary btn-sm shadow-sm">
                        <i class="fas fa-plus"></i> Tambah Supplier
                    </a>
                </div>
                <div class="col-md-6">
                    <form action="" method="get" class="form-inline float-right">
                        <div class="input-group">
                            <input type="text" class="form-control form-control-sm" name="keyword" 
                                   placeholder="Cari supplier..." value="<?= esc($keyword ?? ''); ?>" 
                                   autocomplete="off">
                            <div class="input-group-append">
                                <button class="btn btn-primary btn-sm" type="submit">
                                    <i class="fas fa-search"></i> Cari
                                </button>
                            </div>
                        </div>
                        <?php if(!empty($keyword)): ?>
                            <a href="<?= base_url('supplier'); ?>" class="btn btn-secondary btn-sm ml-2">
                                <i class="fas fa-redo"></i> Reset
                            </a>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>
        <div class="card-body">
            <?php if(!empty($keyword)): ?>
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> 
                    Menampilkan hasil pencarian untuk: <strong><?= esc($keyword); ?></strong>
                    <?php if(isset($pager) && method_exists($pager, 'getDetails')): ?>
                        <?php $details = $pager->getDetails('supplier'); ?>
                        (<?= $details['total'] ?? 0; ?> data ditemukan)
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            
            <div class="table-responsive">
                <table class="table table-bordered table-striped" width="100%" cellspacing="0">
                    <thead class="thead-light">
                        <tr>
                            <th width="5%">No</th>
                            <th>Nama Supplier</th>
                            <th>No Telp</th>
                            <th>Alamat</th>
                            <th>Keterangan</th>
                            <th width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(count($supplier) > 0): ?>
                            <?php 
                            // Hitung nomor urut berdasarkan halaman
                            $currentPage = 1;
                            if(isset($pager) && method_exists($pager, 'getCurrentPage')) {
                                $currentPage = $pager->getCurrentPage('supplier');
                            }
                            $no = 1 + (10 * ($currentPage - 1)); 
                            
                            foreach ($supplier as $s): 
                            ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><strong><?= esc($s['nama_supplier']); ?></strong></td>
                                <td><?= esc($s['no_telp']); ?></td>
                                <td><?= esc($s['alamat']); ?></td>
                                <td><?= esc($s['keterangan']); ?></td>
                                <td>
                                    <a href="<?= base_url('supplier/edit/' . $s['id_supplier']); ?>" 
                                       class="btn btn-warning btn-sm" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="<?= base_url('supplier/delete/' . $s['id_supplier']); ?>" 
                                          method="post" class="d-inline" 
                                          onsubmit="return confirm('Hapus supplier ini?');">
                                        <?= csrf_field(); ?>
                                        <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center">
                                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                    <p class="text-muted">
                                        <?= !empty($keyword) ? 'Data tidak ditemukan' : 'Belum ada data supplier'; ?>
                                    </p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <?php if(count($supplier) > 0 && isset($pager)): ?>
                <div class="row mt-3">
                    <div class="col-md-6">
                        <?php if(method_exists($pager, 'getDetails')): ?>
                            <?php 
                            $details = $pager->getDetails('supplier');
                            $currentPage = $pager->getCurrentPage('supplier');
                            $perPage = $pager->getPerPage('supplier');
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
                        <?= $pager->links('supplier', 'bootstrap_pagination'); ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

</div>
<?= $this->endSection(); ?>