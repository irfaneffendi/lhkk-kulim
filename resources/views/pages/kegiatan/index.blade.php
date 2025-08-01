@extends('layouts.admin')

@section('title', 'Data Kegiatan')

@section('content')


<div class="content-header">
  <div class="container-fluid">
    <h1 class="m-0 text-dark">Data Kegiatan</h1>
  </div>
</div>

@php
  $terbatas = in_array(auth()->user()->unit_kerja_id, [1, 2]);
@endphp

<div class="content">
  <div class="container-fluid">
    <div class="card shadow border-0">
      <div class="card-header bg-primary text-white rounded-top">
        <h5 class="mb-0"><i class="fas fa-tasks mr-2"></i> Daftar Kegiatan</h5>
      </div>

      <div class="card-body">
        @if($filteredUnitKerja)
          <div class="alert alert-info">
            Menampilkan kegiatan dari unit kerja: <strong>{{ $filteredUnitKerja->nama }}</strong>
          </div>
        @endif

        @unless($terbatas)
        <div class="mb-3">
          <a href="{{ route('kegiatan.create') }}" class="btn btn-primary btn-sm shadow-sm">
            <i class="fas fa-plus mr-1"></i> Tambah Kegiatan
          </a>
        </div>
        @endunless

        <div class="text-right my-3">
          <button id="toggleExportCard" class="btn btn-success btn-sm">
            <i class="fas fa-file-export mr-1"></i> Export Data
          </button>
        </div>


        <div id="exportCard" class="card border border-success shadow-sm" style="display: none;">
          <div class="card-header bg-success text-white">
            <h5 class="mb-0"><i class="fas fa-download mr-1"></i> Export Kegiatan</h5>
          </div>
          <div class="card-body">
            <form method="GET" action="{{ route('kegiatan.export') }}" target="_blank">
              <div class="form-row">
                <div class="form-group col-md-4">
                  <label for="tanggal_awal">Tanggal Awal</label>
                  <input type="date" name="tanggal_awal" id="tanggal_awal" class="form-control" required>
                </div>
                <div class="form-group col-md-4">
                  <label for="tanggal_akhir">Tanggal Akhir</label>
                  <input type="date" name="tanggal_akhir" id="tanggal_akhir" class="form-control" required>
                </div>
                <div class="form-group col-md-4">
                  <label for="unit_kerja_id">Unit Kerja</label>
                  <select name="unit_kerja_id" id="unit_kerja_id" class="form-control" {{ in_array(auth()->user()->unit_kerja_id, [1, 2]) ? '' : 'readonly disabled' }}>
                    @if (in_array(auth()->user()->unit_kerja_id, [1, 2]))
                      <option value="">-- Semua Unit --</option>
                      @foreach ($unitKerjaList as $unit)
                        <option value="{{ $unit->id }}">{{ $unit->nama }}</option>
                      @endforeach
                    @else
                      @php $unit = auth()->user()->unitKerja; @endphp
                      <option value="{{ $unit->id }}" selected>{{ $unit->nama }}</option>
                    </select>
                    <input type="hidden" name="unit_kerja_id" value="{{ $unit->id }}">
                    @endif
                  </select>

                </div>
              </div>

              <div class="text-right">
                <button type="submit" name="type" value="excel" class="btn btn-outline-success">
                  <i class="fas fa-file-excel"></i> Export Excel
                </button>
                <button type="submit" name="type" value="pdf" class="btn btn-outline-danger">
                  <i class="fas fa-file-pdf"></i> Export PDF
                </button>
              </div>
            </form>
          </div>
        </div>


        <div class="table-responsive">
          <table id="example1" class="table table-hover align-middle table-bordered table-striped mb-0">
            <thead class="thead-light text-center">
              <tr>
                <th>Jabatan</th>
                <th>Bidang</th>
                <th>Tanggal</th>
                <th>Uraian</th>
                <th style="width: 130px;">Aksi</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($kegiatan as $item)
              <tr>
                <td>{{ $item->user->unitKerja->nama ?? '-' }}</td>
                <td>
                  <span class="badge badge-info px-3 py-2">{{ $item->bidang->nama ?? '-' }}</span>
                </td>
                <td class="text-nowrap">{{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') }}</td>
                <td>{{ \Illuminate\Support\Str::limit($item->uraian_kegiatan, 50, '...') }}</td>
                <td class="text-center">
                  <a href="{{ route('kegiatan.show', $item->id) }}" class="btn btn-info btn-sm mr-1" title="Lihat">
                    <i class="fas fa-eye"></i>
                  </a>
                  @unless($terbatas)
                    <a href="{{ route('kegiatan.edit', $item->id) }}" class="btn btn-warning btn-sm mr-1" title="Edit">
                      <i class="fas fa-edit"></i>
                    </a>
                    <form action="{{ route('kegiatan.destroy', $item->id) }}" method="POST" class="d-inline form-delete">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
                        <i class="fas fa-trash-alt"></i>
                      </button>
                    </form>

                  @endunless
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="5" class="text-center text-muted py-4">
                  <i class="fas fa-exclamation-circle"></i> Belum ada data kegiatan.
                </td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script>
    // Konfirmasi sebelum menghapus
    document.querySelectorAll('.form-delete').forEach(form => {
      form.addEventListener('submit', function (e) {
        e.preventDefault(); // Cegah submit langsung

        Swal.fire({
          title: 'Yakin ingin menghapus?',
          text: "Data yang dihapus tidak dapat dikembalikan!",
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#d33',
          cancelButtonColor: '#6c757d',
          confirmButtonText: 'Ya, hapus',
          cancelButtonText: 'Batal'
        }).then((result) => {
          if (result.isConfirmed) {
            form.submit(); // Submit jika dikonfirmasi
          }
        });
      });
    });

    // Notifikasi jika sukses
    @if (session('success'))
      Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: '{{ session('success') }}',
        timer: 2000,
        showConfirmButton: false
      });
    @endif
  </script>

  <script>
  document.getElementById('toggleExportCard').addEventListener('click', function () {
    const card = document.getElementById('exportCard');
    if (card.style.display === 'none') {
      card.style.display = 'block';
      card.classList.add('animate__animated', 'animate__slideInDown');
    } else {
      card.classList.remove('animate__slideInDown');
      card.classList.add('animate__slideOutUp');
      setTimeout(() => {
        card.style.display = 'none';
        card.classList.remove('animate__animated', 'animate__slideOutUp');
      }, 500);
    }
  });
</script>
@endpush

