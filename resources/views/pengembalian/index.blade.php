@extends('layouts.user_type.auth')

@section('content')
<div class="card">
  <div class="card-header d-flex justify-content-between">
    <h5>Data Pengembalian</h5>
  </div>

  <div class="card-body">
    <table class="table table-bordered">
      <thead>
        <tr>
          <th>No</th>
          <th>User</th>
          <th>Barang</th>
          <th>Jumlah</th>
          <th>Tanggal Pinjam</th>
          <th>Batas Kembali</th>
          <th>Tanggal Kembali</th>
          <th>Denda</th>
          <th>Status</th>
        </tr>
      </thead>

      <tbody>
        @forelse($data as $p)
        <tr>
          <td>{{ $loop->iteration }}</td>

          <td>
            {{ $p->peminjaman?->user?->name ?? '-' }}
          </td>

          <td>
            {{ $p->peminjaman?->stok?->nama_barang ?? '-' }}
          </td>

          <td>
            {{ $p->peminjaman?->jumlah ?? '-' }}
          </td>

          <td>
            {{ $p->peminjaman?->tanggal_pinjam ?? '-' }}
          </td>

          <td>
            {{ $p->peminjaman?->batas_kembali ?? '-' }}
          </td>

          <td>
            {{ $p->tanggal_kembali }}
          </td>

          <td>
            @if($p->denda > 0)
              <span class="text-danger fw-bold">
                Rp {{ number_format($p->denda, 0, ',', '.') }}
              </span>
            @else
              <span class="text-success">
                Tidak Ada
              </span>
            @endif
          </td>

          <td>
            <span class="badge bg-success">
              Dikembalikan
            </span>
          </td>
        </tr>

        @empty
        <tr>
          <td colspan="9" class="text-center">
            Belum ada data pengembalian
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection