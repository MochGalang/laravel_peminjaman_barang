<aside class="sidenav navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-3"
  id="sidenav-main">

  {{-- HEADER --}}
  <div class="sidenav-header">
    <i class="fas fa-times p-3 cursor-pointer text-secondary opacity-5 position-absolute end-0 top-0 d-none d-xl-none"
      id="iconSidenav"></i>

    <a class="navbar-brand d-flex align-items-center m-0" href="{{ route('dashboard') }}">
      <img src="{{ asset('assets/img/logo-ct.png') }}" class="navbar-brand-img h-100" alt="logo">
      <span class="ms-3 font-weight-bold">Peminjaman Barang</span>
    </a>
  </div>

  <hr class="horizontal dark mt-0">

  {{-- MENU --}}
  <div class="collapse navbar-collapse w-auto" id="sidenav-collapse-main">
    <ul class="navbar-nav">

      {{-- DASHBOARD (SEMUA ROLE) --}}
      <li class="nav-item">
        <a class="nav-link {{ Request::is('dashboard') ? 'active bg-gradient-primary' : '' }}"
          href="{{ url('dashboard') }}">
          <span class="nav-link-text ms-1">Dashboard</span>
        </a>
      </li>

      {{-- DATA BARANG --}}
      <li class="nav-item mt-3">
        <h6 class="ps-4 ms-2 text-uppercase text-xs font-weight-bolder opacity-6">Data Barang</h6>
      </li>

      {{-- STOK BARANG (ADMIN SAJA) --}}
      @if(Auth::check() && Auth::user()->role === 'admin')
      <li class="nav-item">
        <a class="nav-link {{ Request::is('stok*') ? 'active bg-gradient-primary' : '' }}"
          href="{{ url('stok') }}">
          <span class="nav-link-text ms-1">Stok Barang</span>
        </a>
      </li>
      @endif

      {{-- PEMINJAMAN (ADMIN & USER) --}}
      <li class="nav-item">
        <a class="nav-link {{ Request::is('peminjaman*') ? 'active bg-gradient-primary' : '' }}"
          href="{{ url('peminjaman') }}">
          <span class="nav-link-text ms-1">Peminjaman</span>
        </a>
      </li>

      {{-- PENGEMBALIAN (ADMIN & USER) --}}
      <li class="nav-item">
        <a class="nav-link {{ Request::is('pengembalian*') ? 'active bg-gradient-primary' : '' }}"
          href="{{ url('pengembalian') }}">
          <span class="nav-link-text ms-1">Pengembalian</span>
        </a>
      </li>

      {{-- USER MANAGEMENT (ADMIN SAJA) --}}
      @if(Auth::check() && Auth::user()->role === 'admin')
      <li class="nav-item mt-3">
        <h6 class="ps-4 ms-2 text-uppercase text-xs font-weight-bolder opacity-6">Admin</h6>
      </li>

      <li class="nav-item">
        <a class="nav-link {{ Request::is('user-management*') ? 'active bg-gradient-primary' : '' }}"
          href="{{ url('user-management') }}">
          <span class="nav-link-text ms-1">User Management</span>
        </a>
      </li>
      @endif

    </ul>
  </div>
</aside>