<?php

namespace Config;

$routes = Services::routes();

$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Auth');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();

// Root
$routes->get('/', 'Auth::login');

// Auth
$routes->get('/login', 'Auth::login');
$routes->post('/auth/login', 'Auth::doLogin');
$routes->get('/logout', 'Auth::logout');

// Admin
$routes->group('admin', ['filter' => 'auth'], function($routes) {
    $routes->get('dashboard', 'Admin::dashboard');
    $routes->get('absensi-siswa', 'Admin::absensiSiswa');
    $routes->post('absensi-siswa/simpan', 'Admin::simpanAbsensiSiswa');
    $routes->get('absensi-guru', 'Admin::absensiGuru');
    $routes->post('absensi-guru/simpan', 'Admin::simpanAbsensiGuru');
    $routes->get('data-siswa', 'Admin::dataSiswa');
    $routes->post('data-siswa/tambah', 'Admin::tambahSiswa');
    $routes->post('data-siswa/edit/(:num)', 'Admin::editSiswa/$1');
    $routes->get('data-siswa/hapus/(:num)', 'Admin::hapusSiswa/$1');
    $routes->post('data-siswa/import', 'Admin::importSiswaExcel');
    $routes->post('data-siswa/cari', 'Admin::cariSiswa');
    $routes->get('data-guru', 'Admin::dataGuru');
    $routes->post('data-guru/tambah', 'Admin::tambahGuru');
    $routes->post('data-guru/edit/(:num)', 'Admin::editGuru/$1');
    $routes->get('data-guru/hapus/(:num)', 'Admin::hapusGuru/$1');
    $routes->post('data-guru/import', 'Admin::importGuruExcel');
    $routes->get('kelas', 'Admin::daftarKelas');
    $routes->post('kelas/tambah', 'Admin::tambahKelas');
    $routes->post('kelas/edit/(:num)', 'Admin::editKelas/$1');
    $routes->get('kelas/hapus/(:num)', 'Admin::hapusKelas/$1');
    $routes->get('generate-qr', 'Admin::generateQRView');
    $routes->get('generate-qr/all', 'Admin::generateAllQR');
    $routes->get('generate-qr/kelas/(:num)', 'Admin::generateQRKelas/$1');
    $routes->get('generate-qr/guru', 'Admin::generateQRGuru');
    $routes->get('download-qr/all', 'Admin::downloadQRAll');
    $routes->get('download-qr/kelas/(:num)', 'Admin::downloadQRKelas/$1');
    $routes->get('laporan-siswa', 'Admin::laporanSiswa');
    $routes->match(['get', 'post'], 'laporan-siswa/generate', 'Admin::generateLaporanSiswa');
    $routes->get('laporan-guru', 'Admin::laporanGuru');
    $routes->match(['get', 'post'], 'laporan-guru/generate', 'Admin::generateLaporanGuru');
    $routes->get('data-petugas', 'Admin::dataPetugas');
    $routes->post('data-petugas/tambah', 'Admin::tambahPetugas');
    $routes->match(['get','post'], 'data-petugas/ganti-password/(:num)', 'Admin::updatePasswordPetugas/$1');
    $routes->get('data-petugas/hapus/(:num)', 'Admin::hapusPetugas/$1');
    $routes->get('pengaturan', 'Admin::pengaturan');
    $routes->post('pengaturan/simpan', 'Admin::simpanPengaturan');
    $routes->get('admin/create-account', 'Admin::createAccount');
    $routes->post('admin/store-account', 'Admin::storeAccount');
    $routes->post('data-siswa/hapus-massal', 'Admin::hapusSiswaMassal');
    $routes->post('kelas/hapus-massal', 'Admin::hapusKelasMassal');
    $routes->get('scan', 'Scan::index');
    $routes->post('scan/proses_absensi', 'Scan::proses_absensi');
    $routes->get('print-qr/(:segment)', 'Admin::printQr/$1');
    $routes->get('print-qr/(:segment)/(:num)', 'Admin::printQr/$1/$2');
});

// Guru
$routes->group('guru', ['filter' => 'authguru'], function($routes) {
    $routes->get('dashboard', 'Guru::dashboard');
    $routes->get('absensi-siswa', 'Guru::absensiSiswa');
    $routes->get('absensi-siswa/form', 'Guru::getAbsensiForm');
    $routes->post('absensi-siswa/simpan', 'Guru::simpanAbsensiSiswa');
    $routes->get('data-siswa', 'Guru::dataSiswa');
    $routes->get('laporan-siswa', 'Guru::laporanSiswa');
    $routes->post('laporan-siswa/generate', 'Guru::generateLaporanSiswa');
    $routes->get('setoran-quran', 'Guru::setoranQuran');
    $routes->post('simpan-setoran-quran', 'Guru::simpanSetoranQuran');
    $routes->get('laporan-setoran', 'Guru::laporanSetoran');
    $routes->get('logout', 'Guru::logout');
});

// Scan QR
$routes->get('scan', 'Scan::index');
$routes->post('scan/proses_absensi', 'Scan::proses_absensi');
$routes->post('scan/absen/siswa/(:num)', 'Scan::absenSiswa/$1');
$routes->post('scan/absen/guru/(:num)', 'Scan::absenGuru/$1');