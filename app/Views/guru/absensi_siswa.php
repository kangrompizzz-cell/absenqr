<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Absensi Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { margin: 0; }
        .main-content { margin-left: 240px; padding: 24px; width: calc(100% - 240px); transition: margin-left 0.3s ease, width 0.3s ease; }
        body.guru-sidebar-collapsed .main-content { margin-left: 0; width: 100%; }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <?= view('guru/layout/sidebar', ['active' => 'absensi_siswa']) ?>
        <main class="col main-content">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3">Absensi Siswa</h1>
                   
                </div>
            </div>

            <form method="get" action="/guru/absensi-siswa" class="row g-3 mb-4">
                <div class="col-md-4">
                    <label class="form-label">Tanggal</label>
                    <input type="date" name="tanggal" class="form-control" value="<?= esc($tanggal ?? date('Y-m-d')) ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Kelas</label>
                    <select name="kelas_id" class="form-select">
                        <option value="">-- Semua Kelas --</option>
                        <?php foreach($kelas_list as $k): ?>
                        <option value="<?= $k['id'] ?>" <?= (isset($kelas_id) && $kelas_id == $k['id']) ? 'selected' : '' ?>>
                            <?= esc($k['nama_kelas']) ?> - (<?= $k['tingkatan'] ?>) 
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4 align-self-end">
                    <button type="submit" class="btn btn-primary">Tampilkan</button>
                </div>
            </form>

            <?php if(session()->getFlashdata('success')): ?>
                <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
            <?php endif; ?>

            <div id="absensiForm">
                <form method="post" action="/guru/absensi-siswa/simpan">
                    <?= csrf_field() ?>
                    <input type="hidden" name="tanggal" value="<?= esc($tanggal ?? date('Y-m-d')) ?>">
                    <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>NIS</th>
                                <th>Nama Siswa</th>
                                <th>Kelas</th>
                                <th>Masuk</th>
                                <th>Pulang</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($absensi)): ?>
                                <?php foreach($absensi as $a): ?>
                                <tr>
                                    <td><?= esc($a['nis']) ?></td>
                                    <td><?= esc($a['nama_siswa']) ?></td>
                                    <td><?= esc($a['nama_kelas'] ?? '-') ?></td>
                                    <td><?= esc($a['waktu_masuk'] ?: '-') ?></td>
                                    <td><?= esc($a['waktu_pulang'] ?: '-') ?></td>
                                    <td>
                                        <input type="hidden" name="siswa_id[]" value="<?= esc($a['siswa_id']) ?>">
                                        <select name="status[]" class="form-select">
                                             <option value="" <?= empty($a['status']) ? 'selected' : '' ?>>-- Belum Absen --</option>
                                            <option value="hadir" <?= ($a['status'] ?? '') === 'hadir' ? 'selected' : '' ?>>Hadir</option>
                                            <option value="izin" <?= ($a['status'] ?? '') === 'izin' ? 'selected' : '' ?>>Izin</option>
                                            <option value="sakit" <?= ($a['status'] ?? '') === 'sakit' ? 'selected' : '' ?>>Sakit</option>
                                            <option value="alpha" <?= ($a['status'] ?? '') === 'alpha' ? 'selected' : '' ?>>Alpha</option>
                                        </select>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="6" class="text-center">Tidak ada data absensi untuk kriteria ini.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <?php if(!empty($absensi)): ?>
                    <button type="submit" class="btn btn-success">Simpan Absensi</button>
                <?php endif; ?>
            </form>
            </div>
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
