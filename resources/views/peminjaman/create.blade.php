@extends('layouts.user_type.auth')

@section('content')
<div class="card">
  <div class="card-header">
    <h5>Tambah Peminjaman</h5>
  </div>

  <div class="card-body">

    {{-- ALERT ERROR --}}
    @if(session('error'))
    <div class="alert alert-danger">
      {{ session('error') }}
    </div>
    @endif

    {{-- VALIDATION ERROR --}}
    @if ($errors->any())
    <div class="alert alert-danger">
      <ul class="mb-0">
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
    @endif

    <form action="{{ route('peminjaman.store') }}" method="POST">
      @csrf

      {{-- PILIH BARANG --}}
      <div class="mb-3">
        <label>Barang</label>
        <select name="stok_id" class="form-control" required>
          <option value="">-- Pilih Barang --</option>
          @foreach($stok as $s)
          <option value="{{ $s->id }}">
            {{ $s->nama_barang }} (Stok: {{ $s->stok }})
          </option>
          @endforeach
        </select>
      </div>

      {{-- JUMLAH --}}
      <div class="mb-3">
        <label>Jumlah</label>
        <input type="number" name="jumlah" class="form-control" min="1" required>
      </div>

      {{-- JAMINAN KTP --}}
      <div class="mb-3">
        <label>No KTP</label>
        <input type="text" name="jaminan_ktp" class="form-control" required>
      </div>

      {{-- LAMA PINJAM --}}
      <div class="mb-3">
        <label>Lama Pinjam (Hari)</label>
        <input type="number" name="lama_hari" class="form-control" min="1" required>
      </div>

      {{-- TANGGAL --}}
      <div class="mb-3">
        <label>Tanggal Pinjam</label>
        <input type="date" name="tanggal_pinjam" class="form-control" required>
      </div>

      {{-- BUTTON --}}
      <div class="d-flex justify-content-between">
        <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary">
          Kembali
        </a>

        <button type="submit" class="btn btn-primary">
          Simpan
        </button>
      </div>

    </form>
  </div>
</div>
@endsection