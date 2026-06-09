<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class CreateKelasSeeder extends Seeder
{
    public function run()
    {
        $data = [
            ['nama_kelas' => 'Kelas 1', 'tingkatan' => 1],
            ['nama_kelas' => 'Kelas 2', 'tingkatan' => 2],
            ['nama_kelas' => 'Kelas 3', 'tingkatan' => 3],
            ['nama_kelas' => 'Kelas 4', 'tingkatan' => 4],
            ['nama_kelas' => 'Kelas 5', 'tingkatan' => 5],
            ['nama_kelas' => 'Kelas 6', 'tingkatan' => 6],
        ];

        $this->db->table('kelas')->insertBatch($data);
    }
}
