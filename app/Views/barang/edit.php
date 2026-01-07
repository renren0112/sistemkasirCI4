<?= $this->extend('templates/main'); ?>
<?= $this->section('content'); ?>

<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">Edit Barang</h1>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Form Edit Barang</h6>
        </div>
        <div class="card-body">
            
            <form action="<?= base_url('barang/update/' . $barang['id_barang']); ?>" method="post">
                <?= csrf_field(); ?>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>Kode Barang</label>
                        <input type="text" class="form-control" value="<?= $barang['kode_barang']; ?>" readonly>
                    </div>
                    <div class="form-group col-md-6">
                        <label>Nama Barang</label>
                        <input type="text" name="nama_barang" class="form-control" value="<?= $barang['nama_barang']; ?>" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>Kategori</label>
                        <select name="kategori" class="form-control" required>
                            <option value="">-- Pilih Kategori --</option>
                            <?php foreach($kategori as $k): ?>
                                <option value="<?= $k ?>" <?= ($k == $barang['kategori']) ? 'selected' : '' ?>><?= $k ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <!-- INPUT SUPPLIER -->
                    <div class="form-group col-md-6">
                        <label>Supplier Utama</label>
                        <select name="id_supplier" class="form-control">
                            <option value="">-- Pilih Supplier --</option>
                            <?php foreach($suppliers as $s): ?>
                                <option value="<?= $s['id_supplier']; ?>" <?= ($s['id_supplier'] == $barang['id_supplier']) ? 'selected' : '' ?>>
                                    <?= $s['nama_supplier']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-4">
                        <label>Harga Beli</label>
                        <input type="number" name="harga_beli" class="form-control" value="<?= $barang['harga_beli']; ?>" required>
                    </div>
                    <div class="form-group col-md-4">
                        <label>Harga Jual</label>
                        <input type="number" name="harga_jual" class="form-control" value="<?= $barang['harga_jual']; ?>" required>
                    </div>
                    <div class="form-group col-md-4">
                        <label>Stok Saat Ini</label>
                        <!-- PERUBAHAN: Input stok dibuat readonly dan background abu-abu -->
                        <input type="number" class="form-control bg-light" value="<?= $barang['stok']; ?>" readonly>
                        <small class="text-danger font-weight-bold">* Stok otomatis berubah lewat Transaksi Pembelian/Penjualan.</small>
                    </div>
                </div>

                <hr>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="<?= base_url('barang'); ?>" class="btn btn-secondary">Batal</a>

            </form>
        </div>
    </div>

</div>
<?= $this->endSection(); ?>