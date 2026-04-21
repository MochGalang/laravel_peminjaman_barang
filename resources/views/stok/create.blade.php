@extends('layouts.user_type.auth')

@section('content')
<div class="container">
  <h4>Tambah Stok Barang</h4>

  <form action="{{ route('stok.store') }}" method="POST">
    @csrf

    <div class="mb-3">
      <label>Nama Barang</label>
      <input type="text" name="nama_barang" class="form-control">
    </div>

    <div class="mb-3">
      <label>Kode Barang</label>
      <input type="text" name="kode_barang" class="form-control">
    </div>

    <div class="mb-3">
      <label>Stok</label>
      <input type="number" name="stok" class="form-control">
    </div>

    <div class="mb-3">
      <label>Kondisi</label>
      <select name="kondisi" class="form-control">
        <option value="Baik">Baik</option>
        <option value="Rusak">Rusak</option>
      </select>
    </div>

    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('stok.index') }}" class="btn btn-secondary">Kembali</a>
  </form>
</div>
@endsection