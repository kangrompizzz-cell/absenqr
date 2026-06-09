<?php

use App\Models\PengaturanModel;

if (!function_exists('get_pengaturan')) {
    function get_pengaturan()
    {
        static $pengaturan = null;

        if ($pengaturan === null) {
            $model = new PengaturanModel();
            $pengaturan = $model->first() ?: [];
        }

        return $pengaturan;
    }
}

if (!function_exists('nama_sekolah')) {
    function nama_sekolah()
    {
        $pengaturan = get_pengaturan();
        return $pengaturan['nama_sekolah'] ?? 'SMK 2 AL-HIKMAH 1';
    }
}

if (!function_exists('tahun_ajaran')) {
    function tahun_ajaran()
    {
        $pengaturan = get_pengaturan();
        return $pengaturan['tahun_ajaran'] ?? '-';
    }
}

if (!function_exists('logo_sekolah')) {
    function logo_sekolah()
    {
        $pengaturan = get_pengaturan();
        $logo = $pengaturan['logo'] ?? '';

        if (!empty($logo) && file_exists(FCPATH . 'assets/uploads/' . $logo)) {
            return $logo;
        }

        return 'imm.jpg';
    }
}

if (!function_exists('logo_sekolah_url')) {
    function logo_sekolah_url()
    {
        return base_url('assets/uploads/' . logo_sekolah());
    }
}

if (!function_exists('logo_sekolah_path')) {
    function logo_sekolah_path()
    {
        return FCPATH . 'assets/uploads/' . logo_sekolah();
    }
}

if (!function_exists('logo_sekolah_data_uri')) {
    function logo_sekolah_data_uri()
    {
        $path = logo_sekolah_path();
        if (!file_exists($path) || !is_readable($path)) {
            return '';
        }

        $mime = mime_content_type($path) ?: 'image/png';
        $data = base64_encode(file_get_contents($path));
        return 'data:' . $mime . ';base64,' . $data;
    }
}
