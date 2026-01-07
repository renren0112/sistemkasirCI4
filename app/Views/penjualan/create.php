<?= $this->extend('templates/main'); ?>
<?= $this->section('content'); ?>


<div class="container-fluid">

    <!-- Judul Halaman -->
    <h1 class="h3 mb-4 text-gray-800">Transaksi Penjualan</h1>

    <!-- Form Transaksi -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Form Input Transaksi</h6>
        </div>
        <div class="card-body">
            
            <!-- Tampilkan Alert Error jika ada -->
            <?php if(session()->getFlashdata('error')): ?>
                <div class="alert alert-danger">
                    <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('penjualan/store'); ?>" method="POST">
                
                <!-- Tanggal & Info -->
                <div class="row mb-4">
                    <div class="col-md-4">
                        <label>Tanggal Transaksi</label>
                        <input type="text" class="form-control" value="<?= date('d F Y'); ?>" readonly>
                    </div>
                    <div class="col-md-4">
                        <label>Kasir</label>
                        <input type="text" class="form-control" value="Admin" readonly>
                    </div>
                </div>

                <hr>

                <!-- KERANJANG BELANJA -->
                <!-- Kita gunakan Tabel agar rapi -->
                <table class="table table-bordered" id="keranjang">
                    <thead class="bg-light">
                        <tr>
                            <th width="40%">Nama Barang</th>
                            <th width="15%">Harga</th>
                            <th width="15%">Qty</th>
                            <th width="20%">Subtotal</th>
                            <th width="10%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Baris Pertama (Default) -->
                        <tr>
                            <td>
                                <select name="id_barang[]" class="form-control barang-select" required onchange="updateHarga(this)">
                                    <option value="">-- Pilih Barang --</option>
                                    <?php foreach($barang as $b): ?>
                                        <option value="<?= $b['id_barang']; ?>" data-harga="<?= $b['harga_jual']; ?>">
                                            <?= $b['nama_barang']; ?> (Stok: <?= $b['stok']; ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                            <td>
                                <input type="number" class="form-control harga-satuan" readonly>
                            </td>
                            <td>
                                <input type="number" name="qty[]" class="form-control qty-input" value="1" min="1" required onchange="hitungSubtotal(this)">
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
                            <td colspan="3" class="text-right font-weight-bold">Total Akhir</td>
                            <td>
                                <input type="number" name="total_akhir" id="total_akhir" class="form-control font-weight-bold" readonly>
                            </td>
                            <td>
                                <button type="button" class="btn btn-primary btn-sm" onclick="tambahBaris()">+ Item</button>
                            </td>
                        </tr>
                    </tfoot>
                </table>

                <div class="text-right mt-3">
                    <a href="<?= base_url('penjualan'); ?>" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-success">Simpan Transaksi</button>
                </div>

            </form>
        </div>
    </div>

</div>

<!-- Script Sederhana untuk Hitung-hitungan Otomatis -->
<script>
    function updateHarga(selectElement) {
        let harga = selectElement.options[selectElement.selectedIndex].getAttribute('data-harga');
        let row = selectElement.closest('tr');
        row.querySelector('.harga-satuan').value = harga;
        hitungSubtotal(row.querySelector('.qty-input'));
    }

    function hitungSubtotal(inputQty) {
        let row = inputQty.closest('tr');
        let harga = row.querySelector('.harga-satuan').value;
        let qty = inputQty.value;
        let subtotal = harga * qty;
        row.querySelector('.subtotal').value = subtotal;
        hitungTotalAkhir();
    }

    function hitungTotalAkhir() {
        let total = 0;
        document.querySelectorAll('.subtotal').forEach(function(input) {
            total += Number(input.value);
        });
        document.getElementById('total_akhir').value = total;
    }

    function tambahBaris() {
        let table = document.getElementById('keranjang').getElementsByTagName('tbody')[0];
        let newRow = table.rows[0].cloneNode(true);
        
        // Reset nilai input di baris baru
        newRow.querySelector('.qty-input').value = 1;
        newRow.querySelector('.subtotal').value = '';
        newRow.querySelector('.harga-satuan').value = '';
        newRow.querySelector('select').value = '';
        
        table.appendChild(newRow);
    }

    function hapusBaris(btn) {
        let row = btn.closest('tr');
        // Jangan hapus jika cuma sisa 1 baris
        if(document.querySelectorAll('#keranjang tbody tr').length > 1) {
            row.remove();
            hitungTotalAkhir();
        } else {
            alert('Minimal harus ada 1 barang!');
        }
    }
</script>

<?= $this->endSection(); ?>