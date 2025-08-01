@extends('layouts.admin')

@section('title', 'Edit Bidang')

@section('content')
<div class="container mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white">
      <h5 class="mb-0"><i class="fas fa-edit mr-2"></i> Edit Bidang</h5>
    </div>
    <div class="card-body">
      <form action="{{ route('bidang.update', $bidang->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
          <label for="nama">Nama Bidang</label>
          <input type="text" name="nama" id="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama', $bidang->nama) }}" required>
          @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
          <label for="unit_kerja_id">Unit Kerja</label>
          <select name="unit_kerja_id" id="unit_kerja_id" class="form-control @error('unit_kerja_id') is-invalid @enderror" required>
            <option value="">-- Pilih Unit Kerja --</option>
            @foreach ($unitKerjas as $unit)
              <option value="{{ $unit->id }}" {{ $bidang->unit_kerja_id == $unit->id ? 'selected' : '' }}>
                {{ $unit->nama }}
              </option>
            @endforeach
          </select>
          @error('unit_kerja_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mt-4">
          <button type="submit" class="btn btn-success shadow-sm">
            <i class="fas fa-save mr-1"></i> Update
          </button>
          <a href="{{ route('bidang.index') }}" class="btn btn-secondary shadow-sm">
            <i class="fas fa-arrow-left mr-1"></i> Kembali
          </a>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
