<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= esc($title) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @page {
            size: A4 portrait;
            margin: 10mm;
        }

        body {
            font-family: Inter, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            margin: 0;
            background: #fff;
            color: #111;
        }

        .container-fluid {
            padding: 0;
        }

        .card {
            page-break-inside: avoid;
            break-inside: avoid;
            margin-bottom: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 14px;
            min-height: 260px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            background: #fff;
            text-align: center;
        }

        .badge-role {
            font-size: 10px;
            font-weight: 700;
            padding: 3px 8px;
            border-radius: 50px;
            text-transform: uppercase;
            display: inline-block;
            margin: 0 auto 8px auto;
            width: fit-content;
        }

        .badge-guru { background-color: #d1e7dd; color: #0f5132; }
        .badge-siswa { background-color: #cff4fc; color: #055160; }

        .card-title {
            margin-bottom: 2px;
            font-size: 14px;
            font-weight: 700;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .card-subtitle {
            margin-bottom: 8px;
            font-size: 11px;
            color: #666;
        }

        .qr-image {
            width: 130px;
            height: 130px;
            object-fit: contain;
            margin: 0 auto;
        }

        .card-footer-text {
            font-size: 11px;
            font-weight: 700;
            color: #4361ee;
            margin-top: 8px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .card-subfooter-text {
            font-size: 10px;
            font-weight: 500;
            color: #666;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .row-cols-print {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
        }

        .no-print {
            margin-bottom: 12px;
        }

        @media print {
            .no-print {
                display: none !important;
            }

            body {
                margin: 0;
            }

            .container-fluid {
                padding: 0;
            }

            .row-cols-print {
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 10px;
            }

            .card {
                border: 1px solid #ccc;
                box-shadow: none;
                padding: 10px;
                min-height: 240px;
            }

            .card-title {
                font-size: 13px;
            }

            .qr-image {
                width: 120px;
                height: 120px;
            }
        }
    </style>
</head>
<body>
<div class="container-fluid py-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start gap-3 mb-4">
        <div>
            <h1 class="h3 mb-1"><?= esc($title) ?></h1>
            <p class="text-muted mb-0">Cetak QR Code yang sudah digenerate. Gunakan tombol cetak untuk mencetak halaman ini.</p>
        </div>
        <div class="no-print">
            <button type="button" class="btn btn-primary" onclick="window.print()"><i class="fas fa-print"></i> Cetak</button>
            <a href="/admin/generate-qr" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
        </div>
    </div>

    <?php if (empty($list_qr)): ?>
        <div class="alert alert-warning">Tidak ada QR Code yang tersedia untuk dicetak.</div>
    <?php else: ?>
        <div class="row-cols-print">
            <?php foreach ($list_qr as $item): ?>
                <?php 
                    // Tentukan role apakah dia Guru berdasarkan data dari Controller
                    $is_guru = (isset($item['role']) && $item['role'] === 'guru');
                ?>
                <div>
                    <div class="card">
                        <div>
                            <?php if ($is_guru): ?>
                                <div class="badge-role badge-guru">Guru / Staf</div>
                                
                                <h5 class="card-title mb-1" title="<?= esc($item['nama'] ?? 'Nama Guru') ?>">
                                    <?= esc($item['nama'] ?? 'Nama Guru') ?>
                                </h5>
                                
                              

                         <?php else: ?>
                                <div class="badge-role badge-siswa">Siswa</div>
                                <h5 class="card-title mb-1" title="<?= esc($item['nama'] ?? 'Nama Siswa') ?>">
                                    <?= esc($item['nama'] ?? 'Nama Siswa') ?>
                                </h5>
                                
                              
<?php endif; ?>
                        </div>

                        <?php 
                            $src_qr = $item['qr'] ?? $item['qr_code'] ?? '';
                        ?>
                        <?php if (!empty($src_qr)): ?>
                            <img src="<?= esc($src_qr) ?>" alt="QR Code" class="qr-image">
                        <?php else: ?>
                            <div class="alert alert-danger mb-0 py-2" style="font-size: 11px;">QR belum tersedia.</div>
                        <?php endif; ?>

                        <div>
                            <div class="card-footer-text">SMK 2 AL-HIKMAH 1</div>
                            <div class="card-subfooter-text">
                                <?php if ($is_guru): ?>
                                   
                             
                                   
                                <?php endif; ?>
                            </div>
                        </div>

                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>