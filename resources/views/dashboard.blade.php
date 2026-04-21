@extends('layouts.user_type.auth')

@section('content')

<div class="row">

  {{-- TOTAL BARANG --}}
  <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
    <div class="card">
      <div class="card-body">
        <h6>Total Barang</h6>
        <h4>{{ $totalBarang }}</h4>
      </div>
    </div>
  </div>

  {{-- TOTAL PEMINJAMAN --}}
  <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
    <div class="card">
      <div class="card-body">
        <h6>Total Peminjaman</h6>
        <h4>{{ $totalPeminjaman }}</h4>
      </div>
    </div>
  </div>

  {{-- DIPINJAM --}}
  <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
    <div class="card">
      <div class="card-body">
        <h6>Barang Dipinjam</h6>
        <h4>{{ $dipinjam }}</h4>
      </div>
    </div>
  </div>

  {{-- DIKEMBALIKAN --}}
  <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
    <div class="card">
      <div class="card-body">
        <h6>Barang Dikembalikan</h6>
        <h4>{{ $dikembalikan }}</h4>
      </div>
    </div>
  </div>

</div>

@endsection