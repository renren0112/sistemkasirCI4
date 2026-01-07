<?= $this->extend('templates/main'); ?>
<?= $this->section('content'); ?>
<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">Input Pembelian Stok</h1>

    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-success text-white">
            <h6 class="m-0 font-weight-bold">Form Pembelian Barang</h6>
        </div>
        <div class="card-body">
            
            <?php if(session()->getFlashdata('error')): ?>
                <div class="alert alert-danger">
                    <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('pembelian/store'); ?>" method="POST">
                
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label>Tanggal</label>
                        <input type="text" class="form-control" value="<?= date('d F Y'); ?>" readonly>
                    </div>
                    
                    <!-- DROPDOWN SUPPLIER -->
                    <div class="col-md-4">
                        <label>Pilih Supplier</label>
                        <select name="id_supplier" class="form-control">
                            <option value="">-- Pilih Supplier --</option>
                            <?php foreach($suppliers as $s): ?>
                                <option value="<?= $s['id_supplier']; ?>">
                                    <?= $s['nama_supplier']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <small class="text-muted"><a href="<?= base_url('supplier/create'); ?>">+ Tambah Supplier Baru</a></small>
                    </div>
                </div>

                <hr>

                <!-- Tabel Input Dinamis (Sama seperti sebelumnya) -->
                <table class="table table-bordered" id="keranjang_beli">
                    <thead class="thead-light">
                        <tr>
                            <th width="35%">Nama Barang</th>
                            <th width="20%">Harga Beli (Satuan)</th>
                            <th width="15%">Qty (Jumlah)</th>
                            <th width="20%">Subtotal</th>
                            <th width="10%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <select name="id_barang[]" class="form-control barang-select" required onchange="updateHarga(this)">
                                    <option value="">-- Pilih Barang --</option>
                                    <?php foreach($barang as $b): ?>
                                        <option value="<?= $b['id_barang']; ?>" data-harga="<?= $b['harga_beli']; ?>">
                                            <?= $b['nama_barang']; ?> (Stok: <?= $b['stok']; ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                            <td>
                                <input type="number" name="harga_beli[]" class="form-control harga-input" placeholder="0" required onkeyup="hitungBaris(this)" onchange="hitungBaris(this)">
                            </td>
                            <td>
                                <input type="number" name="qty[]" class="form-control qty-input" value="1" min="1" required onchange="hitungBaris(this)" onkeyup="hitungBaris(this)">
                            </td>
                            <td>
                                <input type="number" class="form-control subtotal" readonly>
                            </td>
                            <td>
                                <button type="button" class="btn btn-danger btn-sm" onclick="hapusBaris(this)">Hapus</button>
                            </td>
                        </tr>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" class="text-right font-weight-bold">Total Pembayaran</td>
                            <td>
                                <input type="number" name="total_akhir" id="total_akhir" class="form-control font-weight-bold" readonly>
                            </td>
                            <td>
                                <button type="button" class="btn btn-success btn-sm" onclick="tambahBaris()">+ Item</button>
                            </td>
                        </tr>
                    </tfoot>
                </table>

                <div class="text-right mt-4">
                    <a href="<?= base_url('pembelian'); ?>" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan Pembelian</button>
                </div>

            </form>
        </div>
    </div>

</div>

<!-- JAVASCRIPT UNTUK HITUNG OTOMATIS -->
<script>
    function updateHarga(selectElement) {
        let selectedOption = selectElement.options[selectElement.selectedIndex];
        let hargaDatabase = selectedOption.getAttribute('data-harga');
        let row = selectElement.closest('tr');
        let inputHarga = row.querySelector('.harga-input');
        
        if(hargaDatabase) {
            inputHarga.value = hargaDatabase;
        } else {
            inputHarga.value = 0;
        }
        hitungBaris(inputHarga);
    }

    function hitungBaris(element) {
        let row = element.closest('tr');
        let harga = row.querySelector('.harga-input').value;
        let qty = row.querySelector('.qty-input').value;
        let subtotal = harga * qty;
        row.querySelector('.subtotal').value = subtotal;
        hitungGrandTotal();
    }

    function hitungGrandTotal() {
        let total = 0;
        document.querySelectorAll('.subtotal').forEach(function(input) {
            total += Number(input.value);
        });
        document.getElementById('total_akhir').value = total;
    }

    function tambahBaris() {
        let table = document.getElementById('keranjang_beli').getElementsByTagName('tbody')[0];
        let newRow = table.rows[0].cloneNode(true);
        newRow.querySelector('select').value = '';
        newRow.querySelector('.harga-input').value = '';
        newRow.querySelector('.qty-input').value = '1';
        newRow.querySelector('.subtotal').value = '';
        table.appendChild(newRow);
    }

    function hapusBaris(btn) {
        let row = btn.closest('tr');
        if(document.querySelectorAll('#keranjang_beli tbody tr').length > 1) {
            row.remove();
            hitungGrandTotal();
        } else {
            alert('Minimal harus ada 1 barang!');
        }
    }
</script>
<?= $this->endSection(); ?>