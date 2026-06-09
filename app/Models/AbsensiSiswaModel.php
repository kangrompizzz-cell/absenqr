<?php
namespace App\Models;
use CodeIgniter\Model;

class AbsensiSiswaModel extends Model
{
    protected $table = 'absensi_siswa';
    protected $primaryKey = 'id';
    protected $allowedFields = ['siswa_id', 'tanggal', 'waktu_masuk', 'waktu_pulang', 'status', 'qr_token', 'scanned_at'];
    
    public function getAbsensiByDate($tanggal = null, $kelas_id = null)
    {
        $tanggal = $tanggal ?? date('Y-m-d');
        
        // Memulai query dari tabel siswa agar semua siswa terbawa
        $db = \Config\Database::connect();
        $builder = $db->table('siswa')
                      ->select('siswa.id as siswa_id, siswa.nis, siswa.nama_siswa, kelas.nama_kelas, 
                                absensi_siswa.id as absensi_id, absensi_siswa.waktu_masuk, 
                                absensi_siswa.waktu_pulang, absensi_siswa.status')
                      ->join('kelas', 'kelas.id = siswa.kelas_id', 'left')
                      // LEFT JOIN ke absensi berdasarkan siswa_id DAN tanggal tertentu
                      ->join('absensi_siswa', "absensi_siswa.siswa_id = siswa.id AND absensi_siswa.tanggal = '{$tanggal}'", 'left');
        
        if ($kelas_id) {
            $builder->where('siswa.kelas_id', $kelas_id);
        }
        
        return $builder->get()->getResultArray();
    }
    
    public function getTingkatKehadiran($bulan = null, $tahun = null)
    {
        $bulan = $bulan ?? date('m');
        $tahun = $tahun ?? date('Y');
        $total = $this->where('MONTH(tanggal)', $bulan)->where('YEAR(tanggal)', $tahun)->countAllResults();
        $hadir = $this->where('status', 'hadir')->where('MONTH(tanggal)', $bulan)->where('YEAR(tanggal)', $tahun)->countAllResults();
        return $total > 0 ? round(($hadir / $total) * 100, 2) : 0;
    }
}