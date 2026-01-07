<?= $this->extend('templates/main'); ?>
<?= $this->section('content'); ?>
<div class="container-fluid">

    <!-- Judul Halaman -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Laporan Arus Kas (Jurnal Umum)</h1>
        <a href="<?= base_url('kas/create'); ?>" class="btn btn-primary btn-sm shadow-sm">
            <i class="fas fa-plus fa-sm text-white-50"></i> Tambah Transaksi
        </a>
    </div>

    <!-- Info Saldo Cards -->
    <div class="row mb-4">
        <div class="col-xl-12 col-md-12 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Saldo Kas Saat Ini</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?php 
                                    $total_masuk = 0;
                                    $total_keluar = 0;
                                    foreach($kas as $k) {
                                        if($k['jenis'] == 'Masuk') $total_masuk += $k['jumlah'];
                                        else $total_keluar += $k['jumlah'];
                                    }
                                    $saldo = $total_masuk - $total_keluar;
                                    echo "Rp " . number_format($saldo, 0, ',', '.');
                                ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-wallet fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Format Jurnal -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Buku Jurnal</h6>
        </div>
        <div class="card-body">
            
            <?php if(session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?= session()->getFlashdata('success') ?>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="table table-bordered table-sm" id="dataTable" width="100%" cellspacing="0">
                    <thead class="thead-light">
                        <tr>
                            <th width="5%" class="text-center align-middle">No</th>
                            <th width="12%" class="align-middle">Tanggal</th>
                            <th class="align-middle">Keterangan / Akun</th>
                            <th width="15%" class="text-center align-middle">Ref</th>
                            <th width="15%" class="text-right align-middle">Debet</th>
                            <th width="15%" class="text-right align-middle">Kredit</th>
                            <th width="8%" class="text-center align-middle">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1; 
                        foreach($kas as $k): 
                            // --- LOGIKA CERDAS PENENTUAN AKUN ---
                            $ket = $k['keterangan'];
                            
                            // Cek keyword untuk menentukan apakah ini transaksi otomatis
                            $is_penjualan = (strpos($ket, 'Penjualan Faktur') !== false);
                            $is_pembelian = (strpos($ket, 'Pembelian Stok') !== false);
                            $is_modal     = (strpos($ket, 'Modal') !== false);
                            
                            if ($k['jenis'] == 'Masuk') {
                                // UANG MASUK: Kas pasti di Debit
                                $akun_debit  = "Kas";
                                $kode_ref    = "JKM-" . $k['id_kas']; 

                                // Tentukan akun Kredit (Sumber Dana)
                                if ($is_penjualan) {
                                    $akun_kredit = "Penjualan Barang";
                                } elseif ($is_modal) {
                                    $akun_kredit = "Modal Disetor";
                                } else {
                                    // Jika input manual lain, gunakan keterangan sebagai nama akun
                                    $akun_kredit = $ket; 
                                }

                            } else {
                                // UANG KELUAR: Kas pasti di Kredit
                                $akun_kredit = "Kas";
                                $kode_ref    = "JKK-" . $k['id_kas'];

                                // Tentukan akun Debit (Penggunaan Dana)
                                if ($is_pembelian) {
                                    $akun_debit = "Persediaan Barang";
                                } else {
                                    // Jika input manual (Biaya Listrik, Gaji, dll), gunakan keterangan sebagai nama akun
                                    $akun_debit = $ket; 
                                }
                            }
                        ?>
                        
                        <!-- Baris 1: Posisi DEBIT -->
                        <tr>
                            <td rowspan="2" class="text-center align-middle"><?= $no++; ?></td>
                            <td rowspan="2" class="align-middle"><?= date('d-m-Y', strtotime($k['tanggal'])); ?></td>
                            <td style="border-bottom: none;">
                                <strong><?= $akun_debit; ?></strong>
                                <br>
                                <!-- Tampilkan detail keterangan jika beda dengan nama akun, agar informatif -->
                                <?php if($akun_debit != $ket && $akun_debit == "Kas"): ?>
                                    <small class="text-muted font-italic"><?= $ket; ?></small>
                                <?php endif; ?>
                            </td>
                            <td rowspan="2" class="text-center align-middle small"><?= $kode_ref; ?></td>
                            
                            <!-- Kolom Debit Terisi -->
                            <td class="text-right font-weight-bold text-gray-800" style="border-bottom: none;">
                                Rp <?= number_format($k['jumlah'], 0, ',', '.'); ?>
                            </td>
                            <!-- Kolom Kredit Kosong -->
                            <td class="text-right" style="border-bottom: none;">-</td>
                            
                            <td rowspan="2" class="text-center align-middle">
                                <form action="<?= base_url('kas/delete/' . $k['id_kas']); ?>" method="post" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data kas ini?');">
                                    <button type="submit" class="btn btn-danger btn-sm rounded-circle" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>

                        <!-- Baris 2: Posisi KREDIT -->
                        <tr>
                            <!-- Kolom Akun (Menjorok ke dalam) -->
                            <td style="padding-left: 3rem; border-top: none;">
                                <?= $akun_kredit; ?>
                                <?php if($akun_kredit != $ket && $akun_kredit == "Kas"): ?>
                                    <br><small class="text-muted font-italic"><?= $ket; ?></small>
                                <?php endif; ?>
                            </td>
                            
                            <!-- Kolom Debit Kosong -->
                            <td class="text-right" style="border-top: none;">-</td>
                            <!-- Kolom Kredit Terisi -->
                            <td class="text-right font-weight-bold text-gray-800" style="border-top: none;">
                                Rp <?= number_format($k['jumlah'], 0, ',', '.'); ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
<?= $this->endSection(); ?>