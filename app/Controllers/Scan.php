<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\AbsensiGuruModel;
use App\Models\AbsensiSiswaModel;
use App\Models\GuruModel;
use App\Models\SiswaModel;

class Scan extends BaseController
{
    protected $absensiGuruModel;
    protected $absensiSiswaModel;
    protected $guruModel;
    protected $siswaModel;

    public function __construct()
    {
        $this->absensiGuruModel  = new AbsensiGuruModel();
        $this->absensiSiswaModel = new AbsensiSiswaModel();
        $this->guruModel = new GuruModel();
        $this->siswaModel = new SiswaModel();
    }

    // Menampilkan halaman kamera scanner
    public function index()
    {
        return view('scan');
    }

    // Memproses data yang dikirim oleh AJAX
    public function proses_absensi()
    {
        // Mengambil raw data JSON dari request body fetch JS
        $json = $this->request->getJSON();

        if (empty($json) || !isset($json->qr_data)) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Kode QR Tidak Valid / Kosong'
            ]);
        }

        $qrData = trim($json->qr_data);
        // Menangkap tipe_absen (masuk / pulang) dari view, default-nya 'masuk' jika tidak dikirim
        $tipeAbsen = isset($json->tipe_absen) ? trim($json->tipe_absen) : 'masuk'; 
        
        $role = null;
        $id = null;

        // Dukung format QR berbentuk URL atau token sederhana
        if (preg_match('/^(guru|siswa)_(\d+)$/', $qrData, $matches)) {
            $role = $matches[1];
            $id = $matches[2];
        } else {
            $urlParts = parse_url($qrData);
            $path = isset($urlParts['path']) ? trim($urlParts['path'], '/') : trim($qrData, '/');

            if (preg_match('/^(?:scan\/absen)\/(siswa|guru)\/(\d+)$/', $path, $matches)) {
                $role = $matches[1];
                $id = $matches[2];
            }
        }

        if (empty($role) || empty($id)) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Format QR Code salah atau tidak dikenali.'
            ]);
        }

        $tanggalHariIni = date('Y-m-d');
        $waktuSekarang  = date('H:i:s');

        // ==========================================
        // LOGIKA 1: JIKA YANG SCAN ADALAH GURU
        // ==========================================
        if ($role === 'guru') {
            $guru = $this->guruModel->find($id);
            if (!$guru) {
                return $this->response->setJSON([
                    'status'  => 'error',
                    'message' => 'Data guru tidak ditemukan.'
                ]);
            }

            // Cek apakah sudah ada rekaman absensi hari ini
            $absen = $this->absensiGuruModel->where([
                'guru_id' => $id,
                'tanggal' => $tanggalHariIni
            ])->first();

            // KONDISI A: ADMIN MEMILIH ABSEN MASUK
            if ($tipeAbsen === 'masuk') {
                if ($absen && !empty($absen['waktu_masuk'])) {
                    return $this->response->setJSON([
                        'status'  => 'error',
                        'message' => 'Guru ' . $guru['name'] . ' sudah melakukan absen MASUK hari ini pada jam ' . $absen['waktu_masuk']
                    ]);
                }

                $dataInsert = [
                    'guru_id'     => $id,
                    'tanggal'     => $tanggalHariIni,
                    'waktu_masuk' => $waktuSekarang,
                    'status'      => 'hadir', // Langsung set hadir saat scan masuk sukses
                    'qr_token'    => $qrData,
                    'scanned_at'  => date('Y-m-d H:i:s')
                ];

                $this->absensiGuruModel->insert($dataInsert);
                return $this->response->setJSON([
                    'status'  => 'success',
                    'message' => 'Absensi MASUK Guru ' . $guru['name'] . ' berhasil tercatat pada jam ' . $waktuSekarang
                ]);
            } 
            
            // KONDISI B: ADMIN MEMILIH ABSEN PULANG
            else {
                if (!$absen) {
                    // Jika belum absen masuk tapi langsung scan pulang, buat baris baru dengan waktu_masuk kosong
                    $dataInsert = [
                        'guru_id'      => $id,
                        'tanggal'      => $tanggalHariIni,
                        'waktu_pulang' => $waktuSekarang,
                        'status'       => 'hadir',
                        'qr_token'     => $qrData,
                        'scanned_at'   => date('Y-m-d H:i:s')
                    ];
                    $this->absensiGuruModel->insert($dataInsert);
                } else {
                    if (!empty($absen['waktu_pulang'])) {
                        return $this->response->setJSON([
                            'status'  => 'error',
                            'message' => 'Guru ' . $guru['name'] . ' sudah melakukan absen PULANG hari ini pada jam ' . $absen['waktu_pulang']
                        ]);
                    }

                    $this->absensiGuruModel->update($absen['id'], [
                        'waktu_pulang' => $waktuSekarang,
                        'status'       => 'hadir',
                        'scanned_at'   => date('Y-m-d H:i:s')
                    ]);
                }

                return $this->response->setJSON([
                    'status'  => 'success',
                    'message' => 'Absensi PULANG Guru ' . $guru['name'] . ' berhasil tercatat pada jam ' . $waktuSekarang
                ]);
            }
        } 
        
        // ==========================================
        // LOGIKA 2: JIKA YANG SCAN ADALAH SISWA
        // ==========================================
        elseif ($role === 'siswa') {
            $siswa = $this->siswaModel->find($id);
            if (!$siswa) {
                return $this->response->setJSON([
                    'status'  => 'error',
                    'message' => 'Data siswa tidak ditemukan.'
                ]);
            }

            $absen = $this->absensiSiswaModel->where([
                'siswa_id' => $id,
                'tanggal'  => $tanggalHariIni
            ])->first();

            // KONDISI A: ADMIN MEMILIH ABSEN MASUK
            if ($tipeAbsen === 'masuk') {
                if ($absen && !empty($absen['waktu_masuk'])) {
                    return $this->response->setJSON([
                        'status'  => 'error',
                        'message' => 'Siswa ' . $siswa['nama_siswa'] . ' sudah melakukan absen MASUK hari ini pada jam ' . $absen['waktu_masuk']
                    ]);
                }

                $dataInsert = [
                    'siswa_id'    => $id,
                    'tanggal'     => $tanggalHariIni,
                    'waktu_masuk' => $waktuSekarang,
                    'status'      => 'hadir',
                    'qr_token'    => $qrData,
                    'scanned_at'  => date('Y-m-d H:i:s')
                ];

                $this->absensiSiswaModel->insert($dataInsert);
                return $this->response->setJSON([
                    'status'  => 'success',
                    'message' => 'Absensi MASUK Siswa ' . $siswa['nama_siswa'] . ' berhasil tercatat pada jam ' . $waktuSekarang
                ]);
            } 
            
            // KONDISI B: ADMIN MEMILIH ABSEN PULANG
            else {
                if (!$absen) {
                    $dataInsert = [
                        'siswa_id'     => $id,
                        'tanggal'      => $tanggalHariIni,
                        'waktu_pulang' => $waktuSekarang,
                        'status'       => 'hadir',
                        'qr_token'     => $qrData,
                        'scanned_at'   => date('Y-m-d H:i:s')
                    ];
                    $this->absensiSiswaModel->insert($dataInsert);
                } else {
                    if (!empty($absen['waktu_pulang'])) {
                        return $this->response->setJSON([
                            'status'  => 'error',
                            'message' => 'Siswa ' . $siswa['nama_siswa'] . ' sudah melakukan absen PULANG hari ini pada jam ' . $absen['waktu_pulang']
                        ]);
                    }

                    $this->absensiSiswaModel->update($absen['id'], [
                        'waktu_pulang' => $waktuSekarang,
                        'status'       => 'hadir',
                        'scanned_at'   => date('Y-m-d H:i:s')
                    ]);
                }

                return $this->response->setJSON([
                    'status'  => 'success',
                    'message' => 'Absensi PULANG Siswa ' . $siswa['nama_siswa'] . ' berhasil tercatat pada jam ' . $waktuSekarang
                ]);
            }
        }

        return $this->response->setJSON([
            'status'  => 'error',
            'message' => 'Gagal menyimpan data absensi. Tipe tidak dikenali.'
        ]);
    }
    
}