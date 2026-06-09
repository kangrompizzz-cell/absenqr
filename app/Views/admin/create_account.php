<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Buat Akun Baru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<?php $this->loadView('layout/admin_navbar', ['active' => 'data-petugas']); ?>
<div class="container-fluid">
    <div class="row">
        <?php $this->loadView('layout/admin_sidebar', ['active' => 'data-petugas']); ?>
        <main class="col-md-10 ms-sm-auto px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Buat Akun Baru (Admin / Guru)</h1>
            </div>

            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('errors')): ?>
                <div class="alert alert-danger">
                    <ul>
                        <?php foreach (session()->getFlashdata('errors') as $error): ?>
                            <li><?= $error ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <div class="card">
                <div class="card-header bg-white">Form Registrasi</div>
                <div class="card-body">
                    <form action="/admin/store-account" method="post">
                        <?= csrf_field() ?>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>Username <span class="text-danger">*</span></label>
                                <input type="text" name="username" class="form-control" value="<?= old('username') ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control" value="<?= old('name') ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Password <span class="text-danger">*</span></label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Konfirmasi Password <span class="text-danger">*</span></label>
                                <input type="password" name="confirm_password" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Role <span class="text-danger">*</span></label>
                                <select name="role" class="form-select" required>
                                    <option value="">Pilih</option>
                                    <option value="admin" <?= old('role')=='admin' ? 'selected' : '' ?>>Admin</option>
                                    <option value="guru" <?= old('role')=='guru' ? 'selected' : '' ?>>Guru</option>
                                </select>
                            </div>
                            <!-- Field khusus guru (opsional) -->
                            <div class="col-md-6 mb-3">
                                <label>NUPTK (opsional untuk guru)</label>
                                <input type="text" name="nuptk" class="form-control" value="<?= old('nuptk') ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>No HP (opsional)</label>
                                <input type="text" name="phone" class="form-control" value="<?= old('phone') ?>">
                            </div>
                            <div class="col-md-12 mb-3">
                                <label>Alamat (opsional)</label>
                                <textarea name="address" class="form-control" rows="2"><?= old('address') ?></textarea>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">Buat Akun</button>
                        <a href="/admin/data-petugas" class="btn btn-secondary">Batal</a>
                    </form>
                </div>
            </div>
        </main>
    </div>
</div>
<?php $this->loadView('layout/footer'); ?>
</body>
</html>