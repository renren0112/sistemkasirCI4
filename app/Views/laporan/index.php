<?= $this->extend('templates/main'); ?>
<?= $this->section('content'); ?>

<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">Menu Laporan</h1>

    <!-- BARIS 1 -->
    <div class="row">
        <!-- 1. Penjualan -->
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center mb-3">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Laporan Penjualan</div>
                        </div>
                        <div class="col-auto"><i class="fas fa-shopping-cart fa-2x text-gray-300"></i></div>
                    </div>
                    <form action="<?= base_url('laporan/cetak_penjualan'); ?>" method="post" target="_blank">
                        <div class="form-group mb-2">
                            <label class="small">Dari</label>
                            <input type="date" name="tgl_awal" class="form-control form-control-sm" value="<?= date('Y-m-01'); ?>" required>
                        </div>
                        <div class="form-group mb-2">
                            <label class="small">Sampai</label>
                            <input type="date" name="tgl_akhir" class="form-control form-control-sm" value="<?= date('Y-m-d'); ?>" required>
                        </div>
                        <!-- FILTER BARANG -->
                        <div class="form-group mb-2">
                            <label class="small">Filter Barang (Opsional)</label>
                            <select name="id_barang" class="form-control form-control-sm select2">
                                <option value="">-- Semua Barang --</option>
                                <?php foreach($barang as $b): ?>
                                    <option value="<?= $b['id_barang']; ?>"><?= $b['nama_barang']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm btn-block"><i class="fas fa-print"></i> Cetak</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- 2. Pembelian -->
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center mb-3">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Laporan Pembelian</div>
                        </div>
                        <div class="col-auto"><i class="fas fa-truck fa-2x text-gray-300"></i></div>
                    </div>
                    <form action="<?= base_url('laporan/cetak_pembelian'); ?>" method="post" target="_blank">
                        <div class="form-group mb-2"><label class="small">Dari</label><input type="date" name="tgl_awal" class="form-control form-control-sm" value="<?= date('Y-m-01'); ?>" required></div>
                        <div class="form-group mb-2"><label class="small">Sampai</label><input type="date" name="tgl_akhir" class="form-control form-control-sm" value="<?= date('Y-m-d'); ?>" required></div>
                        <!-- FILTER BARANG -->
                        <div class="form-group mb-2">
                            <label class="small">Filter Barang (Opsional)</label>
                            <select name="id_barang" class="form-control form-control-sm">
                                <option value="">-- Semua Barang --</option>
                                <?php foreach($barang as $b): ?>
                                    <option value="<?= $b['id_barang']; ?>"><?= $b['nama_barang']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-success btn-sm btn-block"><i class="fas fa-print"></i> Cetak</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- 3. Arus Kas -->
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center mb-3">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Laporan Keuangan</div>
                        </div>
                        <div class="col-auto"><i class="fas fa-wallet fa-2x text-gray-300"></i></div>
                    </div>
                    <form action="<?= base_url('laporan/cetak_kas'); ?>" method="post" target="_blank">
                        <div class="form-group mb-2"><label class="small">Dari</label><input type="date" name="tgl_awal" class="form-control form-control-sm" value="<?= date('Y-m-01'); ?>" required></div>
                        <div class="form-group mb-2"><label class="small">Sampai</label><input type="date" name="tgl_akhir" class="form-control form-control-sm" value="<?= date('Y-m-d'); ?>" required></div>
                        <div class="form-group mb-2" style="visibility: hidden;">
                             <label class="small">Spacer</label>
                             <input type="text" class="form-control form-control-sm">
                        </div>
                        <button type="submit" class="btn btn-warning btn-sm btn-block"><i class="fas fa-print"></i> Cetak</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- 4. Supplier -->
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center mb-3">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Data Master</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">Data Supplier</div>
                        </div>
                        <div class="col-auto"><i class="fas fa-users fa-2x text-gray-300"></i></div>
                    </div>
                    <p class="small text-muted mb-4">Cetak daftar seluruh supplier.</p>
                    <div style="height: 68px;"></div> <!-- Spacer -->
                    <form action="<?= base_url('laporan/cetak_supplier'); ?>" method="post" target="_blank">
                        <button type="submit" class="btn btn-info btn-sm btn-block"><i class="fas fa-print"></i> Cetak Daftar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- BARIS 2 -->
    <div class="row">
        <!-- 5. Laba Per Item -->
        <div class="col-lg-6 col-md-12 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center mb-3">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Analisa Laba Per Item</div>
                        </div>
                        <div class="col-auto"><i class="fas fa-chart-pie fa-2x text-gray-300"></i></div>
                    </div>
                    <form action="<?= base_url('laporan/cetak_laba_item'); ?>" method="post" target="_blank" class="form-inline">
                        <input type="date" name="tgl_awal" class="form-control form-control-sm mr-2 mb-2" value="<?= date('Y-m-01'); ?>" required>
                        <span class="mr-2 mb-2">-</span>
                        <input type="date" name="tgl_akhir" class="form-control form-control-sm mr-2 mb-2" value="<?= date('Y-m-d'); ?>" required>
                        <!-- FILTER BARANG JUGA DISINI -->
                        <select name="id_barang" class="form-control form-control-sm mr-2 mb-2">
                            <option value="">-- Semua Barang --</option>
                            <?php foreach($barang as $b): ?>
                                <option value="<?= $b['id_barang']; ?>"><?= $b['nama_barang']; ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" class="btn btn-danger btn-sm mb-2 px-3"><i class="fas fa-print"></i> Cetak</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- 6. Laba Rugi -->
        <div class="col-lg-6 col-md-12 mb-4">
            <div class="card border-left-dark shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center mb-3">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-dark text-uppercase mb-1">Laporan Laba Rugi</div>
                        </div>
                        <div class="col-auto"><i class="fas fa-balance-scale fa-2x text-gray-300"></i></div>
                    </div>
                    <form action="<?= base_url('laporan/cetak_laba_rugi'); ?>" method="post" target="_blank" class="form-inline">
                        <input type="date" name="tgl_awal" class="form-control form-control-sm mr-2 mb-2" value="<?= date('Y-m-01'); ?>" required>
                        <span class="mr-2 mb-2">-</span>
                        <input type="date" name="tgl_akhir" class="form-control form-control-sm mr-2 mb-2" value="<?= date('Y-m-d'); ?>" required>
                        <button type="submit" class="btn btn-dark btn-sm mb-2 px-4"><i class="fas fa-print"></i> Cetak Laba Rugi</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

</div>


<?= $this->endSection(); ?>