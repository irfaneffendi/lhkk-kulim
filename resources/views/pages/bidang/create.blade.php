@extends('layouts.admin')

@section('title', 'Tambah Bidang')

@section('content')
<div class="container mt-4">
  <div class="card shadow border-0">
    <div class="card-header bg-primary text-white">
      <h5 class="mb-0"><i class="fas fa-plus-circle mr-2"></i> Tambah Bidang</h5>
    </div>
    <div class="card-body">
      <form action="{{ route('bidang.store') }}" method="POST">
        @csrf

        <div class="form-group">
          <label for="nama">Nama Bidang <span class="text-danger">*</span></label>
          <input type="text" name="nama" id="nama" class="form-control" value="{{ old('nama') }}" placeholder="Masukkan nama bidang" required>
          @error('nama')
            <small class="text-danger">{{ $message }}</small>
          @enderror
        </div>

        <div class="form-group">
          <label for="unit_kerja_id">Unit Kerja</label>
          <input type="text" class="form-control bg-light" value="{{ auth()->user()->unitKerja->nama ?? '-' }}" disabled>
          <input type="hidden" name="unit_kerja_id" value="{{ auth()->user()->unit_kerja_id }}">
        </div>

        <div class="mt-4 d-flex justify-content-between">
          <a href="{{ route('bidang.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left mr-1"></i> Kembali
          </a>
          <button type="submit" class="btn btn-success">
            <i class="fas fa-save mr-1"></i> Simpan
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

@section('scripts')
  @if(session('success'))
    <script>
      Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: '{{ session('success') }}',
        showConfirmButton: false,
        timer: 2000
      });
    </script>
  @endif

  @if ($errors->any())
    <script>
      Swal.fire({
        icon: 'error',
        title: 'Gagal Menyimpan!',
        html: `{!! implode('<br>', $errors->all()) !!}`,
      });
    </script>
  @endif
@endsection
