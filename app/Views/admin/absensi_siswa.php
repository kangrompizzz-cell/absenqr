<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Absensi Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .sidebar { position: fixed; top: 0; left: 0; height: 100vh; width: 250px; z-index: 100; }
        .main-content { margin-left: 250px; padding: 20px; width: calc(100% - 250px); transition: margin-left 0.3s ease, width 0.3s ease; }
        body.admin-sidebar-collapsed .main-content { margin-left: 0; width: 100%; }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <?= view('admin/layout/sidebar', ['active' => 'absensi_siswa']) ?>
        <main class="col-md-10 ms-sm-auto px-md-4 main-content">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Absensi Siswa</h1>
            </div>

            <form method="get" action="/admin/absensi-siswa" class="row g-3 mb-4">
                <div class="col-md-4">
                    <label>Tanggal</label>
                    <input type="date" name="tanggal" class="form-control" value="<?= $tanggal ?? date('Y-m-d') ?>">
                </div>
                <div class="col-md-4">
                    <label>Kelas</label>
                    <select name="kelas_id" class="form-select">
                        <option value="">-- Semua Kelas --</option>
                        <?php foreach($kelas_list as $k): ?>
                        <option value="<?= $k['id'] ?>" <?= ($kelas_id ?? '') == $k['id'] ? 'selected' : '' ?>>
                            <?= $k['nama_kelas'] ?> - (<?= $k['tingkatan'] ?>) 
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

            <form method="post" action="/admin/absensi-siswa/simpan" id="absensiForm">
                <?= csrf_field() ?>
                <input type="hidden" name="tanggal" value="<?= $tanggal ?? date('Y-m-d') ?>">
                <div class="table-responsive">
                    <table class="table table-bordered">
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
            <td><?= $a['nis'] ?></td>
            <td><?= $a['nama_siswa'] ?></td>
            <td><?= $a['nama_kelas'] ?? '-' ?></td>
            <td><?= $a['waktu_masuk'] ?: '-' ?></td>
            <td><?= $a['waktu_pulang'] ?: '-' ?></td>
            <td>
                <!-- Input hidden untuk ID Siswa -->
                <input type="hidden" name="siswa_id[]" value="<?= $a['siswa_id'] ?>">
                
                <select name="status[]" class="form-select">
                    <option value="" <?= empty($a['status']) ? 'selected' : '' ?>>-- Belum Absen --</option>
                    <option value="hadir" <?= $a['status']=='hadir' ? 'selected' : '' ?>>Hadir</option>
                    <option value="izin" <?= $a['status']=='izin' ? 'selected' : '' ?>>Izin</option>
                    <option value="sakit" <?= $a['status']=='sakit' ? 'selected' : '' ?>>Sakit</option>
                    <option value="alpha" <?= $a['status']=='alpha' ? 'selected' : '' ?>>Alpha</option>
                </select>
            </td>
        </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr><td colspan="6" class="text-center">Tidak ada data siswa untuk kriteria ini</td></tr>
    <?php endif; ?>
</tbody>
</table>
</div>

<?php if(!empty($absensi)): ?>
<button type="submit" class="btn btn-success">Simpan Absensi</button>
<?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <?php if(!empty($absensi)): ?>
                <button type="submit" class="btn btn-success">Simpan Absensi</button>
                <?php endif; ?>
            </form>
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>