<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\StokBarang;
use App\Models\Pengembalian;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PengembalianController extends Controller
{
    public function index()
    {
        $data = Pengembalian::with('peminjaman.stok', 'peminjaman.user')->get();

        return view('pengembalian.index', compact('data'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'peminjaman_id' => 'required|exists:peminjaman,id'
        ]);

        $peminjaman = Peminjaman::find($request->peminjaman_id);

        if ($peminjaman->status == 'dikembalikan') {
            return back()->with('error', 'Barang sudah dikembalikan');
        }

        $today = Carbon::now()->startOfDay();
        $batas = Carbon::parse($peminjaman->batas_kembali)->startOfDay();

        $denda = 0;
        if ($today->greaterThan($batas)) {
            $telat = $today->diffInDays($batas);
            $denda = $telat * 2000;
        }

        \Illuminate\Support\Facades\DB::transaction(function () use ($peminjaman, $today, $denda) {
            // tambah stok kembali
            $barang = StokBarang::find($peminjaman->stok_id);
            if ($barang) {
                $barang->stok += $peminjaman->jumlah;
                $barang->save();
            }

            // simpan pengembalian
            Pengembalian::create([
                'peminjaman_id'   => $peminjaman->id,
                'tanggal_kembali' => $today->format('Y-m-d'),
                'denda'           => $denda
            ]);

            // update status
            $peminjaman->status = 'dikembalikan';
            $peminjaman->save();
        });

        return back()->with('success', 'Barang berhasil dikembalikan');
    }
}