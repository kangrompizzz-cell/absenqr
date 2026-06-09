<?php

namespace App\Models;

use CodeIgniter\Model;

class AbsensiGuruModel extends Model
{
    protected $table = 'absensi_guru';
    protected $primaryKey = 'id';
    protected $allowedFields = ['guru_id', 'tanggal', 'waktu_masuk', 'waktu_pulang', 'status', 'qr_token', 'scanned_at'];
    
    public function getAbsensiByDate($tanggal = null)
    {
        $tanggal = $tanggal ?? date('Y-m-d');
        return $this->select('absensi_guru.*, users.name, users.nuptk')
                    ->join('users', 'users.id = absensi_guru.guru_id')
                    ->where('tanggal', $tanggal)
                    ->findAll();
    }
}