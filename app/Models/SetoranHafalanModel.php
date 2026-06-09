class SetoranHafalanModel extends Model
{
    protected $table = 'setoran_bacaan';

    protected $allowedFields = [
        'siswa_id',
        'kelas_id',
        'tanggal',
        'surat',
        'ayat',
        'keterangan'
    ];
}