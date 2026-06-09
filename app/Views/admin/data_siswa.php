<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        .sidebar { position: fixed; top: 0; left: 0; height: 100vh; width: 250px; z-index: 100; }
        .main-content { margin-left: 250px; padding: 20px; width: calc(100% - 250px); transition: margin-left 0.3s ease, width 0.3s ease; }
        body.admin-sidebar-collapsed .main-content { margin-left: 0; width: 100%; }
        .filter-card { background: #f8f9fa; border-radius: 10px; padding: 15px; margin-bottom: 20px; box-shadow: 0 0.125rem 0.25rem rgba(0,0,0,0.075); }
        .select2-container--default .select2-selection--single { height: 38px; }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <?= view('admin/layout/sidebar', ['active' => 'data_siswa']) ?>
        <main class="col-md-10 ms-sm-auto px-md-4 main-content">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Data Siswa</h1>
            </div>

            <div class="filter-card">
                <form method="post" action="/admin/data-siswa/cari" id="formFilter">
                    <?= csrf_field() ?>
                    <div class="row align-items-end">
                        <div class="col-md-5">
                            <label for="kelas_id" class="form-label fw-bold">Filter Kelas</label>
                            <select name="kelas_id" id="kelas_id" class="form-select select2">
                                <option value="">-- Semua Kelas --</option>
                                <?php foreach($kelas_list as $k): ?>
                                <option value="<?= $k['id'] ?>" <?= (isset($kelas_id) && $kelas_id == $k['id']) ? 'selected' : '' ?>>
                                    <?= esc($k['nama_kelas']) ?> (Tingkatan <?= esc($k['tingkatan']) ?>)
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <button type="submit" class="btn btn-primary w-100"><i class="fas fa-search"></i> Cari</button>
                        </div>
                        <div class="col-md-4 text-end">
                            <a href="/admin/data-siswa" class="btn btn-secondary"><i class="fas fa-sync-alt"></i> Reset Filter</a>
                        </div>
                    </div>
                </form>
            </div>

            <div class="mb-3">
                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#tambahSiswaModal">
                    <i class="fas fa-plus"></i> Tambah Siswa
                </button>
                <button type="button" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#importSiswaModal">
                    <i class="fas fa-file-excel"></i> Import Excel
                </button>
            </div>

            <form method="post" action="/admin/data-siswa/hapus-massal" id="formHapusMassal">
                <?= csrf_field() ?>
                <div class="mb-2">
                    <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash-alt"></i> Hapus Terpilih</button>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-light">
                            <tr>
                                <th width="30"><input type="checkbox" id="checkAll"></th>
                                <th>NIS</th>
                                <th>Nama Siswa</th>
                                <th>Jenis Kelamin</th>
                                <th>Kelas</th>
                                <th>Tingkatan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($siswa)): ?>
                                <?php foreach($siswa as $s): ?>
                                <tr>
                                    <td><input type="checkbox" name="ids[]" class="siswaCheckbox" value="<?= $s['id'] ?>"></td>
                                    <td><?= esc($s['nis']) ?></td>
                                    <td><?= esc($s['nama_siswa']) ?></td>
                                    <td><?= $s['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan' ?></td>
                                    <td><?= esc($s['nama_kelas'] ?? '-') ?></td>
                                    <td><?= esc($s['tingkatan'] ?? '-') ?></td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-info btn-show-qr" 
                                            data-id="<?= $s['id'] ?>" 
                                            data-nama="<?= esc($s['nama_siswa']) ?>">
                                            <i class="fas fa-qrcode"></i> QR
                                        </button>
                                        <button type="button" class="btn btn-sm btn-warning btn-edit"
                                            data-id="<?= $s['id'] ?>"
                                            data-nis="<?= esc($s['nis']) ?>"
                                            data-nama="<?= esc($s['nama_siswa']) ?>"
                                            data-jk="<?= $s['jenis_kelamin'] ?>"
                                            data-kelas="<?= $s['kelas_id'] ?>">
                                            <i class="fas fa-edit"></i> Edit
                                        </button>
                                        <a href="javascript:void(0)" 
                                           class="btn btn-sm btn-danger btn-hapus-siswa" 
                                           data-url="/admin/data-siswa/hapus/<?= $s['id'] ?>">
                                             <i class="fas fa-trash"></i> Hapus
                                         </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="7" class="text-center">Belum ada data siswa</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </form>
        </main>
    </div>
</div>

<div class="modal fade" id="tambahSiswaModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content rounded-4 shadow">
            <form method="post" action="/admin/data-siswa/tambah">
                <?= csrf_field() ?>
                <div class="modal-header"><h5>Tambah Siswa</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="mb-2"><label>NIS</label><input type="text" name="nis" class="form-control" required></div>
                    <div class="mb-2"><label>Nama Siswa</label><input type="text" name="nama_siswa" class="form-control" required></div>
                    <div class="mb-2"><label>Jenis Kelamin</label><select name="jenis_kelamin" class="form-select"><option value="L">Laki-laki</option><option value="P">Perempuan</option></select></div>
                    <div class="mb-2"><label>Kelas</label>
                        <select name="kelas_id" class="form-select">
                            <?php foreach($kelas_list as $k): ?>
                                <option value="<?= $k['id'] ?>"><?= $k['nama_kelas'] ?> (Tingkatan <?= $k['tingkatan'] ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer"><button type="submit" class="btn btn-primary rounded-3">Simpan</button></div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="importSiswaModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content rounded-4 shadow">
            <form method="post" action="/admin/data-siswa/import" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <div class="modal-header"><h5>Import Excel Siswa</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="alert alert-info">Format: NIS, Nama, JK (L/P), ID Kelas</div>
                    <input type="file" name="file_excel" class="form-control" accept=".xlsx,.xls" required>
                </div>
                <div class="modal-footer"><button type="submit" class="btn btn-primary rounded-3">Upload</button></div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="editSiswaModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content rounded-4 shadow">
            <form method="post" id="editForm">
                <?= csrf_field() ?>
                <div class="modal-header"><h5>Edit Siswa</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <input type="hidden" name="id" id="edit_id">
                    <div class="mb-2"><label>NIS</label><input type="text" name="nis" id="edit_nis" class="form-control" required></div>
                    <div class="mb-2"><label>Nama Siswa</label><input type="text" name="nama_siswa" id="edit_nama" class="form-control" required></div>
                    <div class="mb-2"><label>Jenis Kelamin</label><select name="jenis_kelamin" id="edit_jk" class="form-select"><option value="L">Laki-laki</option><option value="P">Perempuan</option></select></div>
                    <div class="mb-2"><label>Kelas</label>
                        <select name="kelas_id" id="edit_kelas" class="form-select">
                            <?php foreach($kelas_list as $k): ?>
                                <option value="<?= $k['id'] ?>"><?= $k['nama_kelas'] ?> (Tingkatan <?= $k['tingkatan'] ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer"><button type="submit" class="btn btn-primary rounded-3">Update</button></div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="qrModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-sm">
        <div class="modal-content rounded-4 shadow">
            <div class="modal-header">
                <h5 class="modal-title">QR Code Siswa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <img id="qrImage" src="" class="img-fluid" style="max-width: 250px; border: 1px solid #ddd; padding: 10px;">
                <p id="qrNama" class="mt-2 fw-bold"></p>
                <a id="qrDownload" href="#" class="btn btn-success btn-sm w-100" download>
                    <i class="fas fa-download"></i> Download QR
                </a>
                <div id="qrNotFound" class="alert alert-warning mt-2 d-none">
                    QR code belum digenerate. Silakan generate terlebih dahulu di menu <strong>Generate QR</strong>.
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    $(document).ready(function() {
        $('.select2').select2({
            width: '100%',
            placeholder: '-- Semua Kelas --',
            allowClear: true
        });
        
        $('#checkAll').click(function() { 
            $('.siswaCheckbox').prop('checked', $(this).prop('checked')); 
        });

        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            customClass: { popup: 'rounded-4 shadow-sm' },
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

        $('#formHapusMassal').submit(function(e) {
            e.preventDefault();
            var currentForm = this;
            var jumlah = $('.siswaCheckbox:checked').length;
            
            if (jumlah === 0) {
                Swal.fire({
                    icon: 'info',
                    title: 'Pemberitahuan',
                    text: 'Silakan pilih minimal satu siswa terlebih dahulu!',
                    confirmButtonColor: '#3085d6',
                    customClass: { popup: 'rounded-4 shadow' }
                });
                return false;
            }

            Swal.fire({
                title: 'Hapus Terpilih?',
                text: "Anda akan menghapus " + jumlah + " siswa sekaligus?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: '<i class="fas fa-trash-alt"></i> Ya, Hapus Semua!',
                cancelButtonText: 'Batal',
                customClass: { popup: 'rounded-4 shadow' }
            }).then((result) => {
                if (result.isConfirmed) {
                    currentForm.submit();
                }
            });
        });

        $('.btn-hapus-siswa').click(function(e) {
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

        $('.btn-edit').click(function() {
            $('#edit_id').val($(this).data('id'));
            $('#edit_nis').val($(this).data('nis'));
            $('#edit_nama').val($(this).data('nama'));
            $('#edit_jk').val($(this).data('jk'));
            $('#edit_kelas').val($(this).data('kelas'));
            $('#editForm').attr('action', '/admin/data-siswa/edit/' + $(this).data('id'));
            $('#editSiswaModal').modal('show');
        });

        $('.btn-show-qr').click(function(e) {
            e.preventDefault();
            var id = $(this).data('id');
            var nama = $(this).data('nama');
            var qrUrl = '/assets/qrcodes/siswa_' + id + '.png';
            
            $('#qrImage').attr('src', qrUrl);
            $('#qrNama').text(nama);
            $('#qrDownload').attr('href', qrUrl);
            $('#qrNotFound').addClass('d-none');
            
            $.ajax({
                url: qrUrl,
                type: 'HEAD',
                error: function() {
                    $('#qrImage').attr('src', '');
                    $('#qrNotFound').removeClass('d-none');
                    $('#qrDownload').attr('href', 'javascript:void(0)');
                },
                success: function() {
                    $('#qrDownload').attr('href', qrUrl);
                }
            });
            
            $('#qrModal').modal('show');
        });
    });
</script>
</body>
</html>