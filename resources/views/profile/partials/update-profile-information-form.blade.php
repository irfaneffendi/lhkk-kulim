<div class="card shadow border-0">
  <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center rounded-top">
    <h5 class="mb-0"><i class="fas fa-user-cog mr-2"></i> Update Profil</h5>
  </div>

  <form method="POST" action="{{ route('profile.update') }}">
    @csrf
    @method('PATCH')

    <div class="card-body">

      {{-- Name --}}
      <div class="form-group">
        <label for="name"><i class="fas fa-user mr-1 text-secondary"></i> Nama</label>
        <input type="text"
               class="form-control @error('name') is-invalid @enderror"
               id="name"
               name="name"
               value="{{ old('name', $user->name) }}"
               required
               autofocus
               autocomplete="name"
               placeholder="Masukkan nama lengkap">
        @error('name')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>

      {{-- Email --}}
      <div class="form-group">
        <label for="email"><i class="fas fa-envelope mr-1 text-secondary"></i> Email</label>
        <input type="email"
               class="form-control @error('email') is-invalid @enderror"
               id="email"
               name="email"
               value="{{ old('email', $user->email) }}"
               required
               autocomplete="username"
               placeholder="contoh@email.com">
        @error('email')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror

        {{-- Verifikasi Email --}}
        @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
          <div class="mt-2 text-warning small">
            <i class="fas fa-exclamation-circle"></i> Email Anda belum diverifikasi.
            <button form="send-verification" class="btn btn-link btn-sm p-0 align-baseline">
              Klik di sini untuk kirim ulang verifikasi.
            </button>
            @if (session('status') === 'verification-link-sent')
              <p class="text-success mt-1 mb-0 small">
                Link verifikasi baru telah dikirim ke email Anda.
              </p>
            @endif
          </div>
        @endif
      </div>

    </div>

    {{-- Tombol Submit --}}
    <div class="card-footer bg-light text-right">
      <button type="submit" class="btn btn-success shadow-sm">
        <i class="fas fa-save mr-1"></i> Simpan Perubahan
      </button>
      @if (session('status') === 'profile-updated')
        <span class="ml-3 text-success small"><i class="fas fa-check-circle"></i> Berhasil disimpan.</span>
      @endif
    </div>
  </form>
</div>

{{-- Form tersembunyi untuk verifikasi email --}}
<form id="send-verification" method="POST" action="{{ route('verification.send') }}" class="d-none">
  @csrf
</form>
