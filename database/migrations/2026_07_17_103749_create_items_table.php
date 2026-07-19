<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->string('kode_item')->unique();
            $table->string('nama_item');
            $table->enum('jenis_item', ['barang', 'jasa'])->default('barang');
            $table->string('kategori');
            $table->string('satuan');

            // Hanya relevan untuk tipe "barang"
            $table->unsignedInteger('stok')->nullable();

// Hanya relevan untuk tipe "jasa"
            $table->decimal('estimasi_harga', 15, 2)->nullable();

            // Dipakai kedua tipe, tapi makna berbeda:
            // - barang: diturunkan otomatis dari stok (tidak dipakai langsung)
            // - jasa  : status eksplisit Aktif/Nonaktif
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
