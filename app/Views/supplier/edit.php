<?= $this->extend('templates/main'); ?>
<?= $this->section('content'); ?>
<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">Edit Supplier</h1>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Form Edit Supplier</h6>
        </div>
        <div class="card-body">
            
            <form action="<?= base_url('supplier/update/' . $supplier['id_supplier']); ?>" method="post">
                <?= csrf_field(); ?>

                <div class="form-group">
                    <label>Nama Supplier</label>
                    <input type="text" name="nama_supplier" class="form-control" value="<?= $supplier['nama_supplier']; ?>" required>
                </div>

                <div class="form-group">
                    <label>Nomor Telepon</label>
                    <input type="text" name="no_telp" class="form-control" value="<?= $supplier['no_telp']; ?>" required>
                </div>

                <div class="form-group">
                    <label>Alamat</label>
                    <textarea name="alamat" class="form-control" rows="3"><?= $supplier['alamat']; ?></textarea>
                </div>

                <div class="form-group">
                    <label>Keterangan</label>
                    <input type="text" name="keterangan" class="form-control" value="<?= $supplier['keterangan']; ?>">
                </div>

                <hr>
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="<?= base_url('supplier'); ?>" class="btn btn-secondary">Batal</a>

            </form>
        </div>
    </div>

</div>
<?= $this->endSection(); ?>