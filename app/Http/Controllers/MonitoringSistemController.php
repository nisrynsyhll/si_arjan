<?php

namespace App\Http\Controllers;

use App\Models\MonitoringSistem;
use App\Models\UpdateStatus;
use Illuminate\Http\Request;

class MonitoringSistemController extends Controller
{
    public function index()
    {
        return view('monitoring_sistems.index', [
            'monitoringSistems' => MonitoringSistem::with('updateStatus')->paginate(15),
        ]);
    }

    public function create()
    {
        return view('monitoring_sistems.create', [
            'updateStatuses' => UpdateStatus::all(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal_monitoring' => 'required|date',
            'kondisi_sistem' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
            'update_status_id' => 'required|exists:update_statuses,id',
        ]);

        MonitoringSistem::create($request->only(['tanggal_monitoring', 'kondisi_sistem', 'keterangan', 'update_status_id']));

        return redirect()->route('monitoring-sistems.index')->with('success', 'Monitoring sistem berhasil ditambahkan.');
    }

    public function show(MonitoringSistem $monitoringSistem)
    {
        return view('monitoring_sistems.show', compact('monitoringSistem'));
    }

    public function edit(MonitoringSistem $monitoringSistem)
    {
        return view('monitoring_sistems.edit', [
            'monitoringSistem' => $monitoringSistem,
            'updateStatuses' => UpdateStatus::all(),
        ]);
    }

    public function update(Request $request, MonitoringSistem $monitoringSistem)
    {
        $request->validate([
            'tanggal_monitoring' => 'required|date',
            'kondisi_sistem' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
            'update_status_id' => 'required|exists:update_statuses,id',
        ]);

        $monitoringSistem->update($request->only(['tanggal_monitoring', 'kondisi_sistem', 'keterangan', 'update_status_id']));

        return redirect()->route('monitoring-sistems.index')->with('success', 'Monitoring sistem berhasil diperbarui.');
    }

    public function destroy(MonitoringSistem $monitoringSistem)
    {
        $monitoringSistem->delete();

        return redirect()->route('monitoring-sistems.index')->with('success', 'Monitoring sistem berhasil dihapus.');
    }
}
