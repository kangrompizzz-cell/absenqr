<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pengaturan Sekolah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .sidebar { position: fixed; top: 0; left: 0; height: 100vh; width: 250px; z-index: 100; }
        .main-content { margin-left: 250px; padding: 20px; width: calc(100% - 250px); transition: margin-left 0.3s ease, width 0.3s ease; }
        body.admin-sidebar-collapsed .main-content { margin-left: 0; width: 100%; }
        .preview-logo { max-width: 150px; margin-top: 10px; }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <?= view('admin/layout/sidebar', ['active' => 'pengaturan']) ?>
        <main class="col-md-10 ms-sm-auto px-md-4 main-content">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Pengaturan Sekolah</h1>
            </div>

            <?php if(session()->getFlashdata('success')): ?>
                <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
            <?php endif; ?>

            <div class="card">
                <div class="card-header">Edit Informasi Sekolah</div>
                <div class="card-body">
                    <form method="post" action="/admin/pengaturan/simpan" enctype="multipart/form-data">
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <label>Nama Sekolah</label>
                            <input type="text" name="nama_sekolah" class="form-control" value="<?= $pengaturan['nama_sekolah'] ?? '' ?>" required>
                        </div>
                        <div class="mb-3">
                            <label>Tahun Ajaran</label>
                            <input type="text" name="tahun_ajaran" class="form-control" placeholder="2024/2025" value="<?= $pengaturan['tahun_ajaran'] ?? '' ?>" required>
                        </div>
                        <div class="mb-3">
                            <label>Logo Sekolah</label>
                            <input type="file" name="logo" class="form-control" accept="image/*">
                            <input type="hidden" name="old_logo" value="<?= $pengaturan['logo'] ?? '' ?>">
                            <?php if(isset($pengaturan['logo']) && file_exists(FCPATH . 'assets/uploads/' . $pengaturan['logo'])): ?>
                                <div class="mt-2">
                                    <img src="<?= base_url('assets/uploads/' . $pengaturan['logo']) ?>" class="preview-logo img-thumbnail">
                                </div>
                            <?php endif; ?>
                        </div>
                        <button type="submit" class="btn btn-primary">Simpan Pengaturan</button>
                    </form>
                </div>
            </div>
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>