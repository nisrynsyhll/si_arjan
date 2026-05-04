<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UpdateStatus extends Model
{
    use HasFactory;

    protected $fillable = [
        'status_pekerjaan',
        'pekerjaan_id',
    ];

    public function pekerjaan()
    {
        return $this->belongsTo(Pekerjaan::class);
    }

    public function monitoringSistems()
    {
        return $this->hasMany(MonitoringSistem::class);
    }
}
