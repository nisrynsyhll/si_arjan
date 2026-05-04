<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LaporanGangguan extends Model
{
    use HasFactory;

    protected $table = 'laporan_gangguans';

    protected $fillable = [
        'tanggal',
        'lokasi',
        'deskripsi',
        'pekerjaan_id',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function pekerjaan()
    {
        return $this->belongsTo(Pekerjaan::class);
    }
}
