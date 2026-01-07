<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?= base_url('dashboard') ?>">
        <div class="sidebar-brand-icon rotate-n-15">
            <i class="fas fa-shopping-bag"></i>
        </div>
        <div class="sidebar-brand-text mx-3">URBAN MART</div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Nav Item - Dashboard -->
    <li class="nav-item <?= (uri_string() == 'dashboard') ? 'active' : '' ?>">
        <a class="nav-link" href="<?= base_url('dashboard') ?>">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">
        Transaksi Utama
    </div>

    <!-- Nav Item - Kasir (Menu Utama) -->
    <li class="nav-item <?= (strpos(uri_string(), 'penjualan') !== false) ? 'active' : '' ?>">
        <a class="nav-link" href="<?= base_url('penjualan') ?>">
            <i class="fas fa-fw fa-cash-register"></i>
            <span style="font-size: 1.05em; font-weight: bold;">Menu Kasir</span>
        </a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">
        Manajemen Data
    </div>

    <!-- Nav Item - Manajemen Stok (Collapse) -->
    <?php 
        $is_stok = (strpos(uri_string(), 'barang') !== false || strpos(uri_string(), 'pembelian') !== false || strpos(uri_string(), 'supplier') !== false);
    ?>
    <li class="nav-item <?= $is_stok ? 'active' : '' ?>">
        <a class="nav-link <?= $is_stok ? '' : 'collapsed' ?>" href="#" data-toggle="collapse" data-target="#collapseStok"
            aria-expanded="<?= $is_stok ? 'true' : 'false' ?>" aria-controls="collapseStok">
            <i class="fas fa-fw fa-boxes"></i>
            <span>Inventori & Stok</span>
        </a>
        <div id="collapseStok" class="collapse <?= $is_stok ? 'show' : '' ?>" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Kelola Barang:</h6>
                <a class="collapse-item <?= (strpos(uri_string(), 'barang') !== false) ? 'active' : '' ?>" href="<?= base_url('barang') ?>">Data Barang</a>
                <a class="collapse-item <?= (strpos(uri_string(), 'pembelian') !== false) ? 'active' : '' ?>" href="<?= base_url('pembelian') ?>">Pembelian</a>
                <a class="collapse-item <?= (strpos(uri_string(), 'supplier') !== false) ? 'active' : '' ?>" href="<?= base_url('supplier') ?>">Data Supplier</a>
            </div>
        </div>
    </li>

    <!-- Nav Item - Laporan & Keuangan (Collapse) -->
    <?php 
        $is_laporan = (strpos(uri_string(), 'kas') !== false || strpos(uri_string(), 'laporan') !== false);
    ?>
    <li class="nav-item <?= $is_laporan ? 'active' : '' ?>">
        <a class="nav-link <?= $is_laporan ? '' : 'collapsed' ?>" href="#" data-toggle="collapse" data-target="#collapseLaporan"
            aria-expanded="<?= $is_laporan ? 'true' : 'false' ?>" aria-controls="collapseLaporan">
            <i class="fas fa-fw fa-chart-area"></i>
            <span>Laporan & Kas</span>
        </a>
        <div id="collapseLaporan" class="collapse <?= $is_laporan ? 'show' : '' ?>" aria-labelledby="headingUtilities"
            data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Keuangan:</h6>
                <a class="collapse-item <?= (strpos(uri_string(), 'kas') !== false) ? 'active' : '' ?>" href="<?= base_url('kas') ?>">Arus Kas (Jurnal)</a>
                <a class="collapse-item <?= (strpos(uri_string(), 'laporan') !== false) ? 'active' : '' ?>" href="<?= base_url('laporan') ?>">Pusat Laporan</a>
            </div>
        </div>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Nav Item - Admin Area (Collapse) -->
    <?php if (session()->get('level') == 'admin') : ?>
        
        <div class="sidebar-heading">
            Administrator
        </div>

        <?php 
            // Cek menu admin (user, website, atau contact)
            $is_admin = (strpos(uri_string(), 'user') !== false || strpos(uri_string(), 'website') !== false);
        ?>
        <li class="nav-item <?= $is_admin ? 'active' : '' ?>">
            <a class="nav-link <?= $is_admin ? '' : 'collapsed' ?>" href="#" data-toggle="collapse" data-target="#collapseAdmin"
                aria-expanded="<?= $is_admin ? 'true' : 'false' ?>" aria-controls="collapseAdmin">
                <i class="fas fa-fw fa-cog"></i>
                <span>Pengaturan</span>
            </a>
            <div id="collapseAdmin" class="collapse <?= $is_admin ? 'show' : '' ?>" aria-labelledby="headingPages" data-parent="#accordionSidebar">
                <div class="bg-white py-2 collapse-inner rounded">
                    <h6 class="collapse-header">Sistem:</h6>
                    <a class="collapse-item <?= (strpos(uri_string(), 'user') !== false) ? 'active' : '' ?>" href="<?= base_url('user') ?>">Manajemen User</a>
                    <a class="collapse-item <?= (strpos(uri_string(), 'website') !== false && strpos(uri_string(), 'contact') === false) ? 'active' : '' ?>" href="<?= base_url('website') ?>">Atur Tampilan (CMS)</a>
                    
                    <!-- PERBAIKAN: Link mengarah ke 'website/contact' sesuai routes -->
                    <a class="collapse-item <?= (strpos(uri_string(), 'website/contact') !== false) ? 'active' : '' ?>" href="<?= base_url('website/contact') ?>">Pesan Masuk</a>
                </div>
            </div>
        </li>

        <!-- Divider -->
        <hr class="sidebar-divider d-none d-md-block">

    <?php endif; ?>

    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>