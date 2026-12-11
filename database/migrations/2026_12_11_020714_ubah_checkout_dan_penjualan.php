<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('checkout', function (Blueprint $table) {
            $table->dropColumn(['nama_pelanggan', 'total_harga', 'status']);
            $table->date('tanggal_checkout')->nullable();
            $table->text('catatan')->nullable();
        });

        Schema::table('penjualan', function (Blueprint $table) {
            $table->dropColumn('metode_pembayaran');
            $table->text('catatan')->nullable();
        });
    }

    public function down(): void
    {
        //
    }
};