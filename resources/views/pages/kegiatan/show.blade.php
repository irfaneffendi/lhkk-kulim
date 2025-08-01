@extends('layouts.admin')

@section('title', 'Detail Kegiatan')

@section('content')

@php
  $unitKerjaId = Auth::user()->unit_kerja_id;
@endphp

<div class="container-fluid py-4">
  <div class="card shadow-sm">
    <div class="card-header">
      <h4 class="mb-0">Detail Kegiatan</h4>
    </div>

    <div class="card-body">
      <div class="row">
        {{-- LEFT: Carousel Foto --}}
        <div class="col-md-6 mb-3">
          <div class="card h-100 shadow-sm border-0">
            <div class="card-header bg-info text-white">
              <h5 class="mb-0"><i class="fas fa-camera-retro mr-2"></i> Dokumentasi Kegiatan</h5>
            </div>
            <div class="card-body">
              @php
                  $fotos = collect([$kegiatan->foto1, $kegiatan->foto2, $kegiatan->foto3, $kegiatan->foto4])->filter()->values();
              @endphp

              @if ($fotos->count())
              <div id="fotoCarousel" class="carousel slide" data-ride="carousel">
                <div class="carousel-inner rounded-lg shadow-sm">
                  @foreach ($fotos as $index => $foto)
                  <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">
                    <img 
                      src="{{ asset('storage/dokumentasi_kegiatan/' . $foto) }}" 
                      class="d-block w-100 img-fluid rounded zoom-hover"
                      style="max-height: 400px; object-fit: cover; cursor: zoom-in;"
                      data-toggle="modal"
                      data-target="#modalFoto{{ $index }}"
                    >
                  </div>

                  @endforeach
                </div>
                @if($fotos->count() > 1)
                <a class="carousel-control-prev" href="#fotoCarousel" role="button" data-slide="prev">
                  <span class="carousel-control-prev-icon bg-dark rounded-circle p-2" aria-hidden="true"></span>
                </a>
                <a class="carousel-control-next" href="#fotoCarousel" role="button" data-slide="next">
                  <span class="carousel-control-next-icon bg-dark rounded-circle p-2" aria-hidden="true"></span>
                </a>
                @endif
              </div>

              {{-- Modals untuk foto --}}
              @foreach ($fotos as $index => $foto)
              <div class="modal fade" id="modalFoto{{ $index }}" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
                  <div class="modal-content border-0 shadow-lg">
                    <div class="modal-header bg-light border-bottom-0">
                      <h5 class="modal-title">Foto {{ $index + 1 }}</h5>
                      <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                    </div>
                    <div class="modal-body text-center">
                      <img src="{{ asset('storage/dokumentasi_kegiatan/' . $foto) }}" class="img-fluid rounded shadow" style="max-height: 80vh;">
                    </div>
                    <div class="modal-footer bg-light justify-content-between">
                      <!-- <a href="{{ asset('storage/dokumentasi_kegiatan/' . $foto) }}" target="_blank" class="btn btn-primary">
                        <i class="fas fa-expand"></i> Fullscreen
                      </a> -->
                      <a href="{{ asset('storage/dokumentasi_kegiatan/' . $foto) }}" class="btn btn-success" download>
                        <i class="fas fa-download"></i> Download
                      </a>
                      <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="fas fa-times"></i> Tutup
                      </button>
                    </div>

                  </div>
                </div>
              </div>
              @endforeach

              @else
              <p class="text-muted mb-0">Tidak ada dokumentasi foto.</p>
              @endif
            </div>
          </div>
        </div>


        {{-- RIGHT: Informasi kegiatan --}}
        <div class="col-md-6 mb-3">
          <div class="card h-100 shadow-sm border-0">
            <div class="card-header bg-info text-white">
              <h5 class="mb-0"><i class="fas fa-info-circle mr-2"></i> Informasi Kegiatan</h5>
            </div>
            <div class="card-body">
              <div class="mb-3">
                <i class="fas fa-user mr-2 text-secondary"></i>
                <strong>Nama Pegawai:</strong>
                <div class="ml-4 text-dark">{{ $kegiatan->user->name ?? '-' }}</div>
              </div>

              <div class="mb-3">
                <i class="fas fa-building mr-2 text-secondary"></i>
                <strong>Unit Kerja:</strong>
                <div class="ml-4 text-dark">{{ $kegiatan->user->unitKerja->nama ?? '-' }}</div>
              </div>

              <div class="mb-3">
                <i class="fas fa-sitemap mr-2 text-secondary"></i>
                <strong>Bidang:</strong>
                <div class="ml-4 text-dark">{{ $kegiatan->bidang->nama ?? '-' }}</div>
              </div>

              <div class="mb-3">
                <i class="fas fa-calendar-alt mr-2 text-secondary"></i>
                <strong>Tanggal:</strong>
                <div class="ml-4 text-dark">{{ \Carbon\Carbon::parse($kegiatan->tanggal)->format('d-m-Y') }}</div>
              </div>

              <div>
                <i class="fas fa-tasks mr-2 text-secondary"></i>
                <strong>Uraian Kegiatan:</strong>
                <div class="ml-4 text-dark">{{ $kegiatan->uraian_kegiatan }}</div>
              </div>
            </div>
          </div>
        </div>


        {{-- Lampiran PDF --}}
        <div class="col-12 mt-3">
          <div class="card shadow-sm border-0">
            <div class="card-header bg-info text-white d-flex align-items-center">
              <i class="fas fa-file-pdf fa-lg mr-2"></i>
              <strong class="text-uppercase">Lampiran PDF</strong>
            </div>
            <div class="card-body">
              @if ($kegiatan->lampiran_pdf)
                <a href="#" class="btn btn-outline-dark mb-3" data-toggle="modal" data-target="#pdfModal">
                  <i class="fas fa-eye"></i> Lihat Lampiran
                </a>

                {{-- Modal PDF --}}
                <div class="modal fade" id="pdfModal" tabindex="-1" role="dialog">
                  <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
                    <div class="modal-content">
                      <div class="modal-header bg-light">
                        <h5 class="modal-title"><i class="fas fa-file-pdf mr-2 text-danger"></i> Lampiran PDF</h5>
                        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                      </div>
                      <div class="modal-body" style="height: 80vh;">
                        <iframe 
                          src="{{ asset('storage/lampiran_pdf/' . $kegiatan->lampiran_pdf) }}" 
                          width="100%" height="100%" frameborder="0"
                          style="border-radius: 5px; box-shadow: inset 0 0 5px rgba(0,0,0,0.1);"
                        ></iframe>
                      </div>
                      <div class="modal-footer bg-light justify-content-between">
                        <a href="{{ asset('storage/lampiran_pdf/' . $kegiatan->lampiran_pdf) }}" 
                          class="btn btn-primary" target="_blank" download>
                          <i class="fas fa-download"></i> Download PDF
                        </a>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">
                          <i class="fas fa-times"></i> Tutup
                        </button>
                      </div>
                    </div>
                  </div>
                </div>
              @else
                <p class="text-muted mb-0"><i class="fas fa-exclamation-circle mr-1 text-warning"></i> Tidak ada lampiran PDF tersedia.</p>
              @endif
            </div>
          </div>
        </div>


        {{-- Review (selalu tampil, walaupun belum ada isi) --}}
        
        <div class="col-12 mt-4">
          <div class="card shadow-sm border-left-primary">
            <div class="card-header bg-info text-white">
              <h5 class="mb-0"><i class="fas fa-comments"></i> Review Kegiatan</h5>
            </div>

            <br>
            @if (in_array($unitKerjaId, [1, 2]))
              <div class="text-left mt-3">
                <button class="btn btn-outline-primary" data-toggle="modal" data-target="#reviewModal">
                  <i class="fas fa-edit"></i> Tulis / Edit Review
                </button>
              </div>
            @endif


            <div class="card-body">
              <div class="row">
                <div class="col-md-6 mb-3">
                  <div class="p-3 border rounded bg-light h-100">
                    <h6 class="text-primary font-weight-bold">
                      <i class="fas fa-user-tie"></i> Review Camat
                    </h6>
                    <p class="mb-0">
                      {{ $kegiatan->review_camat ?: 'Belum ada review' }}
                    </p>
                  </div>
                </div>
                <div class="col-md-6 mb-3">
                  <div class="p-3 border rounded bg-light h-100">
                    <h6 class="text-info font-weight-bold">
                      <i class="fas fa-user-cog"></i> Review Sekretaris Camat
                    </h6>
                    <p class="mb-0">
                      {{ $kegiatan->review_sekcam ?: 'Belum ada review' }}
                    </p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        

        @if (in_array($unitKerjaId, [1, 2]))
        <!-- Modal Review -->
        <div class="modal fade" id="reviewModal" tabindex="-1" role="dialog" aria-labelledby="reviewModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <form action="{{ route('kegiatan.updateReview', $kegiatan->id) }}" method="POST" class="w-100">
              @csrf
              @method('PUT')
              <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-primary text-white">
                  <h5 class="modal-title" id="reviewModalLabel">
                    <i class="fas fa-pen-alt mr-2"></i> Tulis Review {{ $unitKerjaId == 1 ? 'Camat' : 'Sekretaris Camat' }}
                  </h5>
                  <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                  <div class="form-group">
                    <label for="review" class="font-weight-bold">Review</label>
                    <textarea name="review" id="review" rows="6" class="form-control border border-primary rounded-lg shadow-sm" required>{{ $unitKerjaId == 1 ? $kegiatan->review_camat : $kegiatan->review_sekcam }}</textarea>
                  </div>
                </div>
                <div class="modal-footer bg-light">
                  <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save mr-1"></i> Simpan
                  </button>
                  <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    <i class="fas fa-times mr-1"></i> Batal
                  </button>
                </div>
              </div>
            </form>
          </div>
        </div>
        @endif




        <div class="col-12 mt-4">
          <a href="{{ route('kegiatan.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali ke Daftar
          </a>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
