<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\StokBarang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class PeminjamanController extends Controller
{
    public function index()
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        if (Auth::user()->role === 'admin') {
            $peminjaman = Peminjaman::with(['user', 'stok'])->get();
        } else {
            $peminjaman = Peminjaman::with('stok')
                ->where('user_id', Auth::id())
                ->get();
        }

        return view('peminjaman.index', compact('peminjaman'));
    }

    public function create()
    {
        $stok = StokBarang::all();
        return view('peminjaman.create', compact('stok'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'stok_id'        => 'required|exists:stok_barang,id',
            'jumlah'         => 'required|integer|min:1',
            'jaminan_ktp'    => 'required|string',
            'lama_hari'      => 'required|integer|min:1',
            'tanggal_pinjam' => 'required|date'
        ]);

        $barang = StokBarang::find($request->stok_id);

        $stok   = (int) $barang->stok;
        $jumlah = (int) $request->jumlah;
        $lama   = (int) $request->lama_hari;

        if ($stok <= 0) {
            return back()->with('error', 'Stok habis!');
        }

        if ($jumlah > $stok) {
            return back()->with('error', 'Stok tidak cukup!');
        }

        \Illuminate\Support\Facades\DB::transaction(function () use ($barang, $stok, $jumlah, $lama, $request) {
            // kurangi stok
            $barang->stok = $stok - $jumlah;
            $barang->save();

            // hitung batas kembali
            $batas_kembali = Carbon::parse($request->tanggal_pinjam)
                ->addDays($lama)
                ->format('Y-m-d');

            // simpan peminjaman
            Peminjaman::create([
                'user_id'        => Auth::id(),
                'stok_id'        => $request->stok_id,
                'jumlah'         => $jumlah,
                'jaminan_ktp'    => $request->jaminan_ktp,
                'lama_hari'      => $lama,
                'tanggal_pinjam' => $request->tanggal_pinjam,
                'batas_kembali'  => $batas_kembali,
                'status'         => 'dipinjam'
            ]);
        });

        return redirect()
            ->route('peminjaman.index')
            ->with('success', 'Barang berhasil dipinjam');
    }

    public function destroy(string $id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        if (
            Auth::user()->role !== 'admin' &&
            $peminjaman->user_id != Auth::id()
        ) {
            return back()->with('error', 'Tidak punya akses');
        }

        if ($peminjaman->status === 'dipinjam') {
            \Illuminate\Support\Facades\DB::transaction(function () use ($peminjaman) {
                // Kembalikan stok jika belum dikembalikan
                $barang = StokBarang::find($peminjaman->stok_id);
                if ($barang) {
                    $barang->stok += $peminjaman->jumlah;
                    $barang->save();
                }
                $peminjaman->delete();
            });
        } else {
            $peminjaman->delete();
        }

        return back()->with('success', 'Data berhasil dihapus');
    }
}