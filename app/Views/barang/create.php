<?= $this->extend('templates/main'); ?>
<?= $this->section('content'); ?>


<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">Tambah Barang Baru</h1>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Form Barang</h6>
        </div>
        <div class="card-body">
            
            <?php if(session()->getFlashdata('errors')): ?>
                <div class="alert alert-danger">
                    <ul>
                    <?php foreach(session()->getFlashdata('errors') as $error): ?>
                        <li><?= $error ?></li>
                    <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('barang/store'); ?>" method="post">
                <?= csrf_field(); ?>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>Kode Barang</label>
                        <input type="text" name="kode_barang" class="form-control" placeholder="Contoh: BRG001" required autofocus>
                    </div>
                    <div class="form-group col-md-6">
                        <label>Nama Barang</label>
                        <input type="text" name="nama_barang" class="form-control" placeholder="Nama Produk" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>Kategori</label>
                        <select name="kategori" class="form-control" required>
                            <option value="">-- Pilih Kategori --</option>
                            <?php foreach($kategori as $k): ?>
                                <option value="<?= $k ?>"><?= $k ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <!-- INPUT SUPPLIER -->
                    <div class="form-group col-md-6">
                        <label>Supplier Utama</label>
                        <select name="id_supplier" class="form-control">
                            <option value="">-- Pilih Supplier (Opsional) --</option>
                            <?php foreach($suppliers as $s): ?>
                                <option value="<?= $s['id_supplier']; ?>"><?= $s['nama_supplier']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-4">
                        <label>Harga Beli (Modal)</label>
                        <input type="number" name="harga_beli" class="form-control" required>
                    </div>
                    <div class="form-group col-md-4">
                        <label>Harga Jual</label>
                        <input type="number" name="harga_jual" class="form-control" required>
                    </div>
                    <div class="form-group col-md-4">
                        <label>Stok Awal</label>
                        <input type="number" name="stok" class="form-control" required>
                    </div>
                </div>

                <hr>
                <button type="submit" class="btn btn-primary">Simpan Barang</button>
                <a href="<?= base_url('barang'); ?>" class="btn btn-secondary">Batal</a>

            </form>
        </div>
    </div>

</div>
<?= $this->endSection(); ?>