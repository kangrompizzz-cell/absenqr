<?php

namespace App\Models;

use CodeIgniter\Model;

class GuruModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $allowedFields = ['username', 'password', 'name', 'role', 'nuptk', 'phone', 'address'];
    
    public function getGuru()
    {
        return $this->where('role', 'guru')->findAll();
    }
}