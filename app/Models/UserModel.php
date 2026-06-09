<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $allowedFields = ['username', 'password', 'name', 'role', 'nuptk', 'phone', 'address'];
    protected $useTimestamps = false;
    protected $createdField = 'created_at';
    protected $updatedField = false;
}