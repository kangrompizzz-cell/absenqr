<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setoran Al-Qur'an - Dashboard Guru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        body { margin: 0; }
        .main-content { margin-left: 240px; padding: 24px; width: calc(100% - 240px); transition: margin-left 0.3s ease, width 0.3s ease; }
        body.guru-sidebar-collapsed .main-content { margin-left: 0; width: 100%; }
        .filter-card { background: #f8f9fa; border-radius: 10px; padding: 15px; margin-bottom: 20px; box-shadow: 0 0.125rem 0.25rem rgba(0,0,0,0.075); }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <?= view('guru/layout/sidebar', ['active' => 'setoran_quran']) ?>

        <main class="col main-content">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3">Setoran Bacaan & Hafalan Al-Qur'an</h1>
                </div>
            </div>

            <?php if(session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i><?= session()->getFlashdata('success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            <?php if(session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-times-circle me-2"></i><?= session()->getFlashdata('error') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="filter-card">
                <form method="get" action="/guru/setoran-quran" id="formFilter">
                    <div class="row align-items-end g-3">
                        <div class="col-md-3">
                            <label for="kelas_id" class="form-label fw-bold">Pilih Kelas</label>
                            <select name="kelas_id" id="kelas_id" class="form-select select2" required>
                                <option value="">-- Pilih Kelas --</option>
                                <?php foreach($kelas_list as $k): ?>
                                    <option value="<?= $k['id'] ?>" <?= ($kelas_id == $k['id']) ? 'selected' : '' ?>>
                                        <?= esc($k['nama_kelas']) ?> (<?= esc($k['tingkatan']) ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="tanggal" class="form-label fw-bold">Tanggal</label>
                            <input type="date" name="tanggal" id="tanggal" class="form-control" value="<?= $tanggal ?>" required>
                        </div>
                        <div class="col-md-3">
                            <label for="jenis" class="form-label fw-bold">Jenis Setoran</label>
                            <select name="jenis" id="jenis" class="form-select">
                                <option value="bacaan" <?= ($jenis == 'bacaan') ? 'selected' : '' ?>>Bacaan (Bin-Nazhar)</option>
                                <option value="hafalan" <?= ($jenis == 'hafalan') ? 'selected' : '' ?>>Hafalan (Bil-Ghaib)</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <button type="submit" class="btn btn-primary w-100"><i class="fas fa-search"></i> Buka Kelas</button>
                        </div>
                    </div>
                </form>
            </div>

            <?php if ($kelas_id && !empty($siswa)): ?>
                <form method="post" action="/guru/simpan-setoran-quran">
                    <?= csrf_field() ?>
                    <input type="hidden" name="tanggal" value="<?= $tanggal ?>">
                    <input type="hidden" name="jenis" value="<?= $jenis ?>">
                    
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th width="15%">NIS</th>
                                    <th width="25%">Nama Siswa</th>
                                    <th width="20%">Surat (Isi Manual)</th>
                                    <th width="15%">Ayat (Isi Manual)</th>
                                    <th width="25%">Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($siswa as $s): 
                                    // Tarik data lama jika anak ini sudah mengisi di tanggal & jenis tersebut
                                    $exist = $setoran_exist[$s['id']] ?? null;
                                ?>
                                    <tr>
                                        <td><?= esc($s['nis']) ?></td>
                                        <td>
                                            <?= esc($s['nama_siswa']) ?>
                                            <input type="hidden" name="siswa_id[]" value="<?= $s['id'] ?>">
                                        </td>
                                        <td>
                                            <input type="text" name="surat[]" class="form-control form-control-sm" placeholder="Contoh: Al-Baqarah" value="<?= $exist ? esc($exist['surat']) : '' ?>">
                                        </td>
                                        <td>
                                            <input type="text" name="ayat[]" class="form-control form-control-sm" placeholder="Contoh: 1-5" value="<?= $exist ? esc($exist['ayat']) : '' ?>">
                                        </td>
                                        <td>
                                            <select name="keterangan[]" class="form-select form-select-sm">
                                                <option value="lancar" <?= ($exist && $exist['keterangan'] == 'lancar') ? 'selected' : '' ?>>🟢 Lancar</option>
                                                <option value="tidak lancar" <?= ($exist && $exist['keterangan'] == 'tidak lancar') ? 'selected' : '' ?>>🔴 Tidak Lancar</option>
                                            </select>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="text-end mb-5">
                        <button type="submit" class="btn btn-success px-4"><i class="fas fa-save"></i> Simpan Setoran</button>
                    </div>
                </form>
            <?php elseif ($kelas_id): ?>
                <div class="alert alert-warning text-center">Belum ada data siswa di kelas ini.</div>
            <?php else: ?>
                <div class="alert alert-info text-center">Silakan pilih kelas, tanggal, dan jenis setoran terlebih dahulu untuk menampilkan form pengisian.</div>
            <?php endif; ?>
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
    });
</script>
</body>
</html>