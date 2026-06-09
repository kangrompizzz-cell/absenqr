<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Setoran Al-Qur'an - Dashboard Guru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        body { margin: 0; }
        .main-content { margin-left: 240px; padding: 24px; width: calc(100% - 240px); transition: margin-left 0.3s ease, width 0.3s ease; }
        body.guru-sidebar-collapsed .main-content { margin-left: 0; width: 100%; }
        .filter-card { background: #f8f9fa; border-radius: 10px; padding: 15px; margin-bottom: 20px; box-shadow: 0 0.125rem 0.25rem rgba(0,0,0,0.075); }
        .stat-box { display: inline-block; padding: 10px 15px; border-radius: 5px; margin-right: 10px; font-weight: bold; }
        .stat-box.total { background: #e3f2fd; color: #1976d2; }
        .stat-box.lancar { background: #e8f5e9; color: #388e3c; }
        .stat-box.tidak-lancar { background: #fff3e0; color: #f57c00; }
    </style>
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <?= view('guru/layout/sidebar', ['active' => 'laporan_setoran']) ?>

        <main class="col main-content">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3">Laporan Setoran Al-Qur'an</h1>
                    <small class="text-muted">Lihat dan analisis data setoran siswa</small>
                </div>
            </div>

            <?php if(session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i><?= session()->getFlashdata('success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- Filter Section -->
            <div class="filter-card">
                <form method="get" action="/guru/laporan-setoran" id="formFilter" class="needs-validation">
                    <div class="row g-3">
                        <div class="col-md-2">
                            <label for="tanggal_dari" class="form-label fw-bold">Dari Tanggal</label>
                            <input type="date" name="tanggal_dari" id="tanggal_dari" class="form-control" value="<?= $tanggal_dari ?>" required>
                        </div>
                        <div class="col-md-2">
                            <label for="tanggal_sampai" class="form-label fw-bold">Sampai Tanggal</label>
                            <input type="date" name="tanggal_sampai" id="tanggal_sampai" class="form-control" value="<?= $tanggal_sampai ?>" required>
                        </div>
                        <div class="col-md-2">
                            <label for="kelas_id" class="form-label fw-bold">Kelas</label>
                            <select name="kelas_id" id="kelas_id" class="form-select select2">
                                <option value="">-- Semua Kelas --</option>
                                <?php foreach($kelas_list as $k): ?>
                                    <option value="<?= $k['id'] ?>" <?= ($kelas_id == $k['id']) ? 'selected' : '' ?>>
                                        <?= esc($k['nama_kelas']) ?> (<?= esc($k['tingkatan']) ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="jenis" class="form-label fw-bold">Jenis Setoran</label>
                            <select name="jenis" id="jenis" class="form-select">
                                <option value="">-- Semua Jenis --</option>
                                <option value="bacaan" <?= ($jenis == 'bacaan') ? 'selected' : '' ?>>Bacaan (Bin-Nazhar)</option>
                                <option value="hafalan" <?= ($jenis == 'hafalan') ? 'selected' : '' ?>>Hafalan (Bil-Ghaib)</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="siswa_id" class="form-label fw-bold">Siswa</label>
                            <select name="siswa_id" id="siswa_id" class="form-select select2">
                                <option value="">-- Semua Siswa --</option>
                                <?php foreach($siswa_list as $s): ?>
                                    <option value="<?= $s['id'] ?>" <?= ($siswa_id == $s['id']) ? 'selected' : '' ?>>
                                        <?= esc($s['nama_siswa']) ?> (<?= esc($s['nis']) ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-bold">&nbsp;</label>
                            <button type="submit" class="btn btn-primary w-100"><i class="fas fa-search"></i> Filter</button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Statistics -->
            <div class="mb-4">
                <div class="d-flex flex-wrap gap-2">
                    <div class="stat-box total">
                        <i class="fas fa-book-open me-2"></i>Total Setoran: <strong><?= number_format($total_setoran) ?></strong>
                    </div>
                    <div class="stat-box lancar">
                        <i class="fas fa-check-circle me-2"></i>Lancar: <strong><?= number_format($total_lancar) ?></strong>
                    </div>
                    <div class="stat-box tidak-lancar">
                        <i class="fas fa-times-circle me-2"></i>Tidak Lancar: <strong><?= number_format($total_tidak_lancar) ?></strong>
                    </div>
                </div>
            </div>

            <!-- Table Data -->
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <strong><i class="fas fa-table me-2"></i>Data Setoran</strong>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th width="10%">Tanggal</th>
                                <th width="10%">NIS</th>
                                <th width="15%">Nama Siswa</th>
                                <th width="12%">Kelas</th>
                                <th width="10%">Jenis</th>
                                <th width="15%">Surat - Ayat</th>
                                <th width="12%">Status</th>
                              
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($setoran)): ?>
                                <?php foreach ($setoran as $s): ?>
                                    <tr>
                                        <td><?= date('d-m-Y', strtotime($s['tanggal'])) ?></td>
                                        <td><strong><?= esc($s['nis']) ?></strong></td>
                                        <td><?= esc($s['nama_siswa']) ?></td>
                                        <td><?= esc($s['nama_kelas']) ?> <br><small class="text-muted"><?= esc($s['tingkatan']) ?></small></td>
                                        <td>
                                            <?php if ($s['jenis'] == 'bacaan'): ?>
                                                <span class="badge bg-primary">Bacaan</span>
                                            <?php else: ?>
                                                <span class="badge bg-success">Hafalan</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <strong><?= esc($s['surat']) ?></strong> <br>
                                            <small class="text-muted">Ayat: <?= esc($s['ayat']) ?></small>
                                        </td>
                                        <td>
                                            <?php if ($s['keterangan'] == 'lancar'): ?>
                                                <span class="badge bg-success"><i class="fas fa-check-circle me-1"></i>Lancar</span>
                                            <?php else: ?>
                                                <span class="badge bg-warning text-dark"><i class="fas fa-exclamation-circle me-1"></i>Tidak Lancar</span>
                                            <?php endif; ?>
                                        </td>
                                       
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">
                                        <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
                                        <strong>Tidak ada data setoran untuk periode ini</strong>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Info Section -->
            <div class="row mt-4">
                <div class="col-md-12">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Informasi:</strong> Laporan ini menampilkan data setoran Al-Qur'an dari siswa dalam periode yang dipilih. 
                        Anda dapat memfilter berdasarkan tanggal, kelas, jenis setoran, atau siswa spesifik.
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function() {
        $('.select2').select2({
            width: '100%'
        });

        // Ketika kelas berubah, update daftar siswa
        $('#kelas_id').change(function() {
            var kelasId = $(this).val();
            if (kelasId) {
                // Reload halaman dengan kelas yang dipilih
                document.getElementById('formFilter').submit();
            }
        });
    });

    function lihatDetail(id) {
        alert('Fitur detail masih dalam pengembangan. ID Setoran: ' + id);
    }

    function editSetoran(id) {
        alert('Fitur edit masih dalam pengembangan. ID Setoran: ' + id);
    }
</script>
</body>
</html>
