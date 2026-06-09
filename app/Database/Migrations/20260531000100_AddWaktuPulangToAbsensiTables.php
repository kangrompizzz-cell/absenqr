<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddWaktuPulangToAbsensiTables extends Migration
{
    public function up()
    {
        $fields = [
            'waktu_pulang' => [
                'type' => 'TIME',
                'null' => true,
                'default' => null,
                'after' => 'waktu_masuk',
            ],
        ];

        $this->forge->addColumn('absensi_siswa', $fields);
        $this->forge->addColumn('absensi_guru', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('absensi_siswa', 'waktu_pulang');
        $this->forge->dropColumn('absensi_guru', 'waktu_pulang');
    }
}
