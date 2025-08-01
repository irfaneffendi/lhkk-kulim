<aside class="main-sidebar sidebar-dark-primary elevation-4">
  <!-- Brand Logo -->
  <a href="{{ url('/') }}" class="brand-link bg-gradient-info text-sm">
    <img src="{{ asset('adminlte/dist/img/AdminLTELogo.png') }}" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .9">
    <span class="brand-text font-weight-light">e-LHKK Kulim</span>
  </a>

  <!-- Sidebar -->
  <div class="sidebar">
    <!-- User Panel -->
    <div class="user-panel mt-3 pb-3 mb-3 d-flex align-items-center border-bottom">
      <div class="image">
        <img src="{{ asset('adminlte/dist/img/user2-160x160.jpg') }}" class="img-circle elevation-2" alt="User Image">
      </div>
      <div class="info flex-grow-1 ml-2">
        <a href="#" class="d-block text-white text-wrap" style="word-break: break-word;">{{ auth()->user()?->name ?? 'User' }}</a>
      </div>
    </div>


    <!-- Sidebar Menu -->
    <nav class="mt-2">
      <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
        
        <!-- Menu: DASHBOARD -->
        <li class="nav-item">
          <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="nav-icon fas fa-home"></i>
            <p>Dashboard</p>
          </a>
        </li>

        <!-- Menu: PROFIL -->
        <li class="nav-item">
          <a href="{{ route('profile.edit') }}" class="nav-link {{ request()->routeIs('profile.edit') ? 'active' : '' }}">
            <i class="nav-icon fas fa-user-circle"></i>
            <p>Profil Saya</p>
          </a>
        </li>

        <!-- Conditional Menu -->
        @php $unit = auth()->user()?->unit_kerja_id; @endphp
        @if (!in_array($unit, [1, 2]))
        <li class="nav-item">
          <a href="{{ route('bidang.index') }}" class="nav-link {{ request()->routeIs('bidang.index') ? 'active' : '' }}">
            <i class="nav-icon fas fa-stream"></i>
            <p>Bidang</p>
          </a>
        </li>
        @endif

        <!-- Menu: KEGIATAN -->
        <li class="nav-item">
          <a href="{{ route('kegiatan.index') }}" class="nav-link {{ request()->routeIs('kegiatan.index') ? 'active' : '' }}">
            <i class="nav-icon fas fa-tasks"></i>
            <p>Kegiatan</p>
          </a>
        </li>

        <!-- Divider -->
        <li class="nav-header mt-3 text-muted">LAINNYA</li>

        <!-- Menu: LOGOUT -->
        <li class="nav-item">
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <a href="{{ route('logout') }}" 
              class="nav-link text-danger"
              onclick="event.preventDefault(); this.closest('form').submit();">
              <i class="nav-icon fas fa-sign-out-alt"></i>
              <p>Keluar</p>
            </a>
          </form>
        </li>
      </ul>
    </nav>
  </div>
</aside>
