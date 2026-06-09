<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Sistem Absensi QR' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .sidebar { min-height: 100vh; background-color: #343a40; }
        .sidebar a { color: #ddd; text-decoration: none; display: block; padding: 10px 15px; }
        .sidebar a:hover { background-color: #495057; color: white; }
        .sidebar .active { background-color: #007bff; color: white; }
        .main-content { padding: 20px; }
        .navbar-brand img { height: 30px; margin-right: 10px; }
        @media (max-width: 768px) { .sidebar { min-height: auto; } }
    </style>
</head>
<body>
<?php if (session()->get('logged_in')): ?>
<div class="container-fluid">
    <div class="row">
        <nav class="col-md-2 d-md-block sidebar p-0">
            <div class="text-center py-3">
                <h5 class="text-white">Absensi QR</h5>
            </div>
            <div class="nav flex-column">
                <?php if (session()->get('role') == 'admin'): ?>
                    <a href="/admin/dashboard" class="<?= (current_url(true)->getPath() == 'admin/dashboard') ? 'active' : '' ?>"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                    <a href="/admin/absensi-siswa" class="<?= (current_url(true)->getPath() == 'admin/absensi-siswa') ? 'active' : '' ?>"><i class="fas fa-users"></i> Absensi Siswa</a>
                    <a href="/admin/absensi-guru" class="<?= (current_url(true)->getPath() == 'admin/absensi-guru') ? 'active' : '' ?>"><i class="fas fa-chalkboard-user"></i> Absensi Guru</a>
                    <a href="/admin/data-siswa" class="<?= (current_url(true)->getPath() == 'admin/data-siswa') ? 'active' : '' ?>"><i class="fas fa-database"></i> Data Siswa</a>
                    <a href="/admin/data-guru" class="<?= (current_url(true)->getPath() == 'admin/data-guru') ? 'active' : '' ?>"><i class="fas fa-person-chalkboard"></i> Data Guru</a>
                    <a href="/admin/kelas" class="<?= (current_url(true)->getPath() == 'admin/kelas') ? 'active' : '' ?>"><i class="fas fa-school"></i> Kelas & Jurusan</a>
                    <a href="/admin/generate-qr" class="<?= (current_url(true)->getPath() == 'admin/generate-qr') ? 'active' : '' ?>"><i class="fas fa-qrcode"></i> Generate QR</a>
                    <a href="/admin/laporan-siswa" class="<?= (current_url(true)->getPath() == 'admin/laporan-siswa') ? 'active' : '' ?>"><i class="fas fa-chart-line"></i> Laporan Siswa</a>
                    <a href="/admin/laporan-guru" class="<?= (current_url(true)->getPath() == 'admin/laporan-guru') ? 'active' : '' ?>"><i class="fas fa-chart-simple"></i> Laporan Guru</a>
                    <a href="/admin/data-petugas" class="<?= (current_url(true)->getPath() == 'admin/data-petugas') ? 'active' : '' ?>"><i class="fas fa-user-shield"></i> Data Petugas</a>
                    <a href="/admin/pengaturan" class="<?= (current_url(true)->getPath() == 'admin/pengaturan') ? 'active' : '' ?>"><i class="fas fa-gear"></i> Pengaturan</a>
                <?php else: ?>
                    <a href="/guru/dashboard" class="<?= (current_url(true)->getPath() == 'guru/dashboard') ? 'active' : '' ?>"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                    <a href="/guru/absensi-siswa" class="<?= (current_url(true)->getPath() == 'guru/absensi-siswa') ? 'active' : '' ?>"><i class="fas fa-users"></i> Absensi Siswa</a>
                    <a href="/guru/laporan-siswa" class="<?= (current_url(true)->getPath() == 'guru/laporan-siswa') ? 'active' : '' ?>"><i class="fas fa-chart-line"></i> Laporan Siswa</a>
                <?php endif; ?>
                <hr class="text-white">
                <a href="/logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </nav>
        <main class="col-md-10 ms-sm-auto px-md-4 main-content">
<?php else: ?>
<!DOCTYPE html>
<html>
<head> ... </head>
<body class="bg-light">
    <div class="container mt-5">
<?php endif; ?>