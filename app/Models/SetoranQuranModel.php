<?php
namespace App\Models;
use CodeIgniter\Model;

class SetoranQuranModel extends Model
{
    protected $table = 'setoran_quran';
    protected $primaryKey = 'id';
    protected $allowedFields = ['siswa_id', 'tanggal', 'jenis', 'surat', 'ayat', 'keterangan'];
    protected $useTimestamps = true;

    // Fungsi untuk mengambil riwayat setoran berdasarkan tanggal, kelas, dan jenis
    public function getSetoranByDate($tanggal, $kelas_id, $jenis)
    {
        return $this->select('setoran_quran.*, siswa.id as siswa_id, siswa.nama_siswa, siswa.nis')
                    ->join('siswa', 'siswa.id = setoran_quran.siswa_id')
                    ->where('siswa.kelas_id', $kelas_id)
                    ->where('setoran_quran.tanggal', $tanggal)
                    ->where('setoran_quran.jenis', $jenis)
                    ->findAll();
    }

    // Fungsi untuk menghitung total setoran hari ini (semua kelas)
    public function getTotalSetoranHariIni($tanggal = null)
    {
        if (!$tanggal) {
            $tanggal = date('Y-m-d');
        }
        return $this->where('tanggal', $tanggal)->countAllResults();
    }

    // Fungsi untuk menghitung siswa dengan keterangan 'lancar' hari ini
    public function getTotalLancarHariIni($tanggal = null)
    {
        if (!$tanggal) {
            $tanggal = date('Y-m-d');
        }
        return $this->where('tanggal', $tanggal)
                    ->where('keterangan', 'lancar')
                    ->countAllResults();
    }

    // Fungsi untuk menghitung siswa dengan keterangan 'tidak lancar' hari ini
    public function getTotalTidakLancarHariIni($tanggal = null)
    {
        if (!$tanggal) {
            $tanggal = date('Y-m-d');
        }
        return $this->where('tanggal', $tanggal)
                    ->where('keterangan', 'tidak lancar')
                    ->countAllResults();
    }

    // Fungsi untuk mengambil data setoran terbaru (dashboard)
    public function getSetoranTerbaru($limit = 5)
    {
        return $this->select('setoran_quran.*, siswa.nama_siswa, siswa.nis, kelas.nama_kelas')
                    ->join('siswa', 'siswa.id = setoran_quran.siswa_id')
                    ->join('kelas', 'kelas.id = siswa.kelas_id')
                    ->orderBy('setoran_quran.created_at', 'DESC')
                    ->limit($limit)
                    ->findAll();
    }
}