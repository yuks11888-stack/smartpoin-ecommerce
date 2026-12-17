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
        Schema::table('products', function (Blueprint $table) {
            // pilihan dipisah koma, contoh: "Hitam, Putih, Biru"
            $table->string('warna')->nullable()->after('sku');
            // contoh: "8GB/128GB, 12GB/256GB"
            $table->string('varian')->nullable()->after('warna');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['warna', 'varian']);
        });
    }
};
