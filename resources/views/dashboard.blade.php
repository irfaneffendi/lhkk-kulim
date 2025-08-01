@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<!-- Content Header -->
<div class="content-header">
  <div class="container-fluid">
    <h1 class="m-0 text-dark">Dashboard</h1>
  </div>
</div>

<!-- Main content -->
<div class="content">
  <div class="container-fluid">

    <div class="card shadow">
      <div class="card-body">
        <div class="row">
          @php
            $colors = ['bg-info', 'bg-success', 'bg-warning', 'bg-danger'];
            $icons = ['ion-document-text'];
            $userUnitKerjaId = auth()->user()->unit_kerja_id;
          @endphp

          @foreach ($unitKerjas as $i => $unit)
            @if (
              !in_array($unit->id, [1, 2]) &&
              ($userUnitKerjaId == $unit->id || in_array($userUnitKerjaId, [1, 2]))
            )
              <div class="col-lg-3 col-md-4 col-sm-6 mb-4 d-flex align-items-stretch">
                <div class="small-box {{ $colors[$i % count($colors)] }} dashboard-box w-100 rounded d-flex flex-column justify-content-between">
                  <div class="inner flex-grow-1 d-flex flex-column justify-content-between">
                    <div>
                      <h3>{{ $kegiatanCounts[$unit->id] ?? 0 }}</h3>
                      <p class="mb-2 text-white" style="white-space: normal; word-break: break-word;">
                        {{ $unit->nama }}
                      </p>
                    </div>
                    <div class="mt-auto pt-2">
                      <a href="{{ route('kegiatan.index', ['unit' => $unit->id]) }}" class="badge badge-primary mt-3">
                        <i class="fas fa-eye"></i> Lihat Kegiatan
                      </a>

                    </div>
                  </div>
                  <div class="icon">
                    <i class="ion {{ $icons[$i % count($icons)] }}"></i>
                  </div>
                </div>

              </div>
            @endif
          @endforeach
        </div>
      </div>
    </div>

  </div>
</div>
@endsection

@push('styles')
<style>
  .dashboard-box {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    padding: 1rem;
    text-align: left;
    overflow: hidden;
  }

  .dashboard-box:hover {
    transform: scale(1.03);
    box-shadow: 0 12px 25px rgba(0, 0, 0, 0.25);
    z-index: 10;
  }

  .dashboard-box .icon {
    font-size: 40px;
    opacity: 0.7;
  }

  .badge-light {
    background: rgba(255, 255, 255, 0.9);
    color: #000;
    font-size: 0.75rem;
    padding: 4px 10px;
    border-radius: 12px;
    width: fit-content;
  }
</style>
@endpush
