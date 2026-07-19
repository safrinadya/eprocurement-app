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
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('po_id')
                  ->constrained('purchase_orders')
                  ->cascadeOnDelete();
            $table->foreignId('vendor_id')
                  ->constrained('vendors')
                  ->cascadeOnDelete();
            $table->date('tgl_invoice');
            $table->decimal('total_bayar', 15, 2);
            $table->enum('status', [
                'Belum Dibayar',
                'Sudah Dibayar'
            ])->default('Belum Dibayar');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};