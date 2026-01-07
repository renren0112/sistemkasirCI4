<?= $this->extend('templates/main'); ?>
<?= $this->section('content'); ?>

<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">Edit Pengguna</h1>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Form Edit Pengguna</h6>
        </div>
        <div class="card-body">
            
            <?php if(session()->getFlashdata('errors')): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                    <?php foreach(session()->getFlashdata('errors') as $error): ?>
                        <li><?= esc($error) ?></li>
                    <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('user/update/' . $user['id_user']); ?>" method="post">
                <?= csrf_field(); ?>

                <div class="form-group">
                    <label>Username <span class="text-danger">*</span></label>
                    <input type="text" name="username" class="form-control" 
                           value="<?= esc($user['username']); ?>" required>
                </div>

                <div class="form-group">
                    <label>Password Baru</label>
                    <input type="password" name="password" class="form-control" 
                           placeholder="Kosongkan jika tidak ingin mengganti password">
                    <small class="text-muted">* Isi hanya jika ingin mengubah password.</small>
                </div>

                <div class="form-group">
                    <label>Level Akses <span class="text-danger">*</span></label>
                    <select name="level" class="form-control" required>
                        <option value="admin" <?= ($user['role'] == 'admin') ? 'selected' : ''; ?>>Admin</option>
                        <option value="petugas" <?= ($user['role'] == 'petugas') ? 'selected' : ''; ?>>Staff (Petugas)</option>
                    </select>
                </div>

                <hr>
                
                <div class="text-right">
                    <a href="<?= base_url('user'); ?>" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan Perubahan
                    </button>
                </div>

            </form>
        </div>
    </div>

</div>

<?= $this->endSection(); ?>