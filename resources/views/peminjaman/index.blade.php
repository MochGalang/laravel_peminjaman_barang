@extends('layouts.user_type.auth')

@section('content')
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h5 class="mb-0">Data Peminjaman</h5>

    <a href="{{ route('peminjaman.create') }}"
      class="btn btn-primary btn-sm">
      Tambah
    </a>
  </div>

  <div class="card-body">

    {{-- Biar tabel gak tembus --}}
    <div class="table-responsive">

      <table class="table table-bordered table-striped align-middle">
        <thead class="text-center">
          <tr>
            <th>No</th>

            {{-- ADMIN lihat user --}}
            @if(auth()->check() && auth()->user()->role == 'admin')
            <th>Nama User</th>
            @endif

            <th>Barang</th>
            <th>Jumlah</th>
            <th>No KTP</th>
            <th>Lama</th>
            <th>Tanggal Pinjam</th>
            <th>Batas Kembali</th>
            <th>Status</th>

            {{-- ADMIN punya aksi --}}
            @if(auth()->check() && auth()->user()->role == 'admin')
            <th>Aksi</th>
            @endif
          </tr>
        </thead>

        <tbody>
          @forelse($peminjaman as $p)
          <tr>
            <td class="text-center">{{ $loop->iteration }}</td>

            {{-- ADMIN lihat user --}}
            @if(auth()->check() && auth()->user()->role == 'admin')
            <td>{{ optional($p->user)->name ?? '-' }}</td>
            @endif

            <td>{{ optional($p->stok)->nama_barang ?? 'Tidak ada' }}</td>

            <td class="text-center">{{ $p->jumlah }}</td>

            {{-- KTP disamarkan --}}
            <td class="text-center">
              @if($p->jaminan_ktp)
                {{ substr($p->jaminan_ktp,0,4) }}****{{ substr($p->jaminan_ktp,-4) }}
              @else
                -
              @endif
            </td>

            <td class="text-center">
              {{ $p->lama_hari ? $p->lama_hari . ' Hari' : '-' }}
            </td>

            <td class="text-center">
              {{ $p->tanggal_pinjam ?? '-' }}
            </td>

            <td class="text-center">
              {{ $p->batas_kembali ?? '-' }}
            </td>

            <td class="text-center">
              @if($p->status == 'dipinjam')
                <span class="badge bg-warning">Dipinjam</span>
              @else
                <span class="badge bg-success">Dikembalikan</span>
              @endif
            </td>

            {{-- ADMIN aksi --}}
            @if(auth()->check() && auth()->user()->role == 'admin')
            <td class="text-center">
              @if($p->status == 'dipinjam')
              <form action="{{ route('pengembalian.store') }}" method="POST">
                @csrf

                <input type="hidden"
                  name="peminjaman_id"
                  value="{{ $p->id }}">

                <button class="btn btn-success btn-sm">
                  Kembalikan
                </button>
              </form>
              @else
                -
              @endif
            </td>
            @endif

          </tr>

          @empty
          <tr>
            <td colspan="10" class="text-center">
              Tidak ada data peminjaman
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>

    </div>
  </div>
</div>
@endsection