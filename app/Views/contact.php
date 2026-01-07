<?= $this->extend('templates/main'); ?>
<?= $this->section('content'); ?>

<div class="container-fluid">
    <!-- Judul Halaman -->
    <h1 class="h3 mb-4 text-gray-800">Inbox Pesan (Dari Website)</h1>

    <!-- Pesan Sukses/Gagal -->
    <?php if(session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= session()->getFlashdata('success') ?>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    <?php endif; ?>

    <!-- Tabel Daftar Pesan -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-primary text-white">
            <h6 class="m-0 font-weight-bold">Daftar Pesan Masuk</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped" id="dataTable" width="100%" cellspacing="0">
                    <thead class="thead-dark">
                        <tr>
                            <th width="5%">No</th>
                            <th width="15%">Tanggal</th>
                            <th width="20%">Pengirim</th>
                            <th width="20%">Subjek</th>
                            <th>Isi Pesan</th>
                            <th width="10%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($contacts)): ?>
                            <?php $no = 1; foreach($contacts as $c): ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td>
                                    <!-- Format Tanggal Indonesia -->
                                    <?= date('d/m/Y H:i', strtotime($c['created_at'])); ?> WIB
                                </td>
                                <td>
                                    <strong><?= esc($c['name']) ?></strong><br>
                                    <small class="text-muted"><?= esc($c['email']) ?></small>
                                </td>
                                <td><?= esc($c['subject']) ?></td>
                                <td><?= nl2br(esc($c['message'])) ?></td>
                                <td class="text-center">
                                    <!-- Tombol Hapus -->
                                    <a href="<?= base_url('website/contact/delete/'.$c['id']) ?>" 
                                       class="btn btn-danger btn-sm" 
                                       onclick="return confirm('Yakin ingin menghapus pesan ini?')">
                                        <i class="fas fa-trash"></i> Hapus
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">
                                    <i class="fas fa-inbox fa-3x mb-3"></i><br>
                                    Belum ada pesan masuk.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<?= $this->endSection(); ?>