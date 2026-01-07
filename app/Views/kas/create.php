<?= $this->extend('templates/main'); ?>
<?= $this->section('content'); ?>
<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">Tambah Transaksi Kas (Biaya/Lainnya)</h1>

    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-warning text-white">
            <h6 class="m-0 font-weight-bold">Form Transaksi Kas Manual</h6>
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

            <form action="<?= base_url('kas/store'); ?>" method="POST">
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Tanggal</label>
                            <input type="date" name="tanggal" class="form-control" value="<?= date('Y-m-d'); ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Jenis Transaksi</label>
                            <!-- Tambahkan id="jenis_transaksi" dan onchange -->
                            <select name="jenis" id="jenis_transaksi" class="form-control" required onchange="updatePilihanAkun()">
                                <option value="">-- Pilih Jenis --</option>
                                <option value="Keluar">Uang Keluar (Biaya/Beban)</option>
                                <option value="Masuk">Uang Masuk (Modal/Lainnya)</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label>Nama Akun / Keperluan</label>
                    <!-- Dropdown ini isinya akan berubah via JS -->
                    <select name="akun" id="pilihan_akun" class="form-control" required>
                        <option value="">-- Pilih Jenis Transaksi Terlebih Dahulu --</option>
                    </select>
                    <small class="text-muted">Pilih kategori biaya atau pemasukan.</small>
                </div>

                <div class="form-group">
                    <label>Catatan Tambahan (Opsional)</label>
                    <input type="text" name="catatan" class="form-control" placeholder="Contoh: Bulan Desember, Service AC, dll">
                </div>

                <div class="form-group">
                    <label>Jumlah (Rp)</label>
                    <input type="number" name="jumlah" class="form-control" placeholder="0" min="1" required>
                </div>

                <div class="text-right mt-4">
                    <a href="<?= base_url('kas'); ?>" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn btn-primary">Simpan Transaksi</button>
                </div>

            </form>
        </div>
    </div>

</div>

<!-- Script Mengganti Opsi Akun -->
<script>
    function updatePilihanAkun() {
        var jenis = document.getElementById("jenis_transaksi").value;
        var akunSelect = document.getElementById("pilihan_akun");
        
        // Kosongkan opsi lama
        akunSelect.innerHTML = "";

        var opsi = [];

        if (jenis === "Keluar") {
            // Daftar Akun Biaya (Tanpa Persediaan Barang)
            opsi = [
                "Biaya Listrik / Air / Internet",
                "Biaya Gaji Karyawan",
                "Biaya Sewa Tempat",
                "Biaya Perlengkapan Toko (ATK/Plastik)",
                "Biaya Transportasi / Bensin",
                "Biaya Pemeliharaan / Service",
                "Prive (Penarikan Pemilik)",
                "Beban Lain-lain"
            ];
        } else if (jenis === "Masuk") {
            // Daftar Akun Masuk (Tanpa Penjualan Barang)
            opsi = [
                "Setoran Modal Pemilik",
                "Pendapatan Lain-lain (Non-Dagang)",
                "Penerimaan Piutang"
            ];
        } else {
            opsi = ["-- Pilih Jenis Transaksi Terlebih Dahulu --"];
        }

        // Masukkan opsi ke dropdown
        for (var i = 0; i < opsi.length; i++) {
            var option = document.createElement("option");
            option.text = opsi[i];
            option.value = opsi[i];
            akunSelect.add(option);
        }
    }
</script>
<?= $this->endSection(); ?>