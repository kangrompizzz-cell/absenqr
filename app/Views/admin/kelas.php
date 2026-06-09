<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Kelas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .sidebar { position: fixed; top: 0; left: 0; height: 100vh; width: 250px; z-index: 100; }
        .main-content { margin-left: 250px; padding: 20px; width: calc(100% - 250px); transition: margin-left 0.3s ease, width 0.3s ease; }
        body.admin-sidebar-collapsed .main-content { margin-left: 0; width: 100%; }
        .nav-tabs .nav-link { color: #495057; }
        .nav-tabs .nav-link.active { font-weight: bold; }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <?= view('admin/layout/sidebar', ['active' => 'kelas']) ?>
        <main class="col-md-10 ms-sm-auto px-md-4 main-content">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Manajemen Kelas</h1>
            </div>

            <?php if(session()->getFlashdata('success')): ?>
                <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
            <?php endif; ?>
            <?php if(session()->getFlashdata('error')): ?>
                <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
            <?php endif; ?>

            <ul class="nav nav-tabs" id="myTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="kelas-tab" data-bs-toggle="tab" data-bs-target="#kelas" type="button" role="tab">Daftar Kelas</button>
                </li>
            </ul>
            <div class="tab-content mt-3">
                <div class="tab-pane fade show active" id="kelas" role="tabpanel">
                    <div class="mb-3">
                        <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#tambahKelasModal"><i class="fas fa-plus"></i> Tambah Kelas</button>
                        <button class="btn btn-danger btn-sm" id="hapusMassalKelas"><i class="fas fa-trash-alt"></i> Hapus Terpilih</button>
                    </div>
                    <form method="post" id="formHapusKelasMassal" action="/admin/kelas/hapus-massal">
                        <?= csrf_field() ?>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead class="table-light">
                                    <tr>
                                        <th width="30"><input type="checkbox" id="checkAllKelas"></th>
                                        <th>Nama Kelas</th>
                                        <th>Tingkatan</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(isset($kelas) && !empty($kelas)): ?>
                                        <?php foreach($kelas as $k): ?>
                                        <tr>
                                            <td><input type="checkbox" name="ids[]" class="kelasCheckbox" value="<?= $k['id'] ?>"></td>
                                            <td><?= esc($k['nama_kelas']) ?></td>
                                            <td><?= esc($k['tingkatan']) ?></td>
                                            <td>
                                                <button type="button" class="btn btn-sm btn-warning btn-edit-kelas" 
                                                    data-id="<?= $k['id'] ?>" 
                                                    data-nama="<?= esc($k['nama_kelas']) ?>" 
                                                    data-tingkatan="<?= $k['tingkatan'] ?>">
                                                    <i class="fas fa-edit"></i> Edit
                                                </button>
                                                <a href="<?= site_url('admin/kelas/hapus/'.$k['id']) ?>" class="btn btn-sm btn-danger btn-hapus-tunggal">
                                                    <i class="fas fa-trash"></i> Hapus
                                                </a>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr><td colspan="4" class="text-center">Belum ada data kelas</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</div>

<div class="modal fade" id="tambahKelasModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="post" action="/admin/kelas/tambah">
                <?= csrf_field() ?>
                <div class="modal-header"><h5>Tambah Kelas</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="mb-2"><label>Nama Kelas</label><input type="text" name="nama_kelas" class="form-control" required></div>
                    <div class="mb-2"><label>Tingkatan</label>
                        <select name="tingkatan" class="form-select" required>
                            <option value="">-- Pilih Tingkatan --</option>
                            <option value="1">Kelas 1</option>
                            <option value="2">Kelas 2</option>
                            <option value="3">Kelas 3</option>
                            <option value="4">Kelas 4</option>
                            <option value="5">Kelas 5</option>
                            <option value="6">Kelas 6</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer"><button type="submit" class="btn btn-primary">Simpan</button></div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="editKelasModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="post" id="editKelasForm">
                <?= csrf_field() ?>
                <div class="modal-header"><h5>Edit Kelas</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <input type="hidden" name="id" id="edit_kelas_id">
                    <div class="mb-2"><label>Nama Kelas</label><input type="text" name="nama_kelas" id="edit_kelas_nama" class="form-control" required></div>
                    <div class="mb-2"><label>Tingkatan</label>
                        <select name="tingkatan" id="edit_kelas_tingkatan" class="form-select" required>
                            <option value="">-- Pilih Tingkatan --</option>
                            <option value="1">Kelas 1</option>
                            <option value="2">Kelas 2</option>
                            <option value="3">Kelas 3</option>
                            <option value="4">Kelas 4</option>
                            <option value="5">Kelas 5</option>
                            <option value="6">Kelas 6</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer"><button type="submit" class="btn btn-primary">Update</button></div>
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
        
        // 1. NOTIFIKASI TOAST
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

        // 2. LOGIKA CHECKBOX MASSAL
        $('#checkAllKelas').click(function() {
            $('.kelasCheckbox').prop('checked', $(this).prop('checked'));
        });

        // 3. HAPUS MASSAL KELAS
        $('#hapusMassalKelas').click(function(e) {
            e.preventDefault();
            var jumlah = $('.kelasCheckbox:checked').length;
            
            if(jumlah === 0) {
                Swal.fire({
                    icon: 'info',
                    title: 'Pemberitahuan',
                    text: 'Silakan pilih minimal satu kelas terlebih dahulu!',
                    confirmButtonColor: '#3085d6'
                });
                return;
            }

            Swal.fire({
                title: 'Hapus Terpilih?',
                text: "Anda akan menghapus " + jumlah + " kelas sekaligus?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: '<i class="fas fa-trash-alt"></i> Ya, Hapus Semua!',
                cancelButtonText: 'Batal',
                customClass: { popup: 'rounded-4 shadow' }
            }).then((result) => {
                if (result.isConfirmed) {
                    $('#formHapusKelasMassal').submit();
                }
            });
        });

        // 4. HAPUS SATUAN
        $('.btn-hapus-tunggal').click(function(e) {
            e.preventDefault();
            const urlTujuan = $(this).attr('href');

            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: 'Data kelas ini akan dihapus permanen.',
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

        // 5. MODAL EDIT KELAS TRIGGER
        $('.btn-edit-kelas').click(function() {
            $('#edit_kelas_id').val($(this).data('id'));
            $('#edit_kelas_nama').val($(this).data('nama'));
            $('#edit_kelas_tingkatan').val($(this).data('tingkatan')); // Mengisi otomatis select option tingkatan (1-6)
            $('#editKelasForm').attr('action', '/admin/kelas/edit/' + $(this).data('id'));
            $('#editKelasModal').modal('show');
        });
        
    });
</script>
</body>
</html>