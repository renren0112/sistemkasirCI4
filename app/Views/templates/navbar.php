<nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

    <!-- Sidebar Toggle (Only Mobile) -->
    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
        <i class="fa fa-bars"></i>
    </button>

    <!-- Search Bar (Fixed Width + Tidak Pecah Layout) -->
    <form class="form-inline navbar-search d-none d-sm-flex"
          action="<?= base_url('barang'); ?>" method="get"
          style="max-width: 320px;">

        <div class="input-group">
            <input type="text" name="search"
                   class="form-control bg-light border-0 small"
                   placeholder="Cari stok barang..."
                   aria-label="Search"
                   value="<?= isset($_GET['search']) ? esc($_GET['search']) : ''; ?>">

            <div class="input-group-append">
                <button class="btn btn-primary" type="submit">
                    <i class="fas fa-search fa-sm"></i>
                </button>
            </div>
        </div>
    </form>

    <!-- Spacer supaya search tidak mendorong layout -->
    <div class="ml-2 d-none d-lg-block"></div>

    <!-- Topbar Navbar -->
    <ul class="navbar-nav ml-auto">

        <!-- Search Dropdown (Mobile Only) -->
        <li class="nav-item dropdown no-arrow d-sm-none">
            <a class="nav-link dropdown-toggle" href="#" id="searchDropdown" role="button"
               data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class="fas fa-search fa-fw"></i>
            </a>

            <div class="dropdown-menu dropdown-menu-right p-3 shadow animated--grow-in"
                 aria-labelledby="searchDropdown">
                <form class="form-inline w-100 navbar-search"
                      action="<?= base_url('barang'); ?>" method="get">
                    <div class="input-group">
                        <input type="text" name="search"
                               class="form-control bg-light border-0 small"
                               placeholder="Cari barang..."
                               aria-label="Search"
                               value="<?= isset($_GET['search']) ? esc($_GET['search']) : ''; ?>">

                        <div class="input-group-append">
                            <button class="btn btn-primary" type="submit">
                                <i class="fas fa-search fa-sm"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </li>

        <!-- Divider -->
        <div class="topbar-divider d-none d-sm-block"></div>

        <!-- User Info -->
        <li class="nav-item dropdown no-arrow">
            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
               data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">

                <span class="mr-2 d-none d-lg-inline text-gray-600 small">
                    <?= session()->get('nama') ?? session()->get('username'); ?>
                </span>

                <img class="img-profile rounded-circle"
                     src="https://ui-avatars.com/api/?name=<?= session()->get('username'); ?>&background=4e73df&color=fff">
            </a>

            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                 aria-labelledby="userDropdown">
                <a class="dropdown-item"
                   href="<?= base_url('logout'); ?>"
                   data-toggle="modal" data-target="#logoutModal">
                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                    Logout
                </a>
            </div>
        </li>
    </ul>
</nav>

<!-- Logout Modal-->
<div class="modal fade" id="logoutModal" tabindex="-1" role="dialog"
     aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Yakin ingin keluar?</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>

            <div class="modal-body">
                Pilih "Logout" di bawah jika Anda siap mengakhiri sesi.
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" type="button" data-dismiss="modal">Batal</button>
                <a class="btn btn-primary" href="<?= base_url('logout'); ?>">Logout</a>
            </div>
        </div>
    </div>
</div>
