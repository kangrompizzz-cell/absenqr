<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Absensi Guru</title>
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
        <?= view('admin/layout/sidebar', ['active' => 'absensi_guru']) ?>
        <main class="col-md-10 ms-sm-auto px-md-4 main-content">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Absensi Guru</h1>
            </div>

            <form method="get" action="/admin/absensi-guru" class="row g-3 mb-4">
                <div class="col-md-4">
                    <label>Tanggal</label>
                    <input type="date" name="tanggal" class="form-control" value="<?= $tanggal ?? date('Y-m-d') ?>">
                </div>
                <div class="col-md-4 align-self-end">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Tampilkan</button>
                </div>
            </form>

            <form method="post" action="/admin/absensi-guru/simpan">
                <?= csrf_field() ?>
                <input type="hidden" name="tanggal" value="<?= $tanggal ?? date('Y-m-d') ?>">
                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>NUPTK</th>
                                <th>Nama Guru</th>
                                <th>Masuk</th>
                                <th>Pulang</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($guru_list)): ?>
                                <?php foreach($guru_list as $g): ?>
                                <?php 
                                    // Default status diubah menjadi 'belum_absen' untuk membedakan dengan 'alpha' sengaja
                                    $status = 'belum_absen';
                                    $waktu_masuk = null;
                                    $waktu_pulang = null;

                                    foreach($absensi as $a){
                                        if($a['guru_id'] == $g['id']){
                                            $status = $a['status'];
                                            $waktu_masuk = $a['waktu_masuk'];
                                            $waktu_pulang = $a['waktu_pulang'];
                                            break;
                                        }
                                    }
                                ?>
                                <tr class="<?= $status == 'belum_absen' ? 'table-warning-subtle' : '' ?>">
                                    <td><?= $g['nuptk'] ?? '-' ?></td>
                                    <td>
                                        <strong><?= $g['name'] ?></strong>
                                       
                                    </td>
                                    <td>
                                        <?= $waktu_masuk ?: '<span class="text-muted-50">-</span>' ?>
                                    </td>
                                    <td>
                                        <?= $waktu_pulang ?: '<span class="text-muted-50">-</span>' ?>
                                    </td>
                                    <td>
                                        <input type="hidden" name="guru_id[]" value="<?= $g['id'] ?>">
                                        <select name="status[]" class="form-select status-select">
                                            <option value="belum_absen" <?= $status=='belum_absen' ? 'selected' : '' ?>>-- Belum Absen --</option>
                                            <option value="hadir" <?= $status=='hadir' ? 'selected' : '' ?>>Hadir</option>
                                            <option value="izin" <?= $status=='izin' ? 'selected' : '' ?>>Izin</option>
                                            <option value="sakit" <?= $status=='sakit' ? 'selected' : '' ?>>Sakit</option>
                                            <option value="alpha" <?= $status=='alpha' ? 'selected' : '' ?>>Alpha</option>
                                        </select>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="5" class="text-center py-3">Belum ada data guru</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <?php if(!empty($guru_list)): ?>
                <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Simpan Absensi</button>
                <?php endif; ?>
            </form>
        </main>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    $(document).ready(function() {
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3500,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        });

        <?php if (session()->getFlashdata('success')) : ?>
            Toast.fire({ icon: 'success', title: '<?= session()->getFlashdata('success') ?>' });
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')) : ?>
            Toast.fire({ icon: 'error', title: '<?= session()->getFlashdata('error') ?>' });
        <?php endif; ?>
    });
</script>
</body>
</html>