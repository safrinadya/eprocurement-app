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
        Schema::create('vendors', function (Blueprint $table) {
    $table->id();

    $table->foreignId('user_id')
          ->constrained('users')
          ->cascadeOnDelete();

    // Data Perusahaan
    $table->string('vendor_name');
    $table->text('address');
    $table->string('npwp')->unique();
    $table->string('phone');
    $table->string('company_email')->nullable();

    // Dokumen
    $table->string('ktp_file')->nullable();
    $table->string('npwp_file')->nullable();
    $table->string('nib_file')->nullable();
    $table->string('akta_file')->nullable();

    // Status Verifikasi
    $table->enum('status', [
        'menunggu',
        'terverifikasi',
        'dikembalikan',
        'ditolak'
    ])->default('menunggu');

    // Catatan dari admin
    $table->text('catatan')->nullable();

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vendors');
    }
};