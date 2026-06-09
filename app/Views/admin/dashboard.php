<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .card-stats { border-left: 4px solid; transition: 0.3s; }
        .card-stats:hover { transform: translateY(-5px); }
        .bg-primary-light { background-color: #e3f2fd; }
        .bg-success-light { background-color: #e8f5e9; }
        .bg-warning-light { background-color: #fff3e0; }
        .bg-info-light { background-color: #e1f5fe; }
        .sidebar { position: fixed; top: 0; left: 0; height: 100vh; width: 250px; z-index: 100; }
        .main-content { 
            margin-left: 250px; 
            padding: 20px;
            width: calc(100% - 250px);
            transition: margin-left 0.3s ease, width 0.3s ease;
        }
        body.admin-sidebar-collapsed .main-content {
            margin-left: 0;
            width: 100%;
        }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <?= view('admin/layout/sidebar', ['active' => 'dashboard']) ?>
        <main class="col-md-10 ms-sm-auto px-md-4 main-content">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <div>
                    <h1 class="h2">Dashboard</h1>
                    <small>Selamat datang, <?= session()->get('name') ?></small>
                </div>
                <div class="text-end">
                    <img src="<?= logo_sekolah_url() ?>" alt="<?= nama_sekolah() ?>" style="max-height:50px; width:auto; object-fit:contain;" class="mb-2">
                    <div><strong><?= nama_sekolah() ?></strong></div>
                    <small class="text-muted">Tahun Ajaran <?= tahun_ajaran() ?></small>
                </div>
            </div>

            <!-- Statistik -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card card-stats bg-primary-light">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div><i class="fas fa-user-graduate fa-3x text-primary"></i></div>
                                <div class="text-end"><h5 class="mb-0">Siswa</h5><h2><?= $total_siswa ?? 0 ?></h2></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card card-stats bg-success-light">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div><i class="fas fa-chalkboard-user fa-3x text-success"></i></div>
                                <div class="text-end"><h5 class="mb-0">Guru</h5><h2><?= $total_guru ?? 0 ?></h2></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card card-stats bg-warning-light">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div><i class="fas fa-door-open fa-3x text-warning"></i></div>
                                <div class="text-end"><h5 class="mb-0">Kelas</h5><h2><?= $total_kelas ?? 0 ?></h2></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Absensi Siswa Hari Ini -->
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header bg-white">
                            <strong>Absensi Siswa Hari Ini (<?= date('d-m-Y') ?>)</strong>
                        </div>
                        <div class="card-body">
                            <select id="kelasFilter" class="form-select mb-3">
    <option value="">-- Pilih Kelas --</option>
    <?php foreach($kelas_list as $k): ?>
    <option value="<?= $k['id'] ?>"><?= $k['nama_kelas'] ?> - (<?= $k['tingkatan'] ?>)</option>
    <?php endforeach; ?>
</select>
                            <div id="absensiSiswaTable">
                                <p class="text-muted">Pilih kelas untuk melihat absensi.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Absensi Guru Hari Ini & Kehadiran -->
                <div class="col-md-6">
                    <div class="card mb-3">
                        <div class="card-header bg-white">Absensi Guru Hari Ini</div>
                        <div class="card-body p-0">
                            <table class="table table-sm table-bordered mb-0">
                                <thead class="table-light">
                                    <tr><th>Nama Guru</th><th>Status</th></tr>
                                </thead>
                                <tbody>
                                    <?php foreach($absensi_guru_hari_ini ?? [] as $a): ?>
                                    <tr>
                                        <td><?= $a['name'] ?></td>
                                        <td><span class="badge bg-<?= $a['status']=='hadir'?'success':'secondary' ?>"><?= ucfirst($a['status']) ?></span></td>
                                    </tr>
                                    <?php endforeach; ?>
                                    <?php if(empty($absensi_guru_hari_ini)): ?>
                                    <tr><td colspan="2" class="text-center">Belum ada data</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-header bg-white">Tingkat Kehadiran Bulan Ini</div>
                        <div class="card-body">
                            <p>Siswa: <strong><?= round($tingkat_kehadiran_siswa ?? 0,2) ?>%</strong></p>
                            <div class="progress mb-3"><div class="progress-bar bg-success" style="width: <?= $tingkat_kehadiran_siswa ?? 0 ?>%"></div></div>
                            <p>Guru: <strong><?= round($tingkat_kehadiran_guru ?? 0,2) ?>%</strong></p>
                            <div class="progress"><div class="progress-bar bg-primary" style="width: <?= $tingkat_kehadiran_guru ?? 0 ?>%"></div></div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    $('#kelasFilter').change(function() {
        var kelas = $(this).val();
        if(kelas) {
            $.get('/admin/absensi-siswa?kelas_id='+kelas+'&tanggal=<?= date('Y-m-d') ?>', function(data) {
                $('#absensiSiswaTable').html($(data).find('#absensiForm').html());
            }).fail(function() {
                $('#absensiSiswaTable').html('<div class="alert alert-danger">Gagal memuat data</div>');
            });
        } else {
            $('#absensiSiswaTable').html('<p class="text-muted">Pilih kelas untuk melihat absensi.</p>');
        }
    });
</script>
</body>
</html>