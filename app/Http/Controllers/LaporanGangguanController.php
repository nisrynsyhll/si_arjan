<?php

namespace App\Http\Controllers;

use App\Models\LaporanGangguan;
use App\Models\Pekerjaan;
use Illuminate\Http\Request;

class LaporanGangguanController extends Controller
{
    public function index()
    {
        return view('laporan_gangguans.index', [
            'laporanGangguans' => LaporanGangguan::with('pekerjaan')->paginate(15),
        ]);
    }

    public function create()
    {
        return view('laporan_gangguans.create', [
            'pekerjaans' => Pekerjaan::all(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'lokasi' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'pekerjaan_id' => 'required|exists:pekerjaans,id',
        ]);

        LaporanGangguan::create($request->only(['tanggal', 'lokasi', 'deskripsi', 'pekerjaan_id']));

        return redirect()->route('laporan-gangguans.index')->with('success', 'Laporan gangguan berhasil ditambahkan.');
    }

    public function show(LaporanGangguan $laporanGangguan)
    {
        return view('laporan_gangguans.show', compact('laporanGangguan'));
    }

    public function edit(LaporanGangguan $laporanGangguan)
    {
        return view('laporan_gangguans.edit', [
            'laporanGangguan' => $laporanGangguan,
            'pekerjaans' => Pekerjaan::all(),
        ]);
    }

    public function update(Request $request, LaporanGangguan $laporanGangguan)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'lokasi' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'pekerjaan_id' => 'required|exists:pekerjaans,id',
        ]);

        $laporanGangguan->update($request->only(['tanggal', 'lokasi', 'deskripsi', 'pekerjaan_id']));

        return redirect()->route('laporan-gangguans.index')->with('success', 'Laporan gangguan berhasil diperbarui.');
    }

    public function destroy(LaporanGangguan $laporanGangguan)
    {
        $laporanGangguan->delete();

        return redirect()->route('laporan-gangguans.index')->with('success', 'Laporan gangguan berhasil dihapus.');
    }
}
