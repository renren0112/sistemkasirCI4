<?= $this->extend('templates/main'); ?>
<?= $this->section('content'); ?>
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Pengaturan Tampilan Website</h1>

    <?php if(session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= session()->getFlashdata('success') ?>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    <?php endif; ?>

    <!-- TAB MENU -->
    <ul class="nav nav-tabs" id="myTab" role="tablist">
        <li class="nav-item"><a class="nav-link active" id="general-tab" data-toggle="tab" href="#general" role="tab">1. Umum & Kontak</a></li>
        <li class="nav-item"><a class="nav-link" id="services-tab" data-toggle="tab" href="#services" role="tab">2. Layanan</a></li>
        <li class="nav-item"><a class="nav-link" id="team-tab" data-toggle="tab" href="#team" role="tab">3. Tim</a></li>
        <li class="nav-item"><a class="nav-link" id="portfolio-tab" data-toggle="tab" href="#portfolio" role="tab">4. Portfolio</a></li>
        <li class="nav-item"><a class="nav-link" id="about-tab" data-toggle="tab" href="#about" role="tab">5. About</a></li>
    </ul>

    <div class="tab-content pt-4" id="myTabContent">
        
        <!-- TAB 1: UMUM -->
        <div class="tab-pane fade show active" id="general" role="tabpanel">
            <div class="card shadow mb-4">
                <div class="card-body">
                    <form action="<?= base_url('website/update_settings'); ?>" method="post">
                        <?= csrf_field(); ?>
                        <div class="form-group"><label>Nama Toko</label><input type="text" name="nama_toko" class="form-control" value="<?= $settings['nama_toko'] ?? '' ?>"></div>
                        <div class="form-group"><label>Judul Hero</label><input type="text" name="hero_title" class="form-control" value="<?= $settings['hero_title'] ?? '' ?>"></div>
                        <div class="form-group"><label>Deskripsi Hero</label><textarea name="hero_desc" class="form-control" rows="3"><?= $settings['hero_desc'] ?? '' ?></textarea></div>
                        <hr>
                        <div class="form-group"><label>Alamat</label><input type="text" name="contact_address" class="form-control" value="<?= $settings['contact_address'] ?? '' ?>"></div>
                        <div class="form-group"><label>Email</label><input type="text" name="contact_email" class="form-control" value="<?= $settings['contact_email'] ?? '' ?>"></div>
                        <div class="form-group">
                        <label>No. Telepon / WA</label>
                        <input type="text" name="contact_phone" class="form-control" value="<?= $settings['contact_phone'] ?? '' ?>">
                    </div>
                    <!-- INPUT MAP BARU -->
                    <div class="form-group">
                        <label>Google Maps Embed (HTML iframe)</label>
                        <textarea name="contact_map" class="form-control" rows="4" placeholder='Contoh: <iframe src="https://google.com/maps..."></iframe>'><?= $settings['contact_map'] ?? '' ?></textarea>
                        <small class="text-danger font-weight-bold">
                            Cara ambil: Buka Google Maps -> Cari Lokasi Toko -> Klik Bagikan (Share) -> Sematkan Peta (Embed a map) -> Salin HTML (Copy HTML).
                        </small>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Simpan Perubahan</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- TAB 2: SERVICES -->
        <div class="tab-pane fade" id="services" role="tabpanel">
            <div class="card shadow mb-4">
                <div class="card-body">
                    <form action="<?= base_url('website/add_service'); ?>" method="post" class="form-inline mb-4" autocomplete="off">
                        <?= csrf_field(); ?>

                        <input type="text" name="title" class="form-control mr-2" placeholder="Judul Layanan" required>
                        <input type="text" name="description" class="form-control mr-2" placeholder="Deskripsi Singkat" required style="width: 40%;">
                        
                        <!-- UPDATE: PILIHAN ICON LEBIH LENGKAP -->
                        <select name="icon" class="form-control mr-2">
                            <option value="bi bi-activity">Activity (Umum)</option>
                            <option value="bi bi-laptop">Laptop (Web Design)</option>
                            <option value="bi bi-phone">Phone (Mobile App)</option>
                            <option value="bi bi-code-slash">Code / Coding (Backend)</option>
                            <option value="bi bi-code-square">Code Square (Frontend)</option>
                            <option value="bi bi-palette">Palette (UI/UX Design)</option>
                            <option value="bi bi-cart">Cart (E-Commerce)</option>
                            <option value="bi bi-graph-up">Graph (SEO / Marketing)</option>
                            <option value="bi bi-shield-lock">Shield (Keamanan / Cyber Security)</option>
                            <option value="bi bi-gear">Gear (Maintenance / Support)</option>
                            <option value="bi bi-hdd-network">Server (Hosting / Network)</option>
                            <option value="bi bi-cloud">Cloud (Cloud System)</option>
                            <option value="bi bi-headset">Headset (Consulting)</option>
                            <option value="bi bi-camera">Camera (Photography)</option>
                            <option value="bi bi-broadcast">Broadcast (Sinyal/Jaringan)</option>
                        </select>

                        <button type="submit" class="btn btn-success">Tambah</button>
                    </form>

                    <!-- TABEL DATA -->
                    <table class="table table-bordered">
                        <thead class="thead-light">
                            <tr>
                                <th width="10%">Icon</th>
                                <th width="25%">Judul</th>
                                <th>Deskripsi</th>
                                <th width="15%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($services as $s): ?>
                            <tr>
                                <td class="text-center" style="font-size: 24px; color: #106eea;">
                                    <i class="<?= esc($s['icon']) ?>"></i>
                                </td>
                                <td><strong><?= esc($s['title']) ?></strong></td>
                                <td><?= esc($s['description']) ?></td>
                                <td class="text-center">
                                    <a href="<?= base_url('website/delete_service/'.$s['id']) ?>" 
                                       class="btn btn-danger btn-sm" 
                                       onclick="return confirm('Hapus layanan ini?')">
                                       <i class="fas fa-trash"></i> Hapus
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if(empty($services)): ?>
                                <tr><td colspan="4" class="text-center text-muted">Belum ada layanan yang ditambahkan.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- TAB 3: TEAM -->
        <div class="tab-pane fade" id="team" role="tabpanel">
             <div class="card shadow mb-4">
                <div class="card-body">
                    <form action="<?= base_url('website/add_team'); ?>" method="post" enctype="multipart/form-data" class="mb-4">
                        <?= csrf_field(); ?>
                        <div class="row">
                            <div class="col-3"><input type="text" name="name" class="form-control" placeholder="Nama" required></div>
                            <div class="col-3"><input type="text" name="role" class="form-control" placeholder="Jabatan" required></div>
                            <div class="col-3"><input type="file" name="image_file" class="form-control" required></div>
                            <div class="col-3"><button type="submit" class="btn btn-info btn-block">Tambah</button></div>
                        </div>
                    </form>
                     <table class="table table-bordered">
                        <thead><tr><th>Foto</th><th>Nama</th><th>Jabatan</th><th>Aksi</th></tr></thead>
                        <tbody>
                            <?php foreach($team as $t): ?>
                            <tr><td><img src="<?= base_url('uploads/team/'.$t['image']) ?>" width="50"></td><td><?= $t['name'] ?></td><td><?= $t['role'] ?></td><td><a href="<?= base_url('website/delete_team/'.$t['id']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus?')">Hapus</a></td></tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- TAB 4: PORTFOLIO -->
        <div class="tab-pane fade" id="portfolio" role="tabpanel">
             <div class="card shadow mb-4">
                <div class="card-header py-3 bg-primary text-white"><h6 class="m-0 font-weight-bold">Kelola Portfolio</h6></div>
                <div class="card-body">
                    <form action="<?= base_url('website/add_portfolio'); ?>" method="post" enctype="multipart/form-data" class="mb-4" autocomplete="off">
                        <?= csrf_field(); ?>
                        <div class="row">
                            <div class="col-md-4">
                                <label>Judul Project</label>
                                <input type="text" name="title" class="form-control" placeholder="Contoh: Website Sekolah..." required>
                            </div>
                            <div class="col-md-3">
                                <label>Kategori</label>
                                <!-- UPDATE PILIHAN KATEGORI DISINI -->
                                <select name="category" class="form-control" required>
                                    <option value="web">Web Development (Website)</option>
                                    <option value="system">Web System (Sistem/Dashboard)</option>
                                    <option value="app">Mobile App (Android/iOS)</option>
                                    <option value="design">UI/UX Design</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label>Gambar</label>
                                <input type="file" name="image_file" class="form-control" required>
                            </div>
                            <div class="col-md-2">
                                <label>&nbsp;</label>
                                <button type="submit" class="btn btn-success btn-block">Upload</button>
                            </div>
                        </div>
                    </form>
                     <table class="table table-bordered">
                        <thead><tr><th>Gambar</th><th>Judul</th><th>Kategori</th><th>Aksi</th></tr></thead>
                        <tbody>
                            <?php if(!empty($portfolio)): ?>
                                <?php foreach($portfolio as $p): ?>
                                <tr>
                                    <td><img src="<?= base_url('frontend/assets/img/masonry-portfolio/'.$p['image']) ?>" width="60" onerror="this.src='https://via.placeholder.com/60'"></td>
                                    <td><?= esc($p['title']) ?></td>
                                    <td>
                                        <!-- Label Warna-warni sesuai kategori -->
                                        <?php if($p['category'] == 'web'): ?>
                                            <span class="badge badge-primary">WEBSITE</span>
                                        <?php elseif($p['category'] == 'app'): ?>
                                            <span class="badge badge-success">MOBILE APP</span>
                                        <?php elseif($p['category'] == 'system'): ?>
                                            <span class="badge badge-danger">SYSTEM</span>
                                        <?php else: ?>
                                            <span class="badge badge-secondary"><?= strtoupper($p['category']) ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td><a href="<?= base_url('website/delete_portfolio/'.$p['id']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus?')">Hapus</a></td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="4" class="text-center">Belum ada portfolio.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- TAB 5: ABOUT -->
        <div class="tab-pane fade" id="about" role="tabpanel">
            <div class="card shadow mb-4">
                <div class="card-body">
                    <form action="<?= base_url('website/update_about'); ?>" method="post" enctype="multipart/form-data">
                        <?= csrf_field(); ?>
                        <div class="form-group"><label>Subtitle</label><input type="text" name="subtitle" class="form-control" value="<?= $about['subtitle'] ?? '' ?>"></div>
                        <div class="form-group"><label>Judul</label><input type="text" name="title" class="form-control" value="<?= $about['title'] ?? '' ?>"></div>
                        <div class="form-group"><label>Deskripsi</label><textarea name="description" class="form-control" rows="4"><?= $about['description'] ?? '' ?></textarea></div>
                        <div class="row">
                            <div class="col-6"><label>Point 1</label><input type="text" name="point1_title" class="form-control mb-1" value="<?= $about['point1_title'] ?? '' ?>"><textarea name="point1_desc" class="form-control"><?= $about['point1_desc'] ?? '' ?></textarea></div>
                            <div class="col-6"><label>Point 2</label><input type="text" name="point2_title" class="form-control mb-1" value="<?= $about['point2_title'] ?? '' ?>"><textarea name="point2_desc" class="form-control"><?= $about['point2_desc'] ?? '' ?></textarea></div>
                        </div>
                        <div class="form-group mt-3"><label>Gambar About</label><input type="file" name="image_file" class="form-control"></div>
                        <button type="submit" class="btn btn-primary btn-block">Simpan About</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>