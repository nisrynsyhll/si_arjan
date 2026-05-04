<?php

namespace App\Http\Controllers;

use App\Models\UpdateStatus;
use App\Models\Pekerjaan;
use Illuminate\Http\Request;

class UpdateStatusController extends Controller
{
    public function index()
    {
        return view('update_statuses.index', [
            'statusUpdates' => UpdateStatus::with('pekerjaan')->paginate(15),
        ]);
    }

    public function create()
    {
        return view('update_statuses.create', [
            'pekerjaans' => Pekerjaan::all(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'status_pekerjaan' => 'required|string|max:255',
            'pekerjaan_id' => 'required|exists:pekerjaans,id',
        ]);

        UpdateStatus::create($request->only(['status_pekerjaan', 'pekerjaan_id']));

        return redirect()->route('update-statuses.index')->with('success', 'Status diperbarui.');
    }

    public function show(UpdateStatus $updateStatus)
    {
        return view('update_statuses.show', compact('updateStatus'));
    }

    public function edit(UpdateStatus $updateStatus)
    {
        return view('update_statuses.edit', [
            'updateStatus' => $updateStatus,
            'pekerjaans' => Pekerjaan::all(),
        ]);
    }

    public function update(Request $request, UpdateStatus $updateStatus)
    {
        $request->validate([
            'status_pekerjaan' => 'required|string|max:255',
            'pekerjaan_id' => 'required|exists:pekerjaans,id',
        ]);

        $updateStatus->update($request->only(['status_pekerjaan', 'pekerjaan_id']));

        return redirect()->route('update-statuses.index')->with('success', 'Status diperbarui.');
    }

    public function destroy(UpdateStatus $updateStatus)
    {
        $updateStatus->delete();

        return redirect()->route('update-statuses.index')->with('success', 'Status dihapus.');
    }
}