<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PeneraTugas extends Model
{
    use HasFactory;

    protected $table = 'penera_tugas';

    protected $fillable = [
        'surat_tugas_id',
        'nama_penera',
        'nip',
        'catatan',

        // Umum
        'realisasi_jam_orang',
        'realisasi_mulai',
        'realisasi_selesai',
    ];

    // Tambah field otomatis (B1–B10)
    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);

        // Tambah realisasi_bX_n dan realisasi_bX_l
        for ($i = 1; $i <= 10; $i++) {
            $this->fillable[] = "realisasi_b{$i}_n";
            $this->fillable[] = "realisasi_b{$i}_l";
        }

        // Tambah realisasi_tgl_bX
        for ($i = 1; $i <= 10; $i++) {
            $this->fillable[] = "realisasi_tgl_b{$i}";
        }
    }

    public function suratTugas()
    {
        return $this->belongsTo(SuratTugas::class, 'surat_tugas_id');
    }
}
