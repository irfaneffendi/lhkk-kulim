<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kegiatan;
use App\Models\UnitKerja;

class DashboardController extends Controller
{
    public function index()
{
    $unitKerjas = UnitKerja::all();

    // Hitung jumlah kegiatan per unit kerja
    $kegiatanCounts = Kegiatan::selectRaw('unit_kerja_id, COUNT(*) as total')
        ->groupBy('unit_kerja_id')
        ->pluck('total', 'unit_kerja_id')
        ->toArray();

    return view('dashboard', compact('unitKerjas', 'kegiatanCounts'));
}
}
