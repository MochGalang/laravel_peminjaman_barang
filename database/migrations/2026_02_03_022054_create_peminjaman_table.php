<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('peminjaman', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('stok_id')->constrained('stok_barang')->cascadeOnDelete();
            $table->integer('jumlah');
            $table->date('tanggal_pinjam');
            $table->enum('status', ['dipinjam', 'dikembalikan'])
                ->default('dipinjam');
            $table->timestamps();
        });

    }

    public function down(): void
    {
        Schema::dropIfExists('peminjaman');
    }
};
