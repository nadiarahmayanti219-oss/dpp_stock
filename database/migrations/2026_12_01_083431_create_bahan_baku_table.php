<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Dijalankan saat: php artisan migrate
     */
    public function up(): void
    {
        Schema::create('bahan_baku', function (Blueprint $table) {
            $table->id();
            $table->string('nama_bahan', 100);
            $table->string('satuan', 20);                       // kg, gram, pcs
            $table->decimal('stok_minimum', 10, 2)->default(0); // batas peringatan stok menipis
            $table->timestamps();
        });
    }

    /**
     * Dijalankan saat: php artisan migrate:rollback
     */
    public function down(): void
    {
        Schema::dropIfExists('bahan_baku');
    }
};