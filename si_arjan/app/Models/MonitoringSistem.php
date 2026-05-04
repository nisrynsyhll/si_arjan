<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MonitoringSistem extends Model
{
    use HasFactory;

    protected $table = 'monitoring_sistems';

    protected $fillable = [
        'tanggal_monitoring',
        'kondisi_sistem',
        'keterangan',
        'update_status_id',
    ];

    protected $casts = [
        'tanggal_monitoring' => 'date',
    ];

    public function updateStatus()
    {
        return $this->belongsTo(UpdateStatus::class);
    }
}
