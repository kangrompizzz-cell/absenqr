<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Generate QR Code</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .sidebar { position: fixed; top: 0; left: 0; height: 100vh; width: 250px; z-index: 100; }
        .main-content { margin-left: 250px; padding: 20px; width: calc(100% - 250px); transition: margin-left 0.3s ease, width 0.3s ease; }
        body.admin-sidebar-collapsed .main-content { margin-left: 0; width: 100%; }
        .card { transition: 0.3s; }
        .card:hover { transform: translateY(-5px); }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <?= view('admin/layout/sidebar', ['active' => 'generate_qr']) ?>
        <main class="col-md-10 ms-sm-auto px-md-4 main-content">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Generate QR Code</h1>
            </div>

            <?php if(session()->getFlashdata('success')): ?>
                <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
            <?php endif; ?>

            <div class="row">
                <div class="col-md-6 mb-4">
                    <div class="card text-center">
                        <div class="card-body">
                            <i class="fas fa-qrcode fa-4x text-primary mb-3"></i>
                            <h5 class="card-title">Generate Semua QR</h5>
                            <p class="card-text">Buat QR untuk semua siswa dan guru.</p>
                            <div class="d-flex flex-wrap justify-content-center gap-2">
                                <a href="/admin/generate-qr/all" class="btn btn-primary">Generate Semua</a>
                                <a href="/admin/download-qr/all" class="btn btn-success">Download Semua (ZIP)</a>
                                <a href="/admin/print-qr/all" target="_blank" class="btn btn-warning"><i class="fas fa-print"></i> Print Semua QR</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="card text-center">
                        <div class="card-body">
                            <i class="fas fa-chalkboard-user fa-4x text-success mb-3"></i>
                            <h5 class="card-title">Generate QR Guru</h5>
                            <p class="card-text">Buat QR hanya untuk semua guru.</p>
                            <div class="d-flex flex-wrap justify-content-center gap-2">
                                <a href="/admin/generate-qr/guru" class="btn btn-primary">Generate QR Guru</a>
                                <a href="/admin/print-qr/guru" target="_blank" class="btn btn-warning"><i class="fas fa-print"></i> Print QR Guru</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header">Generate QR per Kelas</div>
                <div class="card-body">
                    <div class="row">
                        <?php foreach($kelas_list as $k): ?>
                        <div class="col-md-4 mb-3">
                            <div class="border rounded p-3 text-center">
                                <h6><?= $k['nama_kelas'] ?> (Kelas <?= $k['tingkatan'] ?>)</h6>
                                <div class="mt-2 d-flex flex-wrap justify-content-center gap-1">
                                    <a href="/admin/generate-qr/kelas/<?= $k['id'] ?>" class="btn btn-sm btn-primary">Generate</a>
                                    <a href="/admin/download-qr/kelas/<?= $k['id'] ?>" class="btn btn-sm btn-success">ZIP</a>
                                    <a href="/admin/print-qr/kelas/<?= $k['id'] ?>" target="_blank" class="btn btn-sm btn-warning"><i class="fas fa-print"></i> Print</a>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>