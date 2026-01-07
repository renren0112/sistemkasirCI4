<?= $this->include('templates/header'); ?>

<!-- Page Wrapper -->
<div id="wrapper">

    <!-- Sidebar -->
    <?= $this->include('templates/sidebar'); ?>
    <!-- End of Sidebar -->

    <!-- Content Wrapper -->
    <div id="content-wrapper" class="d-flex flex-column">

        <!-- Main Content -->
        <div id="content">

            <!-- Topbar (Navbar) -->
            <?= $this->include('templates/navbar'); ?>
            <!-- End of Topbar -->

            <!-- Begin Page Content -->
            <div class="container-fluid">

                <!-- Page Heading -->
                <div class="d-sm-flex align-items-center justify-content-between mb-4">
                    <h1 class="h3 mb-0 text-gray-800">Dashboard Ringkasan</h1>
                    <a href="<?= base_url('laporan'); ?>" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
                        <i class="fas fa-print fa-sm text-white-50"></i> Cetak Laporan
                    </a>
                </div>

                <!-- Content Row (STATS CARDS) -->
                <div class="row">

                    <!-- Card 1: Total Stok -->
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-primary shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Stok Barang</div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= number_format($total_barang); ?> <small class="text-muted">Item</small></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-boxes fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Card 2: Pendapatan Bulan Ini -->
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-success shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Omzet (Bulan Ini)</div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">Rp <?= number_format($total_penjualan, 0, ',', '.'); ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-chart-line fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Card 3: Pengeluaran Stok -->
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-info shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Pengeluaran Stok</div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">Rp <?= number_format($total_pembelian, 0, ',', '.'); ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-truck-loading fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Card 4: Saldo Kas -->
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-warning shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Sisa Saldo Kas</div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">Rp <?= number_format($saldo_kas, 0, ',', '.'); ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-wallet fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Content Row (Main Content) -->
                <div class="row">

                    <!-- Kolom Kiri: GRAFIK -->
                    <div class="col-xl-8 col-lg-7">
                        <div class="card shadow mb-4">
                            <!-- Card Header - Dropdown -->
                            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                                <h6 class="m-0 font-weight-bold text-primary">Grafik Pendapatan Harian (<?= $nama_bulan ?>)</h6>
                            </div>
                            <!-- Card Body -->
                            <div class="card-body">
                                <div class="chart-area" style="height: 320px;">
                                    <canvas id="myAreaChart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Kolom Kanan: WIDGETS -->
                    <div class="col-xl-4 col-lg-5">
                        
                        <!-- Produk Terlaris -->
                        <div class="card shadow mb-4">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-info">Top 5 Produk Terlaris</h6>
                            </div>
                            <div class="card-body p-0">
                                <?php if(!empty($produk_terlaris)): ?>
                                    <div class="table-responsive">
                                        <table class="table table-striped table-borderless mb-0">
                                            <thead class="bg-light">
                                                <tr>
                                                    <th class="pl-4">Nama Barang</th>
                                                    <th class="text-right pr-4">Terjual</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach($produk_terlaris as $pt): ?>
                                                <tr>
                                                    <td class="pl-4 small font-weight-bold text-secondary">
                                                        <?= $pt['nama_barang'] ?>
                                                        <div class="progress mt-1" style="height: 4px;">
                                                            <div class="progress-bar bg-info" role="progressbar" style="width: <?= min($pt['total_terjual']*2, 100) ?>%"></div>
                                                        </div>
                                                    </td>
                                                    <td class="text-right pr-4 align-middle">
                                                        <span class="badge badge-info"><?= $pt['total_terjual'] ?></span>
                                                    </td>
                                                </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                <?php else: ?>
                                    <div class="text-center py-4 text-muted small">Belum ada data penjualan bulan ini.</div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Peringatan Stok -->
                        <div class="card shadow mb-4">
                            <div class="card-header py-3 bg-danger text-white">
                                <h6 class="m-0 font-weight-bold"><i class="fas fa-exclamation-triangle mr-2"></i>Stok Menipis (< 10)</h6>
                            </div>
                            <div class="card-body p-0">
                                <?php if(!empty($stok_menipis)): ?>
                                    <ul class="list-group list-group-flush">
                                        <?php foreach($stok_menipis as $sm): ?>
                                        <li class="list-group-item d-flex justify-content-between align-items-center">
                                            <span class="small font-weight-bold text-danger"><?= $sm['nama_barang'] ?></span>
                                            <span class="badge badge-danger badge-pill"><?= $sm['stok'] ?> Unit</span>
                                        </li>
                                        <?php endforeach; ?>
                                    </ul>
                                    <div class="card-footer text-center">
                                        <a href="<?= base_url('pembelian/create'); ?>" class="btn btn-sm btn-danger shadow-sm">Restock Sekarang</a>
                                    </div>
                                <?php else: ?>
                                    <div class="text-center py-4 text-success">
                                        <i class="fas fa-check-circle fa-2x mb-2"></i><br>
                                        Stok Aman!
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
            <!-- /.container-fluid -->

        </div>
        <!-- End of Main Content -->

        <!-- Footer -->
        <?= $this->include('templates/footer'); ?>
        <!-- End of Footer -->

    </div>
    <!-- End of Content Wrapper -->

</div>
<!-- End of Page Wrapper -->

<!-- Scripts Chart -->
<!-- PERBAIKAN: Menggunakan Chart.js v2.9.4 agar kompatibel dengan sintaks SB Admin 2 -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.min.js"></script>

<script>
    // Set default font family for Chart.js
    Chart.defaults.global.defaultFontFamily = 'Nunito', '-apple-system,system-ui,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif';
    Chart.defaults.global.defaultFontColor = '#858796';

    // Format Rupiah
    function number_format(number, decimals, dec_point, thousands_sep) {
      number = (number + '').replace(',', '').replace(' ', '');
      var n = !isFinite(+number) ? 0 : +number,
        prec = !isFinite(+decimals) ? 0 : Math.abs(decimals),
        sep = (typeof thousands_sep === 'undefined') ? '.' : thousands_sep,
        dec = (typeof dec_point === 'undefined') ? ',' : dec_point,
        s = '',
        toFixedFix = function(n, prec) {
          var k = Math.pow(10, prec);
          return '' + Math.round(n * k) / k;
        };
      s = (prec ? toFixedFix(n, prec) : '' + Math.round(n)).split('.');
      if (s[0].length > 3) {
        s[0] = s[0].replace(/\B(?=(?:\d{3})+(?!\d))/g, sep);
      }
      if ((s[1] || '').length < prec) {
        s[1] = s[1] || '';
        s[1] += new Array(prec - s[1].length + 1).join('0');
      }
      return s.join(dec);
    }

    // Grafik Area
    var ctx = document.getElementById("myAreaChart");
    var myLineChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?= $grafik_labels ?? '[]'; ?>, // Tanggal
            datasets: [{
                label: "Pendapatan",
                lineTension: 0.3,
                backgroundColor: "rgba(78, 115, 223, 0.05)",
                borderColor: "rgba(78, 115, 223, 1)",
                pointRadius: 3,
                pointBackgroundColor: "rgba(78, 115, 223, 1)",
                pointBorderColor: "rgba(78, 115, 223, 1)",
                pointHoverRadius: 3,
                pointHoverBackgroundColor: "rgba(78, 115, 223, 1)",
                pointHoverBorderColor: "rgba(78, 115, 223, 1)",
                pointHitRadius: 10,
                pointBorderWidth: 2,
                data: <?= $grafik_data ?? '[]'; ?>, // Data Uang
            }],
        },
        options: {
            maintainAspectRatio: false,
            layout: { padding: { left: 10, right: 25, top: 25, bottom: 0 } },
            scales: {
                xAxes: [{ 
                    time: { unit: 'date' }, 
                    gridLines: { display: false, drawBorder: false }, 
                    ticks: { maxTicksLimit: 31 } 
                }],
                yAxes: [{
                    ticks: { 
                        maxTicksLimit: 5, padding: 10, 
                        callback: function(value, index, values) { return 'Rp ' + number_format(value); } 
                    },
                    gridLines: { color: "rgb(234, 236, 244)", zeroLineColor: "rgb(234, 236, 244)", drawBorder: false, borderDash: [2], zeroLineBorderDash: [2] }
                }],
            },
            legend: { display: false },
            tooltips: {
                backgroundColor: "rgb(255,255,255)",
                bodyFontColor: "#858796",
                titleMarginBottom: 10,
                titleFontColor: '#6e707e',
                titleFontSize: 14,
                borderColor: '#dddfeb',
                borderWidth: 1,
                xPadding: 15,
                yPadding: 15,
                displayColors: false,
                intersect: false,
                mode: 'index',
                caretPadding: 10,
                callbacks: {
                    label: function(tooltipItem, chart) {
                        var datasetLabel = chart.datasets[tooltipItem.datasetIndex].label || '';
                        return datasetLabel + ': Rp ' + number_format(tooltipItem.yLabel);
                    }
                }
            }
        }
    });
</script>