<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengembalian extends Model
{
    use HasFactory;

    // Nama tabel manual
    protected $table = 'pengembalian';

    // Mass assignment
    protected $fillable = [
        'peminjaman_id',
        'tanggal_kembali',
        'status',
        'keterangan',
        'denda', // kalau ada kolom denda
    ];

    // 🔗 RELASI KE PEMINJAMAN
    // Satu pengembalian milik satu peminjaman
    public function peminjaman()
    {
        return $this->belongsTo(Peminjaman::class, 'peminjaman_id', 'id');
    }
}
