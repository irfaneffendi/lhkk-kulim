@extends('layouts.admin')

@section('title', 'Tambah Kegiatan')

@section('content')
<div class="container mt-4">
  <div class="card">
    <div class="card-header bg-primary text-white d-flex align-items-center">
        <i class="fas fa-tasks mr-2"></i>
        <h4 class="mb-0 ml-2">Form Tambah Kegiatan</h4>
    </div>

    <div class="card-body">

      {{-- SweetAlert untuk pesan sukses --}}
      @if (session('success'))
        <script>
          Swal.fire({
            icon: 'success',
            title: 'Berhasil',
            text: '{{ session('success') }}',
            timer: 2000,
            showConfirmButton: false
          });
        </script>
      @endif

      {{-- Menampilkan error validasi --}}
      @if ($errors->any())
        <div class="alert alert-danger">
          <ul class="mb-0">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form action="{{ route('kegiatan.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="user_id" value="{{ auth()->id() }}">

        <div class="mb-3">
          <label class="form-label">Unit Kerja</label>
          <input type="text" class="form-control" value="{{ $unitKerja->nama }}" disabled>
          <input type="hidden" name="unit_kerja_id" value="{{ $unitKerja->id }}">
        </div>

        <div class="mb-3">
          <label class="form-label">Bidang</label>
          <select name="bidang_id" class="form-control" required>
            <option value="">-- Pilih Bidang --</option>
            @foreach($bidangs as $bid)
              <option value="{{ $bid->id }}" {{ old('bidang_id') == $bid->id ? 'selected' : '' }}>
                {{ $bid->nama }}
              </option>
            @endforeach
          </select>
        </div>

        <div class="mb-3">
          <label class="form-label">Tanggal</label>
          <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal') }}" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Uraian Kegiatan</label>
          <textarea name="uraian_kegiatan" class="form-control" rows="3" required>{{ old('uraian_kegiatan') }}</textarea>
        </div>

        <div class="mb-3">
          <label class="form-label">Upload Foto (Maksimal 4)</label>
          <div class="row">
            @for ($i = 1; $i <= 4; $i++)
              <div class="col-md-3 mb-2">
                <input type="file" name="foto{{ $i }}" class="form-control" accept="image/*">
              </div>
            @endfor
          </div>
          <small class="text-muted">* File harus dipilih ulang jika validasi gagal</small>
        </div>

        <div class="mb-3">
          <label class="form-label">Lampiran PDF</label>
          <input type="file" name="lampiran_pdf" class="form-control" accept="application/pdf">
        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-success shadow-sm">
              <i class="fas fa-save mr-1"></i> Simpan
            </button>
            <a href="{{ route('kegiatan.index') }}" class="btn btn-secondary shadow-sm">
              <i class="fas fa-arrow-left mr-1"></i> Kembali
            </a>
        </div>
      </form>

    </div>
  </div>
</div>
@endsection
