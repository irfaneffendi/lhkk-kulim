@extends('layouts.admin')

@section('title', 'Data Bidang')

@section('content')
<div class="content-header">
  <div class="container-fluid">
    <h1 class="m-0 text-dark">Bidang</h1>
  </div>
</div>

<div class="content">
  <div class="container-fluid">
    <div class="card shadow border-0">
      <div class="card-header bg-primary text-white rounded-top">
        <h5 class="mb-0"><i class="fas fa-sitemap mr-2"></i> Daftar Bidang</h5>
      </div>

      <div class="card-body">
        <div class="mb-3 d-flex justify-content-start">
          <a href="{{ route('bidang.create') }}" class="btn btn-sm btn-primary shadow-sm transition-all">
            <i class="fas fa-plus mr-1"></i> Tambah Bidang
          </a>
        </div>

        <div class="table-responsive">
          <table id="example1" class="table table-hover align-middle table-bordered table-striped mb-0">
            <thead class="thead-light">
              <tr class="text-center">
                <th>Nama</th>
                <th>Unit Kerja</th>
                <th>Dibuat</th>
                <th style="width: 120px;">Aksi</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($bidangs as $bid)
              <tr class="align-middle">
                <td class="font-weight-bold">{{ $bid->nama }}</td>
                <td>
                  <span class="badge badge-info px-3 py-2">{{ $bid->unitKerja->nama ?? '-' }}</span>
                </td>
                <td class="text-muted">{{ $bid->created_at->format('d/m/Y H:i') }}</td>
                <td class="text-center">
                  <a href="{{ route('bidang.edit', $bid->id) }}" class="btn btn-sm btn-warning mr-1" title="Edit">
                    <i class="fas fa-edit"></i>
                  </a>
                  <a href="#" class="btn btn-sm btn-danger btn-delete" data-id="{{ $bid->id }}" title="Hapus">
                    <i class="fas fa-trash-alt"></i>
                  </a>
                  <form id="delete-form-{{ $bid->id }}" action="{{ route('bidang.destroy', $bid->id) }}" method="POST" style="display: none;">
                    @csrf
                    @method('DELETE')
                  </form>
                </td>
              </tr>
              @endforeach
              @if($bidangs->isEmpty())
              <tr>
                <td colspan="4" class="text-center text-muted py-4">
                  <i class="fas fa-exclamation-circle"></i> Belum ada data bidang.
                </td>
              </tr>
              @endif
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const deleteButtons = document.querySelectorAll('.btn-delete');

    deleteButtons.forEach(btn => {
      btn.addEventListener('click', function (e) {
        e.preventDefault();
        const id = this.getAttribute('data-id');
        Swal.fire({
          title: 'Yakin ingin menghapus?',
          text: "Data yang dihapus tidak dapat dikembalikan!",
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#e3342f',
          cancelButtonColor: '#6c757d',
          confirmButtonText: 'Ya, Hapus!',
          cancelButtonText: 'Batal'
        }).then((result) => {
          if (result.isConfirmed) {
            document.getElementById(`delete-form-${id}`).submit();
          }
        });
      });
    });
  });
</script>
@endpush
