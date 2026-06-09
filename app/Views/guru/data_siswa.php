<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa - Dashboard Guru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
    <style>
        /* Mengikuti spesifikasi sidebar baru guru Anda yang berukuran 240px */
        .main-content { margin-left: 240px; padding: 25px; width: calc(100% - 240px); transition: all 0.3s; }
        body.guru-sidebar-collapsed .main-content { margin-left: 0; width: 100%; }
        .filter-card { background: #f8f9fa; border-radius: 10px; padding: 15px; margin-bottom: 20px; box-shadow: 0 0.125rem 0.25rem rgba(0,0,0,0.075); }
        .select2-container--bootstrap-5 .select2-selection { height: 38px; line-height: 1.5; }
    </style>
</head>
<body>
<div class="container-fluid p-0">
    <?= view('guru/layout/sidebar', ['active' => 'data_siswa']) ?>

    <main class="main-content">
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="h2">Data Siswa</h1>
        </div>

        <div class="filter-card">
            <form method="get" action="/guru/data-siswa" id="formFilter">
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
                        <a href="/guru/data-siswa" class="btn btn-secondary"><i class="fas fa-sync-alt"></i> Reset Filter</a>
                    </div>
                </div>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th width="50" class="text-center">No</th>
                        <th>NIS</th>
                        <th>Nama Siswa</th>
                        <th>Jenis Kelamin</th>
                        <th>Kelas</th>
                        <th>Tingkatan</th>
                        <th width="100" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($siswa)): ?>
                        <?php $no = 1; foreach($siswa as $s): ?>
                        <tr>
                            <td class="text-center"><?= $no++ ?></td>
                            <td><?= esc($s['nis']) ?></td>
                            <td><?= esc($s['nama_siswa']) ?></td>
                            <td><?= $s['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan' ?></td>
                            <td><?= esc($s['nama_kelas'] ?? '-') ?></td>
                            <td><?= esc($s['tingkatan'] ?? '-') ?></td>
                            <td class="text-center">
                                <button type="button" class="btn btn-sm btn-info text-white btn-show-qr"
                                    data-id="<?= $s['id'] ?>"
                                    data-nama="<?= esc($s['nama_siswa']) ?>">
                                    <i class="fas fa-qrcode"></i> QR
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="7" class="text-center py-4 text-muted">Belum ada data siswa</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>

<div class="modal fade" id="qrModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content rounded-4 shadow">
            <div class="modal-header">
                <h5 class="modal-title">QR Code Siswa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <img id="qrImage" src="" class="img-fluid rounded mb-3" style="max-width: 220px; border: 1px solid #ddd; padding: 10px;" alt="QR Code">
                <p id="qrNama" class="fw-bold text-dark mb-3"></p>
                <a id="qrDownload" href="#" class="btn btn-success btn-sm w-100" download><i class="fas fa-download"></i> Download PNG</a>
                <div id="qrNotFound" class="alert alert-warning mt-3 d-none"><i class="fas fa-exclamation-triangle"></i> QR belum digenerate</div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    $(document).ready(function() {
        // Inisialisasi Select2 dengan tema Bootstrap 5
        $('#kelas_id').select2({
            theme: 'bootstrap-5',
            width: '100%',
            placeholder: '-- Semua Kelas --',
            allowClear: true
        });

        // Konfigurasi Toast SweetAlert2 untuk notifikasi flashdata
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            customClass: { popup: 'rounded-4 shadow-sm' }
        });

        <?php if (session()->getFlashdata('success')) : ?>
            Toast.fire({ icon: 'success', title: '<?= session()->getFlashdata('success') ?>' });
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')) : ?>
            Toast.fire({ icon: 'error', title: '<?= session()->getFlashdata('error') ?>' });
        <?php endif; ?>

        // Logika penampilan QR Code siswa
        $('.btn-show-qr').click(function(e) {
            e.preventDefault();
            var id = $(this).data('id');
            var nama = $(this).data('nama');
            var qrUrl = '/assets/qrcodes/siswa_' + id + '.png';

            $('#qrImage').removeClass('d-none');
            $('#qrNotFound').addClass('d-none');
            $('#qrDownload').removeClass('d-none').attr('href', qrUrl).attr('download', 'qr_' + id + '.png');
            $('#qrNama').text(nama);
            $('#qrImage').attr('src', qrUrl);

            $.ajax({
                url: qrUrl,
                type: 'HEAD',
                error: function() {
                    $('#qrImage').addClass('d-none');
                    $('#qrNotFound').removeClass('d-none');
                    $('#qrDownload').addClass('d-none');
                }
            });

            $('#qrModal').modal('show');
        });
    });
</script>
</body>
</html>