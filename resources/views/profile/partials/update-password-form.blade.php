<!-- Card: Update Password -->
<div class="card shadow border-0">
  <div class="card-header bg-warning text-dark rounded-top">
    <h5 class="mb-0"><i class="fas fa-lock mr-2"></i> Ubah Password</h5>
  </div>

  <form method="POST" action="{{ route('password.update') }}">
    @csrf
    @method('PUT')

    <div class="card-body">

      {{-- Password Lama --}}
      <div class="form-group">
        <label for="update_password_current_password">
          <i class="fas fa-key mr-1 text-secondary"></i> Password Saat Ini
        </label>
        <input type="password"
               class="form-control @error('current_password', 'updatePassword') is-invalid @enderror"
               id="update_password_current_password"
               name="current_password"
               autocomplete="current-password"
               placeholder="Masukkan password lama">
        @error('current_password', 'updatePassword')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>

      {{-- Password Baru --}}
      <div class="form-group">
        <label for="update_password_password">
          <i class="fas fa-lock-open mr-1 text-secondary"></i> Password Baru
        </label>
        <input type="password"
               class="form-control @error('password', 'updatePassword') is-invalid @enderror"
               id="update_password_password"
               name="password"
               autocomplete="new-password"
               placeholder="Masukkan password baru">
        @error('password', 'updatePassword')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>

      {{-- Konfirmasi Password --}}
      <div class="form-group">
        <label for="update_password_password_confirmation">
          <i class="fas fa-check-circle mr-1 text-secondary"></i> Konfirmasi Password
        </label>
        <input type="password"
               class="form-control @error('password_confirmation', 'updatePassword') is-invalid @enderror"
               id="update_password_password_confirmation"
               name="password_confirmation"
               autocomplete="new-password"
               placeholder="Ulangi password baru">
        @error('password_confirmation', 'updatePassword')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>

    </div>

    <div class="card-footer bg-light text-right">
      <button type="submit" class="btn btn-warning shadow-sm text-dark">
        <i class="fas fa-save mr-1"></i> Simpan Perubahan
      </button>

      @if (session('status') === 'password-updated')
        <span class="ml-3 text-success small">
          <i class="fas fa-check-circle"></i> Password berhasil diperbarui.
        </span>
      @endif
    </div>
  </form>
</div>
