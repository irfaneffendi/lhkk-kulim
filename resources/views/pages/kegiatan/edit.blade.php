@extends('layouts.admin')

@section('title', 'Edit Kegiatan')

@section('content')
<div class="content-header">
</div>

<div class="content">
  <div class="container-fluid">
    <div class="card shadow-sm border-0">
      <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center rounded-top">
        <h5 class="mb-0"><i class="fas fa-edit"></i> Form Edit Kegiatan</h5>
        
      </div>

      <div class="card-body">
        <form action="{{ route('kegiatan.update', $kegiatan->id) }}" method="POST" enctype="multipart/form-data">
          @csrf
          @method('PUT')

          {{-- Sub Kegiatan --}}
          <div class="form-group">
            <label for="bidang_id">Sub Kegiatan</label>
            <select name="bidang_id" class="form-control @error('bidang_id') is-invalid @enderror" required>
              <option value="">-- Pilih Sub Kegiatan --</option>
              @foreach ($bidangs as $sub)
                <option value="{{ $sub->id }}" {{ $sub->id == old('bidang_id', $kegiatan->bidang_id) ? 'selected' : '' }}>
                  {{ $sub->nama }}
                </option>
              @endforeach
            </select>
            @error('bidang_id')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          {{-- Tanggal --}}
          <div class="form-group">
            <label for="tanggal">Tanggal</label>
            <input type="date" name="tanggal" class="form-control @error('tanggal') is-invalid @enderror"
                   value="{{ old('tanggal', $kegiatan->tanggal ? \Carbon\Carbon::parse($kegiatan->tanggal)->format('Y-m-d') : '') }}">
            @error('tanggal')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          {{-- Uraian Kegiatan --}}
          <div class="form-group">
            <label for="uraian_kegiatan">Uraian Kegiatan</label>
            <textarea name="uraian_kegiatan" class="form-control @error('uraian_kegiatan') is-invalid @enderror" rows="3">{{ old('uraian_kegiatan', $kegiatan->uraian_kegiatan) }}</textarea>
            @error('uraian_kegiatan')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          {{-- Upload Foto (1 - 4) --}}
          <div class="row">
            @for ($i = 1; $i <= 4; $i++)
              @php $foto = 'foto' . $i; @endphp
              <div class="col-md-6">
                <div class="form-group">
                  <label for="{{ $foto }}">Foto {{ $i }}</label><br>
                  @if ($kegiatan->$foto)
                    <img src="{{ asset('storage/dokumentasi_kegiatan/' . $kegiatan->$foto) }}" width="100" class="mb-2 rounded shadow">
                  @endif
                  <input type="file" name="{{ $foto }}" class="form-control-file @error($foto) is-invalid @enderror">
                  @error($foto)
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                  @enderror
                </div>
              </div>
            @endfor
          </div>

          {{-- Lampiran PDF --}}
          <div class="form-group">
            <label for="lampiran_pdf">Lampiran PDF</label><br>
            @if ($kegiatan->lampiran_pdf)
              <a href="{{ asset('storage/lampiran_pdf/' . $kegiatan->lampiran_pdf) }}" target="_blank" class="btn btn-sm btn-outline-primary mb-2">
                <i class="fas fa-file-pdf"></i> Lihat PDF
              </a>
            @endif
            <input type="file" name="lampiran_pdf" class="form-control @error('lampiran_pdf') is-invalid @enderror">
            @error('lampiran_pdf')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="mt-4">
            <button type="submit" class="btn btn-success shadow-sm">
              <i class="fas fa-save mr-1"></i> Update
            </button>
            <a href="{{ route('kegiatan.index') }}" class="btn btn-secondary shadow-sm">
              <i class="fas fa-arrow-left mr-1"></i> Kembali
            </a>
          </div>

        </form>
      </div>
    </div>
  </div>
</div>
@endsection

{{-- SweetAlert for Validation Error --}}
@push('scripts')
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  @if ($errors->any())
    <script>
      Swal.fire({
        icon: 'error',
        title: 'Gagal menyimpan data!',
        html: `
          <ul style="text-align: left;">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        `
      });
    </script>
  @endif
@endpush
