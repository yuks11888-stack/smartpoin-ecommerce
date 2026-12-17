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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_pesanan')->unique();

            // Informasi Pengiriman
            $table->string('nama_depan');
            $table->string('nama_belakang');
            $table->string('nama_perusahaan')->nullable();
            $table->string('negara');
            $table->text('alamat_lengkap');
            $table->string('kode_pos')->nullable();
            $table->string('kota');
            $table->string('email');
            $table->string('nomor_telepon');

            // Pembuatan Akun
            $table->boolean('buat_akun')->default(false);

            // Informasi Pesanan
            $table->decimal('subtotal', 12, 2);
            $table->decimal('total', 12, 2);

            // Informasi Pembayaran
            $table->string('metode_pembayaran');
            $table->string('status_pembayaran')->default('Pending');

            // Status Pesanan
            $table->string('status_pesanan')->default('Pending');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
        
    }
};
