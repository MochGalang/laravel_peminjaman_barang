@extends('layouts.user_type.auth')

@section('content')

<div class="container">

  <h3>Edit Data Stok Barang</h3>

  {{-- ALERT ERROR VALIDASI --}}
  @if ($errors->any())
  <div class="alert alert-danger">
    <ul class="mb-0">
      @foreach ($errors->all() as $error)
      <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
  @endif

  <form action="{{ route('stok.update', $stok->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
      <label class="form-label">Nama Barang</label>
      <input
        type="text"
        name="nama_barang"
        class="form-control"
        value="{{ old('nama_barang', $stok->nama_barang) }}"
        required>
    </div>

    <div class="mb-3">
      <label class="form-label">Kode Barang</label>
      <input
        type="text"
        name="kode_barang"
        class="form-control"
        value="{{ old('kode_barang', $stok->kode_barang) }}"
        required>
    </div>

    <div class="mb-3">
      <label class="form-label">Stok</label>
      <input
        type="number"
        name="stok"
        class="form-control"
        value="{{ old('stok', $stok->stok) }}"
        required>
    </div>

    <div class="mb-3">
      <label class="form-label">Kondisi</label>
      <select name="kondisi" class="form-control" required>
        <option value="">-- Pilih Kondisi --</option>
        <option value="Baik" {{ old('kondisi', $stok->kondisi) == 'Baik' ? 'selected' : '' }}>Baik</option>
        <option value="Rusak" {{ old('kondisi', $stok->kondisi) == 'Rusak' ? 'selected' : '' }}>Rusak</option>
      </select>
    </div>

    <button type="submit" class="btn btn-primary">
      UPDATE
    </button>


    <a href="{{ route('stok.index') }}" class="btn btn-secondary">
      Kembali
    </a>

  </form>

</div>

@endsection