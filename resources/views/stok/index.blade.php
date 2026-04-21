@extends('layouts.user_type.auth')

@section('content')

{{-- ALERT SUCCESS --}}
@if (session('success'))
<div class="alert alert-success alert-dismissible fade show mx-3" role="alert">
  {{ session('success') }}
  <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

{{-- ALERT ERROR --}}
@if (session('error'))
<div class="alert alert-danger alert-dismissible fade show" role="alert">
  {{ session('error') }}
  <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="container">



  <h3>Data Stok Barang</h3>

  <a href="{{ route('stok.create') }}" class="btn btn-primary mb-3">
    + Tambah Barang
  </a>

  <table class="table table-bordered">
    <thead>
      <tr>
        <th>No</th>
        <th>Nama Barang</th>
        <th>Kode</th>
        <th>Stok</th>
        <th>Kondisi</th>
        <th>Aksi</th>
      </tr>
    </thead>

    <tbody>
      @foreach($data as $item)
      <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $item->nama_barang }}</td>
        <td>{{ $item->kode_barang }}</td>
        <td>{{ $item->stok }}</td>
        <td>{{ $item->kondisi }}</td>
        <td>
          <a href="{{ route('stok.edit', $item->id) }}" class="btn btn-primary btn-sm">Edit</a>

          <form action="{{ route('stok.destroy', $item->id) }}" method="POST" class="d-inline">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger btn-sm"
              onclick="return confirm('Yakin mau hapus barang ini?')">
              Hapus
            </button>
          </form>
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>

</div>

@endsection