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
        Schema::create('penawaran_hargas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('permintaan_id')
                  ->constrained('pengadaans')
                  ->cascadeOnDelete();
            $table->foreignId('vendor_id')
                  ->constrained('vendors')
                  ->cascadeOnDelete();
            $table->date('tgl_penawaran');
            $table->decimal('total_harga', 15, 2);
            $table->enum('status', [
                'Menunggu',
                'Dipilih',
                'Ditolak'
            ])->default('Menunggu');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penawaran_hargas');
    }
};