<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Kegiatan;
use App\Models\Bidang;
use App\Models\UnitKerja;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use PDF;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;

class KegiatanController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        $query = Kegiatan::with('bidang', 'unitKerja', 'user')->latest();

        $unitKerjaList = UnitKerja::all();

        $filteredUnitKerja = null;

        // Jika Camat atau Sekretaris Camat
        if (in_array($user->unit_kerja_id, [1, 2])) {
            if ($request->has('unit')) {
                $query->whereHas('user', function ($q) use ($request) {
                    $q->where('unit_kerja_id', $request->unit);
                });

                // Ambil nama unit kerja berdasarkan ID dari parameter
                $filteredUnitKerja = UnitKerja::find($request->unit);
            }
        } else {
            // Selain Camat dan Sekretaris, hanya tampilkan miliknya
            $query->whereHas('user', function ($q) use ($user) {
                $q->where('unit_kerja_id', $user->unit_kerja_id);
            });
        }

        $kegiatan = $query->get();

        return view('pages.kegiatan.index', compact('kegiatan', 'unitKerjaList', 'filteredUnitKerja'));
    }



    public function create()
    {
        if (in_array(auth()->user()->unit_kerja_id, [1, 2])) {
            abort(403, 'Anda tidak memiliki izin untuk melakukan aksi ini.');
        }


        $unitKerja = auth()->user()->unitKerja;
        $bidangs = Bidang::where('unit_kerja_id', auth()->user()->unit_kerja_id)->get();

        return view('pages.kegiatan.create', compact('unitKerja', 'bidangs'));
    }

    public function store(Request $request)
    {
        if (in_array(auth()->user()->unit_kerja_id, [1, 2])) {
            abort(403, 'Anda tidak memiliki izin untuk melakukan aksi ini.');
        }
        // dd($request->all());

        $request->validate([
            'bidang_id' => 'nullable|exists:bidang,id',
            'unit_kerja_id' => 'required|exists:unit_kerja,id',
            'tanggal' => 'required|date',
            'uraian_kegiatan' => 'required|string',

            // Batas maksimal 2MB per gambar
            'foto1' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'foto2' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'foto3' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'foto4' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',

            // Batas maksimal 5MB PDF
            'lampiran_pdf' => 'nullable|mimes:pdf|max:5120',
        ], [
            'foto1.max' => 'Ukuran foto1 tidak boleh lebih dari 2MB.',
            'foto2.max' => 'Ukuran foto2 tidak boleh lebih dari 2MB.',
            'foto3.max' => 'Ukuran foto3 tidak boleh lebih dari 2MB.',
            'foto4.max' => 'Ukuran foto4 tidak boleh lebih dari 2MB.',
            'lampiran_pdf.max' => 'Ukuran lampiran PDF tidak boleh lebih dari 5MB.',
        ]);

        $data = $request->only([
            'bidang_id',
            'unit_kerja_id',
            'tanggal',
            'uraian_kegiatan',
        ]);

        $data['user_id'] = Auth::id();

        // dd($data);  

        $imageManager = new ImageManager(new Driver());

        foreach (['foto1', 'foto2', 'foto3', 'foto4'] as $foto) {
            if ($request->hasFile($foto)) {
                $originalFile = $request->file($foto);
                
                $filename = pathinfo($originalFile->hashName(), PATHINFO_FILENAME) . '.webp';

                $webpImage = $imageManager
                    ->read($originalFile->getPathname())
                    ->cover(800, 800)
                    ->toWebp(75);

                Storage::disk('public')->put(
                    "dokumentasi_kegiatan/{$filename}", 
                    $webpImage->toString());

                $data[$foto] = $filename;
            }
        }

        if ($request->hasFile('lampiran_pdf')) {
            $pdfFile = $request->file('lampiran_pdf');
            $pdfFilename = $pdfFile->hashName();
            $pdfFile->storeAs('lampiran_pdf', $pdfFilename, 'public');
            $data['lampiran_pdf'] = $pdfFilename;
        }

        Kegiatan::create($data);

        return redirect()->route('kegiatan.index')->with('success', 'Kegiatan berhasil ditambahkan.');
    }

    public function show($id)
    {
        $kegiatan = Kegiatan::with(['user.unitKerja', 'bidang'])->findOrFail($id);

        // Tandai notifikasi sebagai dilihat jika user adalah pemilik kegiatan
        if (auth()->id() === $kegiatan->user_id) {
            $updated = false;

            if ($kegiatan->review1 && !$kegiatan->seen_review1) {
                $kegiatan->seen_review1 = true;
                $updated = true;
            }

            if ($kegiatan->review2 && !$kegiatan->seen_review2) {
                $kegiatan->seen_review2 = true;
                $updated = true;
            }

            if ($updated) {
                $kegiatan->save();
            }
        }

        return view('pages.kegiatan.show', compact('kegiatan'));
    }


    public function edit($id)
    {

        if (in_array(auth()->user()->unit_kerja_id, [1, 2])) {
            abort(403, 'Anda tidak memiliki izin untuk melakukan aksi ini.');
        }

        $kegiatan = Kegiatan::findOrFail($id);
        $unitKerja = auth()->user()->unitKerja;
        $bidangs = Bidang::where('unit_kerja_id', auth()->user()->unit_kerja_id)->get();
        return view('pages.kegiatan.edit', compact('kegiatan', 'bidangs', 'unitKerja'));
    }

    public function update(Request $request, $id)
    {

        if (in_array(auth()->user()->unit_kerja_id, [1, 2])) {
            abort(403, 'Anda tidak memiliki izin untuk melakukan aksi ini.');
        }

        $kegiatan = Kegiatan::findOrFail($id);

        $request->validate([
            'bidang_id' => 'nullable|exists:bidang,id',
            'tanggal' => 'required|date',
            'uraian_kegiatan' => 'required|string|max:1000',

            // Foto: max 2MB dan hanya jpeg, png, jpg, webp
            'foto1' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'foto2' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'foto3' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'foto4' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',

            // PDF: max 5MB
            'lampiran_pdf' => 'nullable|mimes:pdf|max:5120',
        ], [
            'tanggal.required' => 'Tanggal wajib diisi.',
            'tanggal.date' => 'Format tanggal tidak valid.',
            'uraian_kegiatan.required' => 'Uraian kegiatan wajib diisi.',
            'uraian_kegiatan.max' => 'Uraian kegiatan maksimal 1000 karakter.',

            'foto1.image' => 'Foto 1 harus berupa gambar.',
            'foto1.mimes' => 'Foto 1 harus berformat jpeg, png, jpg, atau webp.',
            'foto1.max' => 'Ukuran Foto 1 maksimal 2MB.',

            'foto2.image' => 'Foto 2 harus berupa gambar.',
            'foto2.mimes' => 'Foto 2 harus berformat jpeg, png, jpg, atau webp.',
            'foto2.max' => 'Ukuran Foto 2 maksimal 2MB.',

            'foto3.image' => 'Foto 3 harus berupa gambar.',
            'foto3.mimes' => 'Foto 3 harus berformat jpeg, png, jpg, atau webp.',
            'foto3.max' => 'Ukuran Foto 3 maksimal 2MB.',

            'foto4.image' => 'Foto 4 harus berupa gambar.',
            'foto4.mimes' => 'Foto 4 harus berformat jpeg, png, jpg, atau webp.',
            'foto4.max' => 'Ukuran Foto 4 maksimal 2MB.',

            'lampiran_pdf.mimes' => 'Lampiran harus berupa file PDF.',
            'lampiran_pdf.max' => 'Ukuran lampiran maksimal 5MB.',
        ]);


        $data = $request->only([
            'bidang_id',
            'tanggal',
            'uraian_kegiatan',
        ]);

        $imageManager = new ImageManager(new Driver());

        foreach (['foto1', 'foto2', 'foto3', 'foto4'] as $foto) {
            if ($request->hasFile($foto)) {
                // Hapus file lama jika ada
                if ($kegiatan->$foto) {
                    Storage::disk('public')->delete('dokumentasi_kegiatan/' . $kegiatan->$foto);
                }

                // Simpan file baru sebagai WebP
                $originalFile = $request->file($foto);
                $filename = pathinfo($originalFile->hashName(), PATHINFO_FILENAME) . '.webp';

                $webpImage = $imageManager
                    ->read($originalFile->getPathname())
                    ->cover(800, 800)
                    ->toWebp(75);

                Storage::disk('public')->put(
                    "dokumentasi_kegiatan/{$filename}",
                    $webpImage->toString()
                );

                $data[$foto] = $filename;
            }
        }

        // Hapus PDF lama jika ada file baru
        if ($request->hasFile('lampiran_pdf')) {
            if ($kegiatan->lampiran_pdf) {
                Storage::disk('public')->delete('lampiran_pdf/' . $kegiatan->lampiran_pdf);
            }

            $pdfFile = $request->file('lampiran_pdf');
            $pdfFilename = $pdfFile->hashName();
            $pdfFile->storeAs('lampiran_pdf', $pdfFilename, 'public');
            $data['lampiran_pdf'] = $pdfFilename;
        }

        $kegiatan->update($data);

        return redirect()->route('kegiatan.index')->with('success', 'Data kegiatan berhasil diperbarui.');
    }

    public function destroy($id)
    {

        if (in_array(auth()->user()->unit_kerja_id, [1, 2])) {
            abort(403, 'Anda tidak memiliki izin untuk melakukan aksi ini.');
        }

        
        $kegiatan = Kegiatan::findOrFail($id);

        // Hapus file lampiran jika ada
        if ($kegiatan->lampiran_pdf) {
            Storage::disk('public')->delete('lampiran_pdf/' . $kegiatan->lampiran_pdf);
        }

        foreach (['foto1', 'foto2', 'foto3', 'foto4'] as $foto) {
            if ($kegiatan->$foto) {
                Storage::disk('public')->delete('dokumentasi_kegiatan/' . $kegiatan->$foto);
            }
        }

        $kegiatan->delete();
        return redirect()->route('kegiatan.index')->with('success', 'Data kegiatan berhasil dihapus.');
    }

    public function updateReview(Request $request, $id)
    {
        $kegiatan = Kegiatan::findOrFail($id);
        $user = Auth::user();

        $request->validate([
            'review' => 'required|string',
        ]);

        if ($user->unit_kerja_id == 2) { // Camat
            $kegiatan->review1 = $request->review;
        } elseif ($user->unit_kerja_id == 1) { // Sekretaris Camat
            $kegiatan->review2 = $request->review;
        }
        else {
            abort(403, 'Anda tidak memiliki akses untuk melakukan review ini.');
        }

        $kegiatan->save();

        return redirect()->back()->with('success', 'Review berhasil disimpan.');
    }

    public function getNotifikasi()
    {
        $userId = auth()->id();

        $kegiatan = Kegiatan::with('bidang')
            ->where('user_id', $userId)
            ->where(function ($q) {
                $q->where(function ($q2) {
                    $q2->whereNotNull('review1')->where('seen_review1', false);
                })->orWhere(function ($q2) {
                    $q2->whereNotNull('review2')->where('seen_review2', false);
                });
            })
            ->latest()
            ->take(5)
            ->get();

        $notifikasi = $kegiatan->map(function ($k) {
            $bidang = $k->bidang ? $k->bidang->nama : 'Tidak diketahui';
            $reviewer = [];

            // Sekarang: review1 = Camat, review2 = Sekretaris Camat
            if ($k->review1 && !$k->seen_review1) {
                $reviewer[] = 'Camat';
            }

            if ($k->review2 && !$k->seen_review2) {
                $reviewer[] = 'Sekcam';
            }

            return [
                'id' => $k->id,
                'bidang' => $bidang,
                'tanggal' => \Carbon\Carbon::parse($k->tanggal)->translatedFormat('d F Y'),
                'reviewer' => implode(' dan ', $reviewer),
            ];
        });


        return response()->json($notifikasi);
    }

    public function getNotifikasiBelumReview()
    {
        $user = auth()->user();

        if (!in_array($user->unit_kerja_id, [1, 2])) {
            return response()->json([]); // Bukan Camat/Sekcam, tidak perlu notifikasi
        }

        $kegiatan = Kegiatan::with('bidang', 'user')
            ->when($user->unit_kerja_id == 2, function ($q) {
                // Camat → review1 harus null
                $q->whereNull('review1');
            })
            ->when($user->unit_kerja_id == 1, function ($q) {
                // Sekretaris Camat → review2 harus null
                $q->whereNull('review2');
            })
            ->latest()
            ->take(5)
            ->get();

        $notifikasi = $kegiatan->map(function ($k) {
            return [
                'id' => $k->id,
                'bidang' => $k->bidang->nama ?? 'Tidak diketahui',
                'tanggal' => \Carbon\Carbon::parse($k->tanggal)->translatedFormat('d F Y'),
                'nama_pegawai' => $k->user->name ?? 'Tidak diketahui',
            ];
        });

        return response()->json($notifikasi);
    }



    



}
