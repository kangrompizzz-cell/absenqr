<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Petugas</title>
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
        <?= view('admin/layout/sidebar', ['active' => 'data_petugas']) ?>
        <main class="col-md-10 ms-sm-auto px-md-4 main-content">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Data Petugas</h1>
                <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#tambahPetugasModal"><i class="fas fa-plus"></i> Tambah Petugas</button>
            </div>

            <?php if(session()->getFlashdata('success')): ?>
                <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead class="table-light">
                        <tr><th>Username</th><th>Nama</th><th>Role</th><th>Aksi</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach($petugas as $p): ?>
                        <tr>
                            <td><?= $p['username'] ?></td>
                            <td><?= $p['name'] ?></td>
                            <td><span class="badge bg-<?= $p['role']=='admin'?'danger':'info' ?>"><?= ucfirst($p['role']) ?></span></td>
                            <td>
                                <button type="button" class="btn btn-sm btn-warning btn-ganti-password" data-id="<?= $p['id'] ?>" data-username="<?= $p['username'] ?>">
                                    <i class="fas fa-key"></i> Ganti Password
                                </button>
                               <a href="javascript:void(0)" 
                                   class="btn btn-sm btn-danger btn-hapus-petugas" 
                                   data-url="/admin/data-petugas/hapus/<?= $p['id'] ?>">
                                    <i class="fas fa-trash"></i> Hapus
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</div>

<!-- Modal Ganti Password Petugas -->
<div class="modal fade" id="gantiPasswordModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="post" id="gantiPasswordForm" action="">
                <?= csrf_field() ?>
                <div class="modal-header"><h5>Ganti Password Petugas</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="mb-2"><label>Username</label><input type="text" id="gantiPasswordUsername" class="form-control" readonly></div>
                    <div class="mb-2"><label>Password Baru</label><input type="password" name="password" id="gantiPasswordInput" class="form-control" required></div>
                    <div class="mb-2"><label>Konfirmasi Password</label><input type="password" name="password_confirm" id="gantiPasswordConfirm" class="form-control" required></div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" id="toggleGantiPassword">
                        <label class="form-check-label" for="toggleGantiPassword">Tampilkan password</label>
                    </div>
                    <div class="alert alert-warning small">
                        Password lama tidak ditampilkan karena disimpan dalam bentuk hash. Gunakan fitur ini untuk mengganti password jika diperlukan.
                    </div>
                </div>
                <div class="modal-footer"><button type="submit" class="btn btn-primary">Simpan Password</button></div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Tambah Petugas -->
<div class="modal fade" id="tambahPetugasModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="post" action="/admin/data-petugas/tambah">
                <?= csrf_field() ?>
                <div class="modal-header"><h5>Tambah Petugas</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="mb-2"><label>Username</label><input type="text" name="username" class="form-control" required></div>
                    <div class="mb-2"><label>Password</label><input type="password" name="password" class="form-control" required></div>
                    <div class="mb-2"><label>Konfirmasi Password</label><input type="password" name="password_confirm" class="form-control" required></div>
                    <div class="mb-2"><label>Nama Lengkap</label><input type="text" name="name" class="form-control" required></div>
                    <div class="mb-2"><label>Role</label><select name="role" class="form-select"><option value="admin">Admin</option><option value="guru">Guru</option></select></div>
                </div>
                <div class="modal-footer"><button type="submit" class="btn btn-primary">Simpan</button></div>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    $(document).ready(function() {
        
        // 1. KONFIGURASI TOAST AUTOMATIS (BERHASIL/GAGAL)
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

        // Deteksi Flashdata Success dari CI4
        <?php if (session()->getFlashdata('success')) : ?>
            Toast.fire({ icon: 'success', title: '<?= session()->getFlashdata('success') ?>' });
        <?php endif; ?>

        // Deteksi Flashdata Error dari CI4
        <?php if (session()->getFlashdata('error')) : ?>
            Toast.fire({ icon: 'error', title: '<?= session()->getFlashdata('error') ?>' });
        <?php endif; ?>


        // 2. EVENT POP-UP KONFIRMASI HAPUS PETUGAS
        $('.btn-hapus-petugas').click(function(e) {
            e.preventDefault();
            const urlTujuan = $(this).data('url');

            Swal.fire({
                title: 'Apakah Anda yakin?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: '<i class="fas fa-trash"></i> Ya, Hapus!',
                cancelButtonText: 'Batal',
                customClass: { popup: 'rounded-4 shadow' }
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = urlTujuan;
                }
            });
        });

        $('.btn-ganti-password').click(function() {
            const id = $(this).data('id');
            const username = $(this).data('username');
            $('#gantiPasswordUsername').val(username);
            $('#gantiPasswordForm').attr('action', '/admin/data-petugas/ganti-password/' + id);
            $('#gantiPasswordModal').modal('show');
        });

        $('#toggleGantiPassword').change(function() {
            const type = $(this).is(':checked') ? 'text' : 'password';
            $('#gantiPasswordInput, #gantiPasswordConfirm').attr('type', type);
        });

    });
</script>
</body>
</html>