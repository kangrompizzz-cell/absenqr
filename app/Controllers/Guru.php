<?php

namespace App\Controllers;

use App\Models\SiswaModel;
use App\Models\AbsensiSiswaModel;
use App\Models\KelasModel;
use App\Models\SetoranQuranModel;
use App\Models\PengaturanModel;

class Guru extends BaseController
{
    protected $siswaModel;
    protected $absensiSiswaModel;
    protected $kelasModel;
    protected $setoranQuranModel;
    protected $pengaturanModel;
    
    public function __construct()
    {
        $this->siswaModel = new SiswaModel();
        $this->absensiSiswaModel = new AbsensiSiswaModel();
        $this->kelasModel = new KelasModel();
        $this->setoranQuranModel = new SetoranQuranModel();
        $this->pengaturanModel = new PengaturanModel();
        
        if (!session()->get('logged_in') || session()->get('role') != 'guru') {
            return redirect()->to('/login');
        }
    }
    
    public function dashboard()
    {
        $data['total_siswa'] = $this->siswaModel->countAll();
        $data['total_kelas'] = $this->kelasModel->countAll();
        
        $kelasList = $this->kelasModel->findAll();
        $absensiHariIni = [];
        foreach ($kelasList as $kelas) {
            $absensiHariIni[$kelas['id']] = $this->absensiSiswaModel->getAbsensiByDate(date('Y-m-d'), $kelas['id']);
        }
        $data['kelas_list'] = $kelasList;
        $data['absensi_siswa_hari_ini'] = $absensiHariIni;
        $data['tingkat_kehadiran_siswa'] = $this->absensiSiswaModel->getTingkatKehadiran();
        
        // Data Setoran Qur'an untuk Dashboard
        $data['total_setoran_hari_ini'] = $this->setoranQuranModel->getTotalSetoranHariIni();
        $data['total_lancar'] = $this->setoranQuranModel->getTotalLancarHariIni();
        $data['total_tidak_lancar'] = $this->setoranQuranModel->getTotalTidakLancarHariIni();
        $data['setoran_terbaru'] = $this->setoranQuranModel->getSetoranTerbaru(5);
        
        return view('guru/dashboard', $data);
    }
    
    
    public function absensiSiswa()
    {
        $data['kelas_list'] = $this->kelasModel->findAll();
        $data['tanggal'] = $this->request->getVar('tanggal') ?? date('Y-m-d');
        $kelas_id = $this->request->getVar('kelas_id');
        $data['absensi'] = $this->absensiSiswaModel->getAbsensiByDate($data['tanggal'], $kelas_id);
        return view('guru/absensi_siswa', $data);
    }

    public function getAbsensiForm()
    {
        $tanggal = $this->request->getVar('tanggal') ?? date('Y-m-d');
        $kelas_id = $this->request->getVar('kelas_id');
        $data['tanggal'] = $tanggal;
        $data['kelas_id'] = $kelas_id;
        $data['absensi'] = $this->absensiSiswaModel->getAbsensiByDate($tanggal, $kelas_id);
        return view('guru/partials/absensi_form', $data);
    }

   public function dataSiswa()
    {
        
        $data['kelas_list'] = $this->kelasModel->findAll();
        
       
        $kelas_id = $this->request->getVar('kelas_id');

       
        $this->siswaModel->select('siswa.*, kelas.nama_kelas, kelas.tingkatan')
                         ->join('kelas', 'kelas.id = siswa.kelas_id', 'left');

        
        if (!empty($kelas_id)) {
            $this->siswaModel->where('siswa.kelas_id', $kelas_id);
            $data['kelas_id'] = $kelas_id;
        }

        $data['siswa'] = $this->siswaModel->findAll();

        return view('guru/data_siswa', $data);
    }
    public function simpanAbsensiSiswa()
    {
        $siswa_id = $this->request->getVar('siswa_id');
        $tanggal = $this->request->getVar('tanggal');
        $status = $this->request->getVar('status');
        foreach ($siswa_id as $key => $id) {
            $cek = $this->absensiSiswaModel->where('siswa_id', $id)->where('tanggal', $tanggal)->first();
            if ($cek) {
                $this->absensiSiswaModel->update($cek['id'], ['status' => $status[$key]]);
            } else {
                $this->absensiSiswaModel->insert([
                    'siswa_id' => $id,
                    'tanggal' => $tanggal,
                    'status' => $status[$key],
                    'waktu_masuk' => date('H:i:s')
                ]);
            }
        }
        session()->setFlashdata('success', 'Absensi berhasil disimpan');
        return redirect()->back();
    }
    // Halaman Input Setoran Qur'an
public function setoranQuran()
{
    $data['kelas_list'] = $this->kelasModel->findAll();
    $data['tanggal'] = $this->request->getVar('tanggal') ?? date('Y-m-d');
    $data['jenis'] = $this->request->getVar('jenis') ?? 'bacaan'; // default bacaan
    $kelas_id = $this->request->getVar('kelas_id');

    // Mengambil data siswa di kelas tersebut untuk di-looping di view
    if ($kelas_id) {
        $data['siswa'] = $this->siswaModel->where('kelas_id', $kelas_id)->findAll();
        
        // Ambil data setoran hari ini jika sudah pernah diinput sebelumnya (untuk edit otomatis)
        $existingSetoran = $this->setoranQuranModel->getSetoranByDate($data['tanggal'], $kelas_id, $data['jenis']);
        
        // Re-index array berdasarkan siswa_id agar mudah di-check di view
        $setoranIndexed = [];
        foreach ($existingSetoran as $s) {
            $setoranIndexed[$s['siswa_id']] = $s;
        }
        $data['setoran_exist'] = $setoranIndexed;
    } else {
        $data['siswa'] = [];
        $data['setoran_exist'] = [];
    }

    $data['kelas_id'] = $kelas_id;
    return view('guru/setoran_quran', $data);
}

// Proses Simpan / Update Setoran Qur'an
public function simpanSetoranQuran()
{
    $siswa_id = $this->request->getVar('siswa_id'); // array
    $tanggal = $this->request->getVar('tanggal');
    $jenis = $this->request->getVar('jenis');
    $surat = $this->request->getVar('surat'); // array
    $ayat = $this->request->getVar('ayat'); // array
    $keterangan = $this->request->getVar('keterangan'); // array

    if (!empty($siswa_id)) {
        foreach ($siswa_id as $key => $id) {
            // Abaikan jika form surat dan ayat kosong (artinya anak tersebut tidak setoran hari ini)
            if (empty($surat[$key]) && empty($ayat[$key])) {
                continue; 
            }

            // Cek apakah hari ini siswa tersebut sudah ada data setorannya
            $cek = $this->setoranQuranModel->where('siswa_id', $id)
                                           ->where('tanggal', $tanggal)
                                           ->where('jenis', $jenis)
                                           ->first();

            $dataSimpan = [
                'siswa_id'   => $id,
                'tanggal'    => $tanggal,
                'jenis'      => $jenis,
                'surat'      => $surat[$key],
                'ayat'       => $ayat[$key],
                'keterangan' => $keterangan[$key]
            ];

            if ($cek) {
                // Jika sudah ada, diupdate
                $this->setoranQuranModel->update($cek['id'], $dataSimpan);
            } else {
                // Jika belum ada, diinsert baru
                $this->setoranQuranModel->insert($dataSimpan);
            }
        }
        session()->setFlashdata('success', 'Data setoran Al-Qur\'an berhasil disimpan');
    } else {
        session()->setFlashdata('error', 'Tidak ada data siswa yang diproses');
    }

    return redirect()->back();
}

// Halaman Laporan Setoran Qur'an
public function laporanSetoran()
{
    $data['kelas_list'] = $this->kelasModel->findAll();
    
    // Ambil parameter filter
    $tanggal_dari = $this->request->getVar('tanggal_dari') ?? date('Y-m-d', strtotime('-7 days'));
    $tanggal_sampai = $this->request->getVar('tanggal_sampai') ?? date('Y-m-d');
    $kelas_id = $this->request->getVar('kelas_id');
    $jenis = $this->request->getVar('jenis') ?? '';
    $siswa_id = $this->request->getVar('siswa_id');
    
    $data['tanggal_dari'] = $tanggal_dari;
    $data['tanggal_sampai'] = $tanggal_sampai;
    $data['kelas_id'] = $kelas_id;
    $data['jenis'] = $jenis;
    $data['siswa_id'] = $siswa_id;
    
    // Build query dengan Builder pattern
    $this->setoranQuranModel->select('setoran_quran.*, siswa.nama_siswa, siswa.nis, kelas.nama_kelas, kelas.tingkatan')
        ->join('siswa', 'siswa.id = setoran_quran.siswa_id', 'left')
        ->join('kelas', 'kelas.id = siswa.kelas_id', 'left');
    
    // Filter berdasarkan range tanggal
    $this->setoranQuranModel->where('DATE(setoran_quran.tanggal) >=', $tanggal_dari)
                             ->where('DATE(setoran_quran.tanggal) <=', $tanggal_sampai);
    
    // Filter berdasarkan kelas
    if (!empty($kelas_id)) {
        $this->setoranQuranModel->where('siswa.kelas_id', $kelas_id);
        // Ambil daftar siswa untuk dropdown
        $data['siswa_list'] = $this->siswaModel->where('kelas_id', $kelas_id)->findAll();
    } else {
        $data['siswa_list'] = [];
    }
    
    // Filter berdasarkan jenis
    if (!empty($jenis)) {
        $this->setoranQuranModel->where('setoran_quran.jenis', $jenis);
    }
    
    // Filter berdasarkan siswa
    if (!empty($siswa_id)) {
        $this->setoranQuranModel->where('setoran_quran.siswa_id', $siswa_id);
    }
    
    // Ambil data dengan sorting
    $data['setoran'] = $this->setoranQuranModel->orderBy('setoran_quran.tanggal', 'DESC')
                                               ->orderBy('setoran_quran.id', 'DESC')
                                               ->findAll();
    
    // Hitung statistik
    $data['total_setoran'] = count($data['setoran']);
    $data['total_lancar'] = array_reduce($data['setoran'], function($carry, $item) {
        return $carry + ($item['keterangan'] == 'lancar' ? 1 : 0);
    }, 0);
    $data['total_tidak_lancar'] = $data['total_setoran'] - $data['total_lancar'];
    
    return view('guru/laporan_setoran', $data);
}
    
    public function laporanSiswa()
    {
        $data['kelas_list'] = $this->kelasModel->findAll();
        return view('guru/laporan_siswa', $data);
    }
    
    public function generateLaporanSiswa()
    {
        $kelas_id = $this->request->getVar('kelas_id');
        $bulan = $this->request->getVar('bulan');
        $tahun = $this->request->getVar('tahun');
        $format = $this->request->getVar('format');
        
        $absensi = $this->absensiSiswaModel->select('absensi_siswa.*, siswa.nis, siswa.nama_siswa, siswa.jenis_kelamin, kelas.nama_kelas')
                    ->join('siswa', 'siswa.id = absensi_siswa.siswa_id')
                    ->join('kelas', 'kelas.id = siswa.kelas_id')
                    ->where('siswa.kelas_id', $kelas_id)
                    ->where('MONTH(tanggal)', $bulan)
                    ->where('YEAR(tanggal)', $tahun)
                    ->findAll();
        
        $data['absensi'] = $absensi;
        $data['siswa'] = $this->siswaModel->where('kelas_id', $kelas_id)->findAll();
        $data['kelas'] = $this->kelasModel->find($kelas_id);
        $data['bulan'] = $bulan;
        $data['tahun'] = $tahun;
        $data['bulan_num'] = (int)$bulan;
        $data['bulan_label'] = date('F', mktime(0, 0, 0, $bulan, 1)) . ' / ' . $tahun;
        $data['heading'] = 'DAFTAR HADIR';
        $data['sekolah'] = nama_sekolah();
        $data['tahun_ajaran'] = tahun_ajaran();
        $data['logo_url'] = logo_sekolah_url();
        
        if ($format == 'pdf') {
            $options = new \Dompdf\Options();
            $options->set('isRemoteEnabled', true);
            $options->set('isHtml5ParserEnabled', true);
            $options->set('defaultFont', 'DejaVu Sans');

            $dompdf = new \Dompdf\Dompdf($options);
            $html = view('guru/laporan_siswa_pdf', $data);
            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'landscape');
            $dompdf->render();

            return $this->response
                ->setHeader('Content-Type', 'application/pdf')
                ->setHeader('Content-Disposition', 'inline; filename=laporan_absensi_siswa.pdf')
                ->setBody($dompdf->output());
        } elseif ($format == 'word') {
            return $this->response
                ->setHeader('Content-Type', 'application/vnd.ms-word')
                ->setHeader('Content-Disposition', 'attachment; filename=laporan_absensi_siswa.doc')
                ->setBody(view('guru/laporan_siswa_pdf', $data));
        }
    }
    
    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login')->with('success', 'Anda telah berhasil keluar');
    }
}