<?php

namespace App\Http\Controllers;

use App\Models\Pekerjaan;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'totalPekerjaan' => Pekerjaan::count(),
            'totalLaporan' => Pekerjaan::withCount('laporanGangguan')->get()->sum('laporan_gangguan_count'),
            'totalUpdateStatus' => \App\Models\UpdateStatus::count(),
            'totalMonitoring' => \App\Models\MonitoringSistem::count(),
        ]);
    }
}
