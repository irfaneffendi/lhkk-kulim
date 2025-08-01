<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bidang;
use App\Models\Kegiatan;
use App\Models\UnitKerja;


class BidangController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Ambil hanya data Bidang sesuai unit kerja user yang login
        $bidangs = Bidang::with('unitKerja')
            ->where('unit_kerja_id', $user->unit_kerja_id)
            ->latest()
            ->get();

        return view('pages.bidang.index', compact('bidangs'));
    }

    public function create()
    {
        $unitKerjas = UnitKerja::all();
        return view('pages.bidang.create', compact('unitKerjas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'unit_kerja_id' => 'required|exists:unit_kerja,id',
        ]);

        Bidang::create($validated);

        return redirect()->route('bidang.index')->with('success', 'Bidang berhasil ditambahkan.');
    }


    public function edit(Bidang $bidang)
    {
        if ($bidang->unit_kerja_id !== auth()->user()->unit_kerja_id) {
            abort(403, 'Akses ditolak');
        }

        $unitKerjas = UnitKerja::all();
        return view('pages.bidang.edit', compact('bidang', 'unitKerjas'));
    }

    public function update(Request $request, Bidang $bidang)
    {
        if ($bidang->unit_kerja_id !== auth()->user()->unit_kerja_id) {
            abort(403, 'Akses ditolak');
        }

        $request->validate([
            'nama' => 'required|string|max:255',
            'unit_kerja_id' => 'required|exists:unit_kerja,id',
        ]);

        $bidang->update($request->all());

        return redirect()->route('bidang.index')->with('success', 'Bidang berhasil diperbarui.');
    }

    public function destroy(Bidang $bidang)
    {
        if ($bidang->unit_kerja_id !== auth()->user()->unit_kerja_id) {
            abort(403, 'Akses ditolak');
        }

        $bidang->delete();
        return redirect()->route('bidang.index')->with('success', 'Bidang berhasil dihapus.');
    }
}
