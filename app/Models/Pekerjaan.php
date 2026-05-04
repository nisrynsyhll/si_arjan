<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pekerjaan extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_pekerjaan',
        'status',
        'user_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function laporanGangguan()
    {
        return $this->hasMany(LaporanGangguan::class);
    }

    public function updateStatuses()
    {
        return $this->hasMany(UpdateStatus::class);
    }
}
