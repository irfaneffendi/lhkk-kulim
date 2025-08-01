<style>
  #notif-list .dropdown-item {
    white-space: normal !important;
    word-wrap: break-word;
    max-width: 350px;
  }
</style>

<!-- resources/views/layouts/partials/navbar.blade.php -->
<nav class="main-header navbar navbar-expand navbar-white navbar-light">
  <!-- Left navbar links -->
  <ul class="navbar-nav">
    <li class="nav-item">
      <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
    </li>
  </ul>

  <!-- Right navbar links -->
  <ul class="navbar-nav ml-auto">
      <!-- Notifikasi -->
      <!-- resources/views/layouts/partials/navbar.blade.php -->
      <li class="nav-item dropdown">
        <a class="nav-link" data-toggle="dropdown" href="#" id="notifBell">
          <i class="far fa-bell"></i>
          <span class="badge badge-warning navbar-badge" id="notif-count">0</span>
        </a>
        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right" id="notif-list">
            <div id="notif-belum-review"></div>   {{-- CAMAT / SEKCAM --}}
            <div id="notif-sudah-review"></div>   {{-- PEGAWAI --}}
            <span class="dropdown-header">Tidak ada notifikasi</span>
        </div>

      </li>

  </ul>


</nav>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const notifCount = document.getElementById('notif-count');
    const dropdownHeader = document.querySelector('#notif-list .dropdown-header');
    const notifBelumReview = document.getElementById('notif-belum-review');
    const notifSudahReview = document.getElementById('notif-sudah-review');

    let totalNotif = 0;

    Promise.all([
        fetch('/notifikasi-belum-review').then(res => res.json()),
        fetch("{{ route('notifikasi') }}").then(res => res.json())
    ]).then(([belumReview, sudahReview]) => {
        if (belumReview.length > 0) {
            belumReview.forEach(item => {
                notifBelumReview.innerHTML += `
                    <a href="/kegiatan/${item.id}" class="dropdown-item small">
                        <strong>${item.nama_pegawai}</strong><br>
                        Bidang: ${item.bidang}<br>
                        Tanggal: ${item.tanggal}<br>
                        <span class="text-danger font-weight-bold">Belum direview</span>
                    </a>
                    <div class="dropdown-divider"></div>
                `;
            });
            totalNotif += belumReview.length;
        }

        if (sudahReview.length > 0) {
            sudahReview.forEach(item => {
                notifSudahReview.innerHTML += `
                    <a href="/kegiatan/${item.id}" class="dropdown-item small">
                        Bidang: ${item.bidang}<br>
                        Tanggal: ${item.tanggal}<br>
                        <strong>Telah direview oleh ${item.reviewer}</strong>
                    </a>
                    <div class="dropdown-divider"></div>
                `;
            });
            totalNotif += sudahReview.length;

            notifSudahReview.innerHTML += `<a href="{{ route('kegiatan.index') }}" class="dropdown-item dropdown-footer">Lihat Semua Kegiatan</a>`;
        }

        // Update badge dan header
        if (totalNotif > 0) {
            notifCount.textContent = totalNotif;
            notifCount.classList.remove('d-none');
            dropdownHeader.style.display = 'none';
        } else {
            notifCount.textContent = 0;
            dropdownHeader.style.display = 'block';
        }
    });
});
</script>




