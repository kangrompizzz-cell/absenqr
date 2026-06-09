<?php

namespace App\Models;

use CodeIgniter\Model;

class SiswaModel extends Model
{
    protected $table = 'siswa';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nis', 'nama_siswa', 'jenis_kelamin', 'kelas_id'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    
  public function getSiswaDenganKelas()
{
    return $this->select('siswa.*, kelas.nama_kelas, kelas.tingkatan')
                ->join('kelas', 'kelas.id = siswa.kelas_id', 'left')
                ->findAll();
}
}