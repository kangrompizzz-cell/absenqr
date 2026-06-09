<?php

namespace App\Controllers;

use App\Models\SiswaModel;
use App\Models\UserModel;
use App\Models\KelasModel;
use App\Models\AbsensiSiswaModel;
use App\Models\AbsensiGuruModel;
use App\Models\PengaturanModel;
use App\Models\GuruModel;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\RoundBlockSizeMode;
use Endroid\QrCode\Label\Label;
use Endroid\QrCode\Logo\Logo;
use Endroid\QrCode\Color\Color;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Dompdf\Dompdf;
use Dompdf\Options;


class Admin extends BaseController
{
    protected $siswaModel;
    protected $guruModel;
    protected $kelasModel;
    protected $absensiSiswaModel;
    protected $absensiGuruModel;
    protected $pengaturanModel;
    protected $userModel;
    
    public function __construct()
    {
        $this->siswaModel = new SiswaModel();
        $this->guruModel = new GuruModel();
        $this->kelasModel = new KelasModel();
        $this->absensiSiswaModel = new AbsensiSiswaModel();
        $this->absensiGuruModel = new AbsensiGuruModel();
        $this->pengaturanModel = new PengaturanModel();
        $this->userModel = new UserModel();
        
        if (!session()->get('logged_in') || session()->get('role') != 'admin') {
            return redirect()->to('/login');
        }
    }
    
    // Dashboard
    public function dashboard()
    {
        $data['total_siswa'] = $this->siswaModel->countAll();
        $data['total_guru'] = $this->guruModel->countAll();
        $data['total_kelas'] = $this->kelasModel->countAll();
        $data['total_petugas'] = $this->userModel->countAll();
        
        // Absensi siswa hari ini per kelas
        $kelasList = $this->kelasModel->findAll();
        $absensiHariIni = [];
        foreach ($kelasList as $kelas) {
            $absensiHariIni[$kelas['id']] = $this->absensiSiswaModel->getAbsensiByDate(date('Y-m-d'), $kelas['id']);
        }
        $data['kelas_list'] = $kelasList;
        $data['absensi_siswa_hari_ini'] = $absensiHariIni;
        
        // Absensi guru hari ini
        $data['absensi_guru_hari_ini'] = $this->absensiGuruModel->getAbsensiByDate(date('Y-m-d'));
        
        // Tingkat kehadiran bulan ini
        $data['tingkat_kehadiran_siswa'] = $this->absensiSiswaModel->getTingkatKehadiran();
        $data['tingkat_kehadiran_guru'] = $this->absensiGuruModel->where('status', 'hadir')->where('MONTH(tanggal)', date('m'))->countAllResults() / max(1, $this->absensiGuruModel->where('MONTH(tanggal)', date('m'))->countAllResults()) * 100;
        
        return view('admin/dashboard', $data);
    }
    
    // Absensi Siswa
    public function absensiSiswa()
    {
        $data['kelas_list'] = $this->kelasModel->findAll();
        $data['tanggal'] = $this->request->getVar('tanggal') ?? date('Y-m-d');
        $kelas_id = $this->request->getVar('kelas_id');
        $data['absensi'] = $this->absensiSiswaModel->getAbsensiByDate($data['tanggal'], $kelas_id);
        return view('admin/absensi_siswa', $data);
    }
    
    public function simpanAbsensiSiswa()
{
    $siswa_id = $this->request->getVar('siswa_id');
    $tanggal = $this->request->getVar('tanggal');
    $status = $this->request->getVar('status');
    
    foreach ($siswa_id as $key => $id) {
        // Jika status dikosongkan (pilih -- Belum Absen --), lewati atau hapus record jika sebelumnya ada
        if (empty($status[$key])) {
            continue; 
        }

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
    
    // Absensi Guru
    public function absensiGuru()
    {
        $data['tanggal'] = $this->request->getVar('tanggal') ?? date('Y-m-d');
        $data['absensi'] = $this->absensiGuruModel->getAbsensiByDate($data['tanggal']);
        $data['guru_list'] = $this->guruModel->getGuru();
        return view('admin/absensi_guru', $data);
    }
    
    public function simpanAbsensiGuru()
    {
        $guru_id = $this->request->getVar('guru_id');
        $tanggal = $this->request->getVar('tanggal');
        $status = $this->request->getVar('status');
        foreach ($guru_id as $key => $id) {
            $cek = $this->absensiGuruModel->where('guru_id', $id)->where('tanggal', $tanggal)->first();
            if ($cek) {
                $this->absensiGuruModel->update($cek['id'], ['status' => $status[$key]]);
            } else {
                $this->absensiGuruModel->insert([
                    'guru_id' => $id,
                    'tanggal' => $tanggal,
                    'status' => $status[$key],
                    'waktu_masuk' => date('H:i:s')
                ]);
            }
        }
        session()->setFlashdata('success', 'Absensi guru berhasil disimpan');
        return redirect()->back();
    }
    
    // Data Siswa
    public function dataSiswa()
{
    $db = \Config\Database::connect();
    $siswa = $db->table('siswa')
                ->select('siswa.*, kelas.nama_kelas, kelas.tingkatan')
                ->join('kelas', 'kelas.id = siswa.kelas_id', 'left')
                ->get()
                ->getResultArray();
    $data['siswa'] = $siswa;
    $data['kelas_list'] = $this->kelasModel->findAll();
    return view('admin/data_siswa', $data);
}
    
    public function tambahSiswa()
{
    $db = \Config\Database::connect();
    $db->table('siswa')->insert([
        'nis'          => $this->request->getPost('nis'),
        'nama_siswa'   => $this->request->getPost('nama_siswa'),
        'jenis_kelamin'=> $this->request->getPost('jenis_kelamin'),
        'kelas_id'     => $this->request->getPost('kelas_id')
    ]);
    session()->setFlashdata('success', 'Siswa berhasil ditambahkan');
    return redirect()->to('/admin/data-siswa');
}
    
   public function editSiswa($id)
{
    $db = \Config\Database::connect();
    $db->table('siswa')->where('id', $id)->update([
        'nis'          => $this->request->getPost('nis'),
        'nama_siswa'   => $this->request->getPost('nama_siswa'),
        'jenis_kelamin'=> $this->request->getPost('jenis_kelamin'),
        'kelas_id'     => $this->request->getPost('kelas_id')
    ]);
    session()->setFlashdata('success', 'Siswa berhasil diupdate');
    return redirect()->to('/admin/data-siswa');
}
    
    public function hapusSiswa($id)
    {
        $this->siswaModel->delete($id);
        session()->setFlashdata('success', 'Siswa berhasil dihapus');
        return redirect()->to('/admin/data-siswa');
    }
    public function hapusSiswaMassal()
{
    $ids = $this->request->getPost('ids');
    if (empty($ids)) {
        session()->setFlashdata('error', 'Tidak ada siswa yang dipilih');
        return redirect()->to('/admin/data-siswa');
    }
    $db = \Config\Database::connect();
    $db->table('siswa')->whereIn('id', $ids)->delete();
    session()->setFlashdata('success', count($ids) . ' siswa berhasil dihapus');
    return redirect()->to('/admin/data-siswa');
}
    
    public function importSiswaExcel()
{
    $file = $this->request->getFile('file_excel');
    if (!$file->isValid() || $file->hasMoved()) {
        session()->setFlashdata('error', 'File tidak valid atau gagal diupload.');
        return redirect()->to('/admin/data-siswa');
    }

    $ext = $file->getClientExtension();
    $newName = 'import_siswa_' . time() . '.' . $ext;
    $file->move(WRITEPATH . 'uploads', $newName);
    $path = WRITEPATH . 'uploads/' . $newName;

    try {
        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($path);
        $sheet = $spreadsheet->getActiveSheet();
        $rows = $sheet->toArray();
    } catch (\Exception $e) {
        session()->setFlashdata('error', 'Gagal membaca file Excel: ' . $e->getMessage());
        return redirect()->to('/admin/data-siswa');
    }

    // Error message: update to reflect new format
    $totalRows = count($rows);
    session()->setFlashdata('info', 'Jumlah baris dari file: ' . $totalRows);

    // Cari baris pertama yang berisi data (header mungkin bisa dikenali)
    $startRow = 0;
    $headerFound = false;
    foreach ($rows as $idx => $row) {
        // Jika baris memiliki setidaknya 2 kolom dan kolom pertama berisi kata "NIS" (abaikan case)
        if (!empty($row[0]) && preg_match('/nis/i', $row[0])) {
            $startRow = $idx + 1; // data dimulai setelah baris ini
            $headerFound = true;
            break;
        }
    }

    // Jika tidak menemukan header, asumsikan baris pertama adalah header
    if (!$headerFound && $totalRows > 1) {
        $startRow = 1; // lewati baris pertama sebagai header
    } elseif (!$headerFound && $totalRows <= 1) {
        session()->setFlashdata('error', 'File Excel kosong atau tidak memiliki header yang valid.');
        return redirect()->to('/admin/data-siswa');
    }

    $dataRows = [];
    for ($i = $startRow; $i < $totalRows; $i++) {
        $row = $rows[$i];
        // Lewati baris kosong
        if (count(array_filter($row)) == 0) continue;
        // Pastikan minimal 4 kolom (kolom ke-0 sampai ke-3 ada)
        if (count($row) < 4) continue;
        // Kolom NIS tidak boleh kosong
        if (empty(trim($row[0] ?? ''))) continue;
        $dataRows[] = $row;
    }

    if (empty($dataRows)) {
        session()->setFlashdata('error', 'Tidak ada data valid yang ditemukan. Pastikan file Excel memiliki format: NIS, Nama, JK, ID Kelas. Baris pertama boleh berisi header.');
        return redirect()->to('/admin/data-siswa');
    }

    $db = \Config\Database::connect();
    $success = 0;
    $failed = 0;
    $errors = [];

    foreach ($dataRows as $index => $row) {
        $nis = trim($row[0] ?? '');
        $nama = trim($row[1] ?? '');
        $jk = isset($row[2]) ? strtoupper(trim($row[2])) : '';
        $jk = ($jk == 'P') ? 'P' : 'L';
        $id_kelas = isset($row[3]) ? (int)$row[3] : 0;

        if (empty($nis) || empty($nama)) {
            $failed++;
            $errors[] = "Baris ke-" . ($index+1) . ": NIS atau Nama kosong.";
            continue;
        }

        // Cek kelas
        $kelas = $db->query("SELECT id FROM kelas WHERE id = ?", [$id_kelas])->getRow();
        if (!$kelas) {
            $failed++;
            $errors[] = "Baris ke-" . ($index+1) . ": ID Kelas $id_kelas tidak ditemukan di database.";
            continue;
        }

        // Cek duplikat NIS (opsional)
        $cek = $db->query("SELECT id FROM siswa WHERE nis = ?", [$nis])->getRow();
        if ($cek) {
            $failed++;
            $errors[] = "Baris ke-" . ($index+1) . ": NIS $nis sudah ada.";
            continue;
        }

        try {
            $db->query("INSERT INTO siswa (nis, nama_siswa, jenis_kelamin, kelas_id) VALUES (?, ?, ?, ?)", [$nis, $nama, $jk, $id_kelas]);
            $success++;
        } catch (\Exception $e) {
            $failed++;
            $errors[] = "Baris ke-" . ($index+1) . ": Gagal insert - " . $e->getMessage();
        }
    }

    @unlink($path);

    $msg = "Import selesai: $success berhasil, $failed gagal. Total baris data yang diproses: " . count($dataRows);
    if (!empty($errors) && $failed > 0) {
        $errorMsg = implode('<br>', array_slice($errors, 0, 15));
        session()->setFlashdata('error', $msg . '<br>Detail error:<br>' . $errorMsg);
    } else {
        session()->setFlashdata('success', $msg);
    }
    return redirect()->to('/admin/data-siswa');
}
    
   public function cariSiswa()
{
    $tingkatan = $this->request->getPost('tingkatan');
    $jurusan_id = $this->request->getPost('jurusan_id');
    $kelas_id = $this->request->getPost('kelas_id');

    $db = \Config\Database::connect();
    $builder = $db->table('siswa')
                  ->select('siswa.*, kelas.nama_kelas, kelas.tingkatan')
                  ->join('kelas', 'kelas.id = siswa.kelas_id', 'left');

    if ($tingkatan) {
        $builder->where('kelas.tingkatan', $tingkatan);
    }
    if ($kelas_id) {
        $builder->where('siswa.kelas_id', $kelas_id);
    }

    $data['siswa'] = $builder->get()->getResultArray();
    $data['kelas_list'] = $this->kelasModel->findAll();
    $data['kelas_id'] = $kelas_id; // untuk mempertahankan pilihan di dropdown

    return view('admin/data_siswa', $data);
}
    // Data Guru
    public function dataGuru()
    {
        $data['guru'] = $this->guruModel->getGuru();
        return view('admin/data_guru', $data);
    }

    private function buildUserPayload(string $username, string $password, string $passwordConfirm, string $name, string $role, array $extra = []): array
    {
        $username = trim($username);
        $name = trim($name);
        $password = trim($password);
        $passwordConfirm = trim($passwordConfirm);

        if ($username === '' || $name === '' || $password === '' || $passwordConfirm === '') {
            return ['ok' => false, 'message' => 'Username, nama, dan password wajib diisi'];
        }

        if ($password !== $passwordConfirm) {
            return ['ok' => false, 'message' => 'Konfirmasi password tidak cocok'];
        }

        if (! in_array($role, ['admin', 'guru'], true)) {
            return ['ok' => false, 'message' => 'Role tidak valid'];
        }

        if ($this->userModel->where('username', $username)->first()) {
            return ['ok' => false, 'message' => 'Username sudah digunakan'];
        }

        $payload = [
            'username' => $username,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'name' => $name,
            'role' => $role,
        ];

        foreach ($extra as $key => $value) {
            $payload[$key] = is_string($value) ? trim($value) : $value;
        }

        return ['ok' => true, 'payload' => $payload];
    }
    
    public function tambahGuru()
{
    $db = \Config\Database::connect();
    $username = $this->request->getPost('username');
    $password = $this->request->getPost('password');
    $name = $this->request->getPost('name');
    $nuptk = $this->request->getPost('nuptk');
    $phone = $this->request->getPost('phone');
    $address = $this->request->getPost('address');

    if (empty($username) || empty($password) || empty($name)) {
        session()->setFlashdata('error', 'Username, password, dan nama wajib diisi');
        return redirect()->to('/admin/data-guru');
    }

    $db->table('users')->insert([
        'username' => $username,
        'password' => password_hash($password, PASSWORD_DEFAULT),
        'name'     => $name,
        'role'     => 'guru',
        'nuptk'    => $nuptk ?? '',
        'phone'    => $phone ?? '',
        'address'  => $address ?? ''
    ]);

    session()->setFlashdata('success', 'Guru berhasil ditambahkan');
    return redirect()->to('/admin/data-guru');
}
    
    public function editGuru($id)
{
    $db = \Config\Database::connect();
    $data = [
        'username' => $this->request->getPost('username'),
        'name'     => $this->request->getPost('name'),
        'nuptk'    => $this->request->getPost('nuptk'),
        'phone'    => $this->request->getPost('phone'),
        'address'  => $this->request->getPost('address')
    ];

    if ($this->request->getPost('password')) {
        $data['password'] = password_hash($this->request->getPost('password'), PASSWORD_DEFAULT);
    }

    $db->table('users')->where('id', $id)->update($data);

    session()->setFlashdata('success', 'Guru berhasil diupdate');
    return redirect()->to('/admin/data-guru');
}
    
    public function hapusGuru($id)
    {
        $this->userModel->delete($id);
        session()->setFlashdata('success', 'Guru berhasil dihapus');
        return redirect()->to('/admin/data-guru');
    }
    
  public function importGuruExcel()
{
    $file = $this->request->getFile('file_excel');
    if ($file->isValid() && !$file->hasMoved()) {
        $ext = $file->getClientExtension();
        $newName = 'import_guru_' . time() . '.' . $ext;
        $file->move(WRITEPATH . 'uploads', $newName);
        $path = WRITEPATH . 'uploads/' . $newName;

        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($path);
        $sheet = $spreadsheet->getActiveSheet();
        $rows = $sheet->toArray();
        array_shift($rows); // hapus header

        $db = \Config\Database::connect();
        $success = 0;
        foreach ($rows as $row) {
            if (empty(array_filter($row))) continue;
            if (!isset($row[0]) || empty($row[0]) || !isset($row[1]) || empty($row[1]) || !isset($row[2]) || empty($row[2])) {
                continue;
            }
            $data = [
                'username' => $row[0],
                'password' => password_hash($row[1], PASSWORD_DEFAULT),
                'name'     => $row[2],
                'role'     => 'guru',
                'nuptk'    => $row[3] ?? '',
                'phone'    => $row[4] ?? '',
                'address'  => $row[5] ?? ''
            ];
            $db->table('users')->insert($data);
            $success++;
        }
        session()->setFlashdata('success', "Import guru berhasil! $success data ditambahkan.");
    } else {
        session()->setFlashdata('error', 'File tidak valid.');
    }
    return redirect()->to('/admin/data-guru');
}
    
    // Kelas 
    public function daftarKelas()
    {
        $data['kelas'] = $this->kelasModel->findAll();
        return view('admin/kelas', $data);
    }
    
    public function tambahKelas()
    {
        $this->kelasModel->insert([
            'nama_kelas' => $this->request->getPost('nama_kelas'),
            'tingkatan' => $this->request->getPost('tingkatan')
        ]);
        session()->setFlashdata('success', 'Kelas berhasil ditambahkan');
        return redirect()->to('/admin/kelas');
    }
    
   public function editKelas($id)
{
    $db = \Config\Database::connect();
    $db->table('kelas')->where('id', $id)->update([
        'nama_kelas' => $this->request->getPost('nama_kelas'),
        'tingkatan'  => $this->request->getPost('tingkatan')
    ]);
    session()->setFlashdata('success', 'Kelas berhasil diupdate');
    return redirect()->to('/admin/kelas');
}
    
   public function hapusKelas($id)
{
    $db = \Config\Database::connect();
    // Cek apakah kelas memiliki siswa
    $siswaCount = $db->table('siswa')->where('kelas_id', $id)->countAllResults();
    if ($siswaCount > 0) {
        session()->setFlashdata('error', 'Kelas tidak dapat dihapus karena masih memiliki siswa.');
    } else {
        $db->table('kelas')->delete(['id' => $id]);
        session()->setFlashdata('success', 'Kelas berhasil dihapus');
    }
    return redirect()->to('/admin/kelas');
}
    public function hapusKelasMassal()
{
    $ids = $this->request->getPost('ids');
    if (empty($ids)) {
        session()->setFlashdata('error', 'Tidak ada kelas yang dipilih');
        return redirect()->to('/admin/kelas');
    }
    $db = \Config\Database::connect();
    $deleted = 0;
    $failed = 0;
    foreach ($ids as $id) {
        // Cek apakah ada siswa yang menggunakan kelas ini
        $siswaCount = $db->table('siswa')->where('kelas_id', $id)->countAllResults();
        if ($siswaCount > 0) {
            $failed++;
            continue; // Skip jika masih ada siswa
        }
        $db->table('kelas')->delete(['id' => $id]);
        $deleted++;
    }
    $message = "$deleted kelas berhasil dihapus.";
    if ($failed > 0) {
        $message .= " $failed kelas gagal dihapus karena masih memiliki siswa.";
    }
    session()->setFlashdata('success', $message);
    return redirect()->to('/admin/kelas');
}
    
    
private function generateQRCode($data, $filename)
{
    $pengaturan = $this->pengaturanModel->first();
    $logoPath = FCPATH . 'assets/uploads/' . ($pengaturan['logo'] ?? 'default_logo.png');
    $outputDir = FCPATH . 'assets/qrcodes/';

    if (!is_dir($outputDir)) {
        mkdir($outputDir, 0755, true);
    }

    // Build QR using Builder (compatible with endroid/qr-code v5)
    $builder = Builder::create()
        ->writer(new PngWriter())
        ->data($data)
        ->size(300)
        ->margin(10)
        ->encoding(new Encoding('UTF-8'));

    // Add logo if exists
    if (file_exists($logoPath)) {
        try {
            $logo = Logo::create($logoPath)->setResizeToWidth(60);
            $builder = $builder->logo($logo);
        } catch (\Throwable $e) {
            // jika logo gagal diproses, lanjutkan tanpa logo
        }
    }

    $result = $builder->build();

    $outputPath = $outputDir . $filename . '.png';
    $result->saveToFile($outputPath);
    return $outputPath;
}

public function generateAllQR()
{
    $siswa = $this->siswaModel->findAll();
    foreach ($siswa as $s) {
        $data = base_url('scan/absen/siswa/' . $s['id']);
        $this->generateQRCode($data, 'siswa_' . $s['id']);
    }
    $guru = $this->guruModel->getGuru();
    foreach ($guru as $g) {
        $data = base_url('scan/absen/guru/' . $g['id']);
        $this->generateQRCode($data, 'guru_' . $g['id']);
    }
    session()->setFlashdata('success', 'Semua QR Code berhasil digenerate');
    return redirect()->to('/admin/generate-qr');
}

public function generateQRKelas($kelas_id)
{
    $siswa = $this->siswaModel->where('kelas_id', $kelas_id)->findAll();
    foreach ($siswa as $s) {
        $data = base_url('scan/absen/siswa/' . $s['id']);
        $this->generateQRCode($data, 'siswa_' . $s['id']);
    }
    session()->setFlashdata('success', 'QR Code per kelas berhasil digenerate');
    return redirect()->to('/admin/generate-qr');
}

public function generateQRGuru()
{
    $guru = $this->guruModel->getGuru();
    foreach ($guru as $g) {
        $data = base_url('scan/absen/guru/' . $g['id']);
        $this->generateQRCode($data, 'guru_' . $g['id']);
    }
    session()->setFlashdata('success', 'QR Code Guru berhasil digenerate');
    return redirect()->to('/admin/generate-qr');
}

public function downloadQRAll()
{
    $zip = new \ZipArchive();
    $zipName = 'qrcodes_all_' . date('YmdHis') . '.zip';
    $zipPath = WRITEPATH . 'uploads/' . $zipName;
    if ($zip->open($zipPath, \ZipArchive::CREATE) === TRUE) {
        $files = glob(FCPATH . 'assets/qrcodes/*.png');
        foreach ($files as $file) {
            $zip->addFile($file, basename($file));
        }
        $zip->close();
    }
    return $this->response->download($zipPath, null)->setFileName($zipName);
}

public function downloadQRKelas($kelas_id)
{
    $siswa = $this->siswaModel->where('kelas_id', $kelas_id)->findAll();
    $zip = new \ZipArchive();
    $zipName = 'qrcodes_kelas_' . $kelas_id . '_' . date('YmdHis') . '.zip';
    $zipPath = WRITEPATH . 'uploads/' . $zipName;
    if ($zip->open($zipPath, \ZipArchive::CREATE) === TRUE) {
        foreach ($siswa as $s) {
            $file = FCPATH . 'assets/qrcodes/siswa_' . $s['id'] . '.png';
            if (file_exists($file)) {
                $zip->addFile($file, 'siswa_' . $s['id'] . '.png');
            }
        }
        $zip->close();
    }
    return $this->response->download($zipPath, null)->setFileName($zipName);
}
public function printQr($tipe, $id = null)
    {
        $siswaModel = new SiswaModel();
        $guruModel = new GuruModel();
        $kelasModel = new KelasModel();

        $data['title'] = "Cetak QR Code";
        $data['list_qr'] = [];
        $qrDir = FCPATH . 'assets/qrcodes/';
        $qrUrlBase = base_url('assets/qrcodes/');

        if ($tipe === 'all') {
            $data['title'] = "Cetak Semua QR Code (Siswa & Guru)";

            $siswa = $siswaModel->findAll();
            $guru = $guruModel->findAll();

            if (!empty($siswa)) {
                foreach($siswa as $s) {
                    $filename = 'siswa_' . ($s['id'] ?? '') . '.png';
                    $qrPath = $qrDir . $filename;
                    $data['list_qr'][] = [
                        'nama' => $s['nama_siswa'] ?? $s['nama'] ?? 'Siswa',
                        'sub'  => 'Siswa',
                        'qr'   => file_exists($qrPath) ? $qrUrlBase . $filename : ''
                    ];
                }
            }
            if (!empty($guru)) {
                foreach($guru as $g) {
                    $filename = 'guru_' . ($g['id'] ?? '') . '.png';
                    $qrPath = $qrDir . $filename;
                    $data['list_qr'][] = [
                        'nama' => $g['nama_guru'] ?? $g['nama'] ?? 'Guru',
                        'sub'  => 'Guru',
                        'qr'   => file_exists($qrPath) ? $qrUrlBase . $filename : ''
                    ];
                }
            }
       } elseif ($tipe === 'guru') {
    $data['title'] = "Cetak QR Code Guru";
    
    // Ambil data dari userModel yang role-nya adalah guru
    $guru = $this->userModel->where('role', 'guru')->findAll(); 
    
    if (!empty($guru)) {
        foreach($guru as $g) {
            // Sesuaikan dengan penamaan file QR yang digenerate (menggunakan id dari users)
            $filename = 'guru_' . ($g['id'] ?? '') . '.png'; 
            $qrPath = $qrDir . $filename;
            
            $data['list_qr'][] = [
                // Menggunakan $g['name'] karena di tabel 'users' nama kolomnya adalah 'name'
                'nama'      => $g['name'] ?? 'Guru', 
                'nama_guru' => $g['name'] ?? 'Guru', // Ditambahkan untuk cadangan di View
                'id_guru'   => $g['nuptk'] ?? $g['username'] ?? '-', // Menggunakan NUPTK/username sebagai ID
                'sub'       => 'Guru / Staf',
                'jabatan'   => 'Guru Pengajar', 
                'qr'        => file_exists($qrPath) ? $qrUrlBase . $filename : '',
                'role'      => 'guru'
            ];
        }
    }

      } elseif ($tipe === 'siswa') {
    $data['title'] = "Cetak QR Code Siswa";
    
    // Jika ada parameter $id (misalnya id_kelas), filter berdasarkan kelasnya
    if (!empty($id)) {
        $siswa = $this->siswaModel->where('id_kelas', $id)->findAll();
    } else {
        $siswa = $this->siswaModel->findAll();
    }
    
    if (!empty($siswa)) {
        foreach($siswa as $s) {
            // Sesuaikan dengan penamaan file QR siswa yang digenerate (menggunakan id dari tabel siswa)
            $filename = 'siswa_' . ($s['id'] ?? '') . '.png'; 
            $qrPath = $qrDir . $filename;
            
            // Mencari nama kelas (jika di query awal siswa belum join tabel kelas, 
            // kita buat fallback ke data kelas langsung dari record siswa)
            $kelasInfo = ($s['tingkatan'] ?? '') . ' ' . ($s['kelas'] ?? $s['nama_kelas'] ?? '');
            if (empty(trim($kelasInfo))) {
                $kelasInfo = 'Siswa';
            }

           $data['list_qr'][] = [
    'nama'       => $s['nama_siswa'] ?? $s['nama'] ?? 'Nama Siswa', 
    'nama_siswa' => $s['nama_siswa'] ?? $s['nama'] ?? 'Nama Siswa',
    'sub'        => 'NISN/NIS: ' . ($s['nisn'] ?? $s['nis'] ?? '-'), 
    'kelas'      => 'Kelas: ' . $kelasInfo, 
    'qr'         => file_exists($qrPath) ? $qrUrlBase . $filename : '',
    'role'       => 'siswa'
];
        }
    }
}

        return view('admin/print_qr_view', $data);
    }
    
    // Generate Laporan PDF/Word
    public function laporanSiswa()
    {
        $data['kelas_list'] = $this->kelasModel->findAll();
        return view('admin/laporan_siswa', $data);
    }
    
    public function generateLaporanSiswa()
    {
        $kelas_id = $this->request->getVar('kelas_id');
        $bulan = $this->request->getVar('bulan');
        $tahun = $this->request->getVar('tahun');
        $format = $this->request->getVar('format');
        
        $absensi = $this->absensiSiswaModel->select('absensi_siswa.*, siswa.nis, siswa.nama_siswa, kelas.nama_kelas')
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
            $options = new Options();
            $options->set('isRemoteEnabled', true);
            $options->set('isHtml5ParserEnabled', true);
            $options->set('defaultFont', 'DejaVu Sans');

            $dompdf = new Dompdf($options);
            $html = view('admin/laporan_siswa_pdf', $data);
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
                ->setBody(view('admin/laporan_siswa_pdf', $data));
        }
    }
    
    public function laporanGuru()
    {
        return view('admin/laporan_guru');
    }
    
    public function generateLaporanGuru()
    {
        $bulan = $this->request->getVar('bulan');
        $tahun = $this->request->getVar('tahun');
        $format = $this->request->getVar('format');
        
        $absensi = $this->absensiGuruModel->select('absensi_guru.*, users.name, users.nuptk')
                    ->join('users', 'users.id = absensi_guru.guru_id')
                    ->where('MONTH(tanggal)', $bulan)
                    ->where('YEAR(tanggal)', $tahun)
                    ->findAll();
        
        $data['absensi'] = $absensi;
        $data['guru'] = $this->userModel->where('role', 'guru')->findAll();
        $data['bulan'] = $bulan;
        $data['tahun'] = $tahun;
        $data['bulan_num'] = (int)$bulan;
        $data['bulan_label'] = date('F', mktime(0, 0, 0, $bulan, 1)) . ' / ' . $tahun;
        $data['heading'] = 'DAFTAR HADIR GURU';
        $data['sekolah'] = nama_sekolah();
        $data['tahun_ajaran'] = tahun_ajaran();
        $data['logo_url'] = logo_sekolah_url();
        
        if ($format == 'pdf') {
            $options = new Options();
            $options->set('isRemoteEnabled', true);
            $options->set('isHtml5ParserEnabled', true);
            $options->set('defaultFont', 'DejaVu Sans');

            $dompdf = new Dompdf($options);
            $html = view('admin/laporan_guru_pdf', $data);
            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'landscape');
            $dompdf->render();

            return $this->response
                ->setHeader('Content-Type', 'application/pdf')
                ->setHeader('Content-Disposition', 'inline; filename=laporan_absensi_guru.pdf')
                ->setBody($dompdf->output());
        } elseif ($format == 'word') {
            return $this->response
                ->setHeader('Content-Type', 'application/vnd.ms-word')
                ->setHeader('Content-Disposition', 'attachment; filename=laporan_absensi_guru.doc')
                ->setBody(view('admin/laporan_guru_pdf', $data));
        }
    }
    
    // Data Petugas (Admin & Guru)
    public function dataPetugas()
    {
        $data['petugas'] = $this->userModel->findAll();
        return view('admin/data_petugas', $data);
    }
    
   public function tambahPetugas()
{
    $db = \Config\Database::connect();
    $username = $this->request->getPost('username');
    $password = $this->request->getPost('password');
    $name = $this->request->getPost('name');
    $role = $this->request->getPost('role');
    $nuptk = $this->request->getPost('nuptk') ?? '';
    $phone = $this->request->getPost('phone') ?? '';
    $address = $this->request->getPost('address') ?? '';

    // Validasi input
    if (empty($username) || empty($password) || empty($name) || empty($role)) {
        session()->setFlashdata('error', 'Username, password, nama, dan role wajib diisi');
        return redirect()->back();
    }

    // Cek username sudah digunakan
    $cek = $db->table('users')->where('username', $username)->get()->getRow();
    if ($cek) {
        session()->setFlashdata('error', 'Username sudah digunakan');
        return redirect()->back();
    }

    // Simpan data
    $db->table('users')->insert([
        'username' => $username,
        'password' => password_hash($password, PASSWORD_DEFAULT),
        'name'     => $name,
        'role'     => $role,
        'nuptk'    => $nuptk,
        'phone'    => $phone,
        'address'  => $address
    ]);

    session()->setFlashdata('success', 'Petugas berhasil ditambahkan');
    return redirect()->to('/admin/data-petugas');
}
    
    public function hapusPetugas($id)
    {
        $this->userModel->delete($id);
        session()->setFlashdata('success', 'Petugas berhasil dihapus');
        return redirect()->to('/admin/data-petugas');
    }

    public function updatePasswordPetugas($id)
    {
        if ($this->request->getMethod() === 'get') {
            return redirect()->to('/admin/data-petugas');
        }

        $user = $this->userModel->find($id);
        if (!$user) {
            session()->setFlashdata('error', 'Petugas tidak ditemukan');
            return redirect()->to('/admin/data-petugas');
        }

        $password = $this->request->getPost('password');
        $passwordConfirm = $this->request->getPost('password_confirm');

        if (empty($password) || empty($passwordConfirm)) {
            session()->setFlashdata('error', 'Password baru dan konfirmasi wajib diisi');
            return redirect()->to('/admin/data-petugas');
        }

        if ($password !== $passwordConfirm) {
            session()->setFlashdata('error', 'Konfirmasi password tidak cocok');
            return redirect()->to('/admin/data-petugas');
        }

        $this->userModel->update($id, ['password' => password_hash($password, PASSWORD_DEFAULT)]);
        session()->setFlashdata('success', 'Password petugas berhasil diubah');
        return redirect()->to('/admin/data-petugas');
    }
    
    // Pengaturan Sekolah
    public function pengaturan()
    {
        $data['pengaturan'] = $this->pengaturanModel->first();
        return view('admin/pengaturan', $data);
    }
    
    public function simpanPengaturan()
    {
        $logo = $this->request->getFile('logo');
        $namaLogo = $this->request->getPost('old_logo');
        if ($logo && $logo->isValid() && !$logo->hasMoved()) {
            $namaLogo = $logo->getRandomName();
            $logo->move(FCPATH . 'assets/uploads/', $namaLogo);
        }

        $data = [
            'nama_sekolah' => $this->request->getPost('nama_sekolah'),
            'tahun_ajaran' => $this->request->getPost('tahun_ajaran'),
            'logo' => $namaLogo
        ];

        $pengaturan = $this->pengaturanModel->find(1);
        if ($pengaturan) {
            $this->pengaturanModel->update(1, $data);
        } else {
            $data['id'] = 1;
            $this->pengaturanModel->insert($data);
        }

        session()->setFlashdata('success', 'Pengaturan berhasil disimpan');
        return redirect()->to('/admin/pengaturan');
    }
    // Create account (admin & guru)
public function createAccount()
{
    return view('admin/create_account');
}

public function storeAccount()
{
    $validation = \Config\Services::validation();
    $validation->setRules([
        'username' => 'required|is_unique[users.username]',
        'password' => 'required|min_length[5]',
        'confirm_password' => 'required|matches[password]',
        'name' => 'required',
        'role' => 'required|in_list[admin,guru]'
    ]);

    if (!$validation->withRequest($this->request)->run()) {
        return redirect()->back()->withInput()->with('errors', $validation->getErrors());
    }

    $this->userModel->insert([
        'username' => $this->request->getPost('username'),
        'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
        'name' => $this->request->getPost('name'),
        'role' => $this->request->getPost('role'),
        'nuptk' => $this->request->getPost('nuptk') ?? null,
        'phone' => $this->request->getPost('phone') ?? null,
        'address' => $this->request->getPost('address') ?? null,
    ]);

    session()->setFlashdata('success', 'Akun berhasil dibuat.');
    return redirect()->to('/admin/data-petugas');
}

public function generateQRView()
{
    $kelasModel = new \App\Models\KelasModel();
    $data['kelas_list'] = $kelasModel->findAll();
    return view('admin/generate_qr', $data);
}

}