<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    use HasFactory;

    protected $table = 'peminjaman';

    protected $fillable = [
        'user_id',
        'stok_id',
        'jumlah',
        'jaminan_ktp',
        'lama_hari',
        'tanggal_pinjam',
        'batas_kembali',
        'status'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function stok()
    {
        return $this->belongsTo(StokBarang::class, 'stok_id');
    }
}