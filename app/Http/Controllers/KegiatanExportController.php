<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kegiatan;
use App\Models\UnitKerja;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\KegiatanExport;
use PDF;

class KegiatanExportController extends Controller
{
    public function export(Request $request)
    {
        $tanggalAwal = $request->tanggal_awal;
        $tanggalAkhir = $request->tanggal_akhir;
        $unitKerjaId = $request->unit_kerja_id;
        $type = $request->type; // excel / pdf

        if (!$tanggalAwal || !$tanggalAkhir || !$type) {
            return back()->with('error', 'Lengkapi semua filter export.');
        }

        $query = Kegiatan::with(['user.unitKerja', 'bidang'])
            ->whereBetween('tanggal', [$tanggalAwal, $tanggalAkhir]);

        if ($unitKerjaId) {
            $query->whereHas('user', function ($q) use ($unitKerjaId) {
                $q->where('unit_kerja_id', $unitKerjaId);
            });
        }

        $data = $query->get();

        // Ambil nama unit kerja dari parameter (jika ada)
        $namaUnitKerja = 'Semua Unit Kerja';
        if ($unitKerjaId) {
            $unit = UnitKerja::find($unitKerjaId);
            if ($unit) {
                $namaUnitKerja = ucwords(strtolower($unit->nama));
            }
        }

        // Format tanggal
        $tglAwalStr = strtoupper(Carbon::parse($tanggalAwal)->format('dMY'));
        $tglAkhirStr = strtoupper(Carbon::parse($tanggalAkhir)->format('dMY'));

        // Bersihkan nama dari karakter tidak valid
        $sanitize = fn($string) => preg_replace('/[\/\\\\:*?"<>|]/', '', $string);

        $namaFile = $sanitize("{$namaUnitKerja} - {$tglAwalStr} s/d {$tglAkhirStr}");

        if ($type === 'pdf') {
            $kegiatan = $query->get(); // Tambahkan ini
            $pdf = PDF::loadView('exports.kegiatan_pdf', compact('kegiatan', 'tanggalAwal', 'tanggalAkhir'))
                ->setPaper('a4', 'landscape');

            return $pdf->stream($namaFile . '.pdf');
        }


        if ($type === 'excel') {
            return Excel::download(new KegiatanExport($data), $namaFile . '.xlsx');
        }

        return back()->with('error', 'Tipe export tidak dikenali.');
    }

    
}
