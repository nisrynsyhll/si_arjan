<?php

namespace App\Http\Controllers;

use App\Models\Pekerjaan;
use Illuminate\Http\Request;

class PekerjaanController extends Controller
{
    public function index()
    {
        return view('pekerjaans.index', [
            'pekerjaans' => Pekerjaan::with('user')->paginate(15),
        ]);
    }

    public function create()
    {
        return view('pekerjaans.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pekerjaan' => 'required|string|max:255',
            'status' => 'required|string|max:50',
            'user_id' => 'required|exists:users,id',
        ]);

        Pekerjaan::create($request->only(['nama_pekerjaan', 'status', 'user_id']));

        return redirect()->route('pekerjaans.index')->with('success', 'Pekerjaan berhasil ditambahkan.');
    }

    public function show(Pekerjaan $pekerjaan)
    {
        return view('pekerjaans.show', compact('pekerjaan'));
    }

    public function edit(Pekerjaan $pekerjaan)
    {
        return view('pekerjaans.edit', compact('pekerjaan'));
    }

    public function update(Request $request, Pekerjaan $pekerjaan)
    {
        $request->validate([
            'nama_pekerjaan' => 'required|string|max:255',
            'status' => 'required|string|max:50',
        ]);

        $pekerjaan->update($request->only(['nama_pekerjaan', 'status']));

        return redirect()->route('pekerjaans.index')->with('success', 'Pekerjaan berhasil diperbarui.');
    }

    public function destroy(Pekerjaan $pekerjaan)
    {
        $pekerjaan->delete();

        return redirect()->route('pekerjaans.index')->with('success', 'Pekerjaan berhasil dihapus.');
    }
}
