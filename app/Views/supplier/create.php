<?= $this->extend('templates/main'); ?>
<?= $this->section('content'); ?>

<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">Tambah Supplier Baru</h1>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Form Supplier</h6>
        </div>
        <div class="card-body">
            
            <form action="<?= base_url('supplier/store'); ?>" method="post">
                <?= csrf_field(); ?>

                <div class="form-group">
                    <label>Nama Supplier</label>
                    <input type="text" name="nama_supplier" class="form-control" required autofocus>
                </div>

                <div class="form-group">
                    <label>Nomor Telepon / WA</label>
                    <input type="text" name="no_telp" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Alamat Lengkap</label>
                    <textarea name="alamat" class="form-control" rows="3"></textarea>
                </div>

                <div class="form-group">
                    <label>Keterangan (Produk yg dijual)</label>
                    <input type="text" name="keterangan" class="form-control" placeholder="Contoh: Sembako, Plastik, ATK">
                </div>

                <hr>
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="<?= base_url('supplier'); ?>" class="btn btn-secondary">Batal</a>

            </form>
        </div>
    </div>

</div>
<?= $this->endSection(); ?>