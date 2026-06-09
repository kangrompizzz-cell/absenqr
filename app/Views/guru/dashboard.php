<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Guru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Menyelaraskan style visual dengan Dashboard Admin */
        .card-stats { border-left: 4px solid; transition: 0.3s; }
        .card-stats:hover { transform: translateY(-5px); }
        .bg-primary-light { background-color: #e3f2fd; }
        .bg-success-light { background-color: #e8f5e9; }
        .bg-warning-light { background-color: #fff3e0; }
        .sidebar { position: fixed; top: 0; left: 0; height: 100vh; width: 250px; z-index: 100; }
        .main-content { margin-left: 250px; padding: 20px; width: calc(100% - 250px); transition: margin-left 0.3s ease, width 0.3s ease; }
        body.guru-sidebar-collapsed .main-content { margin-left: 0; width: 100%; }
        
        /* Pewarnaan border-left manual untuk card-stats agar sinkron dengan kelas bg */
        .border-primary-custom { border-left-color: #0d6efd !important; }
        .border-success-custom { border-left-color: #198754 !important; }
        .border-warning-custom { border-left-color: #ffc107 !important; }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <?= view('guru/layout/sidebar', ['active' => 'dashboard']) ?>
        
        <main class="col-md-10 ms-sm-auto px-md-4 main-content">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <div>
                    <h1 class="h2">Dashboard Guru</h1>
                    <small class="text-muted">Selamat datang, <?= esc(session()->get('name')) ?></small>
                </div>
                <div class="text-end">
                    <img src="<?= logo_sekolah_url() ?>" alt="<?= nama_sekolah() ?>" style="max-height:50px; width:auto; object-fit:contain;" class="mb-2">
                    <div><strong><?= nama_sekolah() ?></strong></div>
                    <small class="text-muted">Tahun Ajaran <?= tahun_ajaran() ?></small>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card card-stats bg-primary-light border-primary-custom">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div><i class="fas fa-user-graduate fa-3x text-primary"></i></div>
                                <div class="text-end">
                                    <h5 class="mb-0">Siswa Anda</h5>
                                    <h2><?= number_format($total_siswa ?? 0) ?></h2>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card card-stats bg-success-light border-success-custom">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div><i class="fas fa-door-open fa-3x text-success"></i></div>
                                <div class="text-end">
                                    <h5 class="mb-0">Total Kelas</h5>
                                    <h2><?= number_format($total_kelas ?? 0) ?></h2>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card card-stats bg-warning-light border-warning-custom">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div><i class="fas fa-chart-line fa-3x text-warning"></i></div>
                                <div class="text-end">
                                    <h5 class="mb-0">Kehadiran</h5>
                                    <h2><?= round($tingkat_kehadiran_siswa ?? 0, 2) ?>%</h2>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Row Data Setoran -->
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card card-stats bg-info-light border-info-custom" style="background-color: #e0f2f1 !important; border-left-color: #009688 !important;">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div><i class="fas fa-book-open fa-3x" style="color: #00897b;"></i></div>
                                <div class="text-end">
                                    <h5 class="mb-0">Setoran Hari Ini</h5>
                                    <h2><?= number_format($total_setoran_hari_ini ?? 0) ?></h2>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card card-stats" style="background-color: #f1f8e9 !important; border-left: 4px solid #7cb342 !important;">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div><i class="fas fa-check-circle fa-3x" style="color: #7cb342;"></i></div>
                                <div class="text-end">
                                    <h5 class="mb-0">Lancar</h5>
                                    <h2><?= number_format($total_lancar ?? 0) ?></h2>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card card-stats" style="background-color: #ffe0b2 !important; border-left: 4px solid #ff6f00 !important;">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div><i class="fas fa-times-circle fa-3x" style="color: #ff6f00;"></i></div>
                                <div class="text-end">
                                    <h5 class="mb-0">Tidak Lancar</h5>
                                    <h2><?= number_format($total_tidak_lancar ?? 0) ?></h2>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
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

                <div class="col-md-6">
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-white">
                            <strong>Analisis Kehadiran Bulan Ini</strong>
                        </div>
                        <div class="card-body">
                            <p class="mb-1">Rata-rata Kehadiran Kelas Anda: <strong><?= round($tingkat_kehadiran_siswa ?? 0, 2) ?>%</strong></p>
                            <div class="progress mb-4" style="height: 12px;">
                                <div class="progress-bar bg-success progress-bar-striped progress-bar-animated" style="width: <?= $tingkat_kehadiran_siswa ?? 0 ?>%"></div>
                            </div>
                        </div>
                    </div>

                    <div class="card shadow-sm">
                        <div class="card-header bg-white">
                            <strong>Akses Navigasi Cepat</strong>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                <a href="/guru/absensi-siswa" class="btn btn-primary text-start py-2">
                                    <i class="fas fa-users-check me-2"></i> Input / Kelola Absensi Baru
                                </a>
                                <a href="/guru/data-siswa" class="btn btn-outline-secondary text-start py-2">
                                    <i class="fas fa-address-book me-2"></i> Lihat Direktori Data Siswa
                                </a>
                                <a href="/guru/laporan-siswa" class="btn btn-outline-success text-start py-2">
                                    <i class="fas fa-file-invoice me-2"></i> Cetak Rekap Laporan Bulanan
                                </a>
                                <a href="/guru/setoran-quran" class="btn btn-outline-info text-start py-2">
                                    <i class="fas fa-book-open me-2"></i> Kelola Setoran Qur'an
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabel Setoran Terbaru -->
            <div class="row mt-4">
                <div class="col-md-12">
                    <div class="card shadow-sm">
                        <div class="card-header bg-white d-flex justify-content-between align-items-center">
                            <strong><i class="fas fa-history me-2"></i>Riwayat Setoran Terbaru</strong>
                            <a href="/guru/laporan-setoran" class="btn btn-sm btn-info">Lihat Semua →</a>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Siswa</th>
                                        <th>Kelas</th>
                                        <th>Jenis</th>
                                        <th>Surat - Ayat</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($setoran_terbaru)): ?>
                                        <?php foreach ($setoran_terbaru as $setoran): ?>
                                            <tr>
                                                <td><?= date('d-m-Y', strtotime($setoran['tanggal'])) ?></td>
                                                <td><?= esc($setoran['nama_siswa']) ?></td>
                                                <td><?= esc($setoran['nama_kelas']) ?></td>
                                                <td>
                                                    <?php if ($setoran['jenis'] == 'bacaan'): ?>
                                                        <span class="badge bg-primary">Bacaan</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-success">Hafalan</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td><?= esc($setoran['surat']) ?> - <?= esc($setoran['ayat']) ?></td>
                                                <td>
                                                    <?php if ($setoran['keterangan'] == 'lancar'): ?>
                                                        <span class="badge bg-success">🟢 Lancar</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-warning text-dark">🟠 Tidak Lancar</span>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="6" class="text-center text-muted py-3">Belum ada data setoran</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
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
    // Mekanisme Filter AJAX diselaraskan dengan routing endpoint dashboard guru
    $('#kelasFilter').change(function() {
        var kelasId = $(this).val();
        if(kelasId) {
            $('#absensiSiswaTable').html('<div class="text-center py-3"><div class="spinner-border text-primary spinner-border-sm"></div> Memuat data...</div>');
            
            $.get('/guru/absensi-siswa/form?kelas_id=' + kelasId + '&tanggal=<?= date('Y-m-d') ?>', function(data) {
                // Menampilkan data absensi dari endpoint khusus AJAX
                $('#absensiSiswaTable').html(data);
            }).fail(function() {
                $('#absensiSiswaTable').html('<div class="alert alert-danger alert-sm">Gagal mengambil data absensi dari server.</div>');
            });
        } else {
            $('#absensiSiswaTable').html('<p class="text-muted text-center py-3">Silakan pilih kelas untuk melihat absensi real-time hari ini.</p>');
        }
    });
</script>
</body>
</html>