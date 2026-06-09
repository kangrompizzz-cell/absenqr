<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Guru</title>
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
        <?= view('admin/layout/sidebar', ['active' => 'data_guru']) ?>
        <main class="col-md-10 ms-sm-auto px-md-4 main-content">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Data Guru</h1>
            </div>

            <?php if(session()->getFlashdata('success')): ?>
                <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
            <?php endif; ?>

            <div class="mb-3">
                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#tambahGuruModal">Tambah Guru</button>
                <button type="button" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#importGuruModal">Import Excel</button>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>Username</th>
                            <th>Nama Guru</th>
                            <th>NUPTK</th>
                            <th>No HP</th>
                            <th>Alamat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($guru as $g): ?>
                        <tr>
                            <td><?= $g['username'] ?></td>
                            <td><?= $g['name'] ?></td>
                            <td><?= $g['nuptk'] ?? '-' ?></td>
                            <td><?= $g['phone'] ?? '-' ?></td>
                            <td><?= $g['address'] ?? '-' ?></td>
                           <td>
    <button class="btn btn-sm btn-info btn-show-qr-guru" data-id="<?= $g['id'] ?>" data-nama="<?= esc($g['name']) ?>">
        <i class="fas fa-qrcode"></i> QR
    </button>
    <button class="btn btn-sm btn-warning btn-edit-guru" data-id="<?= $g['id'] ?>" ...>Edit</button>
   <a href="javascript:void(0)" 
       class="btn btn-sm btn-danger btn-hapus-guru" 
       data-url="/admin/data-guru/hapus/<?= $g['id'] ?>">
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

<!-- Modal Tambah Guru -->
<div class="modal fade" id="tambahGuruModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="post" action="/admin/data-guru/tambah">
                <?= csrf_field() ?>
                <div class="modal-header"><h5>Tambah Guru</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div><label>Username</label><input type="text" name="username" class="form-control" required></div>
                    <div><label>Password</label><input type="password" name="password" class="form-control" required></div>
                    <div><label>Nama Lengkap</label><input type="text" name="name" class="form-control" required></div>
                    <div><label>NUPTK</label><input type="text" name="nuptk" class="form-control"></div>
                    <div><label>No HP</label><input type="text" name="phone" class="form-control"></div>
                    <div><label>Alamat</label><textarea name="address" class="form-control"></textarea></div>
                </div>
                <div class="modal-footer"><button type="submit" class="btn btn-primary">Simpan</button></div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Import Guru -->
<div class="modal fade" id="importGuruModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="post" action="/admin/data-guru/import" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <div class="modal-header"><h5>Import Excel Guru</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="alert alert-info">Format: Username, Password, Nama, NUPTK, No HP, Alamat</div>
                    <input type="file" name="file_excel" class="form-control" accept=".xlsx,.xls" required>
                </div>
                <div class="modal-footer"><button type="submit" class="btn btn-primary">Upload</button></div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Guru -->
<div class="modal fade" id="editGuruModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="post" id="editForm">
                <?= csrf_field() ?>
                <div class="modal-header"><h5>Edit Guru</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <input type="hidden" name="id" id="edit_id">
                    <div><label>Username</label><input type="text" name="username" id="edit_username" class="form-control" required></div>
                    <div><label>Password (kosongkan jika tidak diubah)</label><input type="password" name="password" class="form-control"></div>
                    <div><label>Nama Lengkap</label><input type="text" name="name" id="edit_name" class="form-control" required></div>
                    <div><label>NUPTK</label><input type="text" name="nuptk" id="edit_nuptk" class="form-control"></div>
                    <div><label>No HP</label><input type="text" name="phone" id="edit_phone" class="form-control"></div>
                    <div><label>Alamat</label><textarea name="address" id="edit_address" class="form-control"></textarea></div>
                </div>
                <div class="modal-footer"><button type="submit" class="btn btn-primary">Update</button></div>
            </form>
        </div>
    </div>
</div>
<!-- Modal QR Guru -->
<div class="modal fade" id="qrModalGuru" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">QR Code Guru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <img id="qrImageGuru" src="" class="img-fluid" style="max-width:250px; border:1px solid #ddd; padding:10px;">
                <p id="qrNamaGuru" class="mt-2 fw-bold"></p>
                <a id="qrDownloadGuru" href="#" class="btn btn-success btn-sm" download>
                    <i class="fas fa-download"></i> Download QR
                </a>
                <div id="qrNotFoundGuru" class="alert alert-warning mt-2 d-none">
                    QR code belum digenerate. Silakan generate di menu <strong>Generate QR</strong>.
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    $(document).ready(function() {
        
        // 1. KONFIGURASI AUTOMATIS UNTUK NOTIFIKASI TOAST (BERHASIL/GAGAL)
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

        // Deteksi Otomatis Flashdata Success dari CodeIgniter 4
        <?php if (session()->getFlashdata('success')) : ?>
            Toast.fire({
                icon: 'success',
                title: '<?= session()->getFlashdata('success') ?>'
            });
        <?php endif; ?>

        // Deteksi Otomatis Flashdata Error dari CodeIgniter 4
        <?php if (session()->getFlashdata('error')) : ?>
            Toast.fire({
                icon: 'error',
                title: '<?= session()->getFlashdata('error') ?>'
            });
        <?php endif; ?>


        // 2. KONFIRMASI HAPUS DATA GURU (ESTETIK)
        $('.btn-hapus-guru').click(function(e) {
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


        // 3. TRIGGER MODAL EDIT GURU (Membaca data-attribute)
        $('.btn-edit-guru').click(function() {
            var id = $(this).data('id');
            var username = $(this).data('username');
            var name = $(this).data('name');
            var nuptk = $(this).data('nuptk');
            var phone = $(this).data('phone');
            var address = $(this).data('address');
            
            $('#edit_id').val(id);
            $('#edit_username').val(username);
            $('#edit_name').val(name);
            $('#edit_nuptk').val(nuptk);
            $('#edit_phone').val(phone);
            $('#edit_address').val(address);
            $('#editForm').attr('action', '/admin/data-guru/edit/' + id);
            $('#editGuruModal').modal('show');
        });


        // 4. EVENT LIHAT QR CODE GURU
        $('.btn-show-qr-guru').click(function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            var id = $(this).data('id');
            var nama = $(this).data('nama');
            var qrUrl = '/assets/qrcodes/guru_' + id + '.png';
            
            $('#qrImageGuru').attr('src', qrUrl);
            $('#qrNamaGuru').text(nama);
            $('#qrDownloadGuru').attr('href', qrUrl);
            $('#qrNotFoundGuru').addClass('d-none');
            
            $.ajax({
                url: qrUrl,
                type: 'HEAD',
                error: function() {
                    $('#qrImageGuru').attr('src', '');
                    $('#qrNotFoundGuru').removeClass('d-none');
                    $('#qrDownloadGuru').attr('href', 'javascript:void(0)');
                },
                success: function() {
                    $('#qrDownloadGuru').attr('href', qrUrl);
                }
            });
            
            $('#qrModalGuru').modal('show');
        });
        
    });
</script>
</body>
</html>