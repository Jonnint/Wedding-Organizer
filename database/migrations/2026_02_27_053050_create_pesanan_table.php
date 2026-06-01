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
        Schema::create('pesanan', function (Blueprint $table) {
            $table->id('id_pesanan');
            $table->foreignId('id_users')->constrained('users', 'id_users')->onDelete('cascade');
            $table->foreignId('id_paket')->constrained('paket', 'id_paket')->onDelete('cascade');
            $table->date('tanggal_acara');
            $table->string('lokasi_acara');
            $table->text('deskripsi_tambahan')->nullable();
            $table->enum('upacara_adat', ['Ya', 'Tidak'])->default('Tidak');
            $table->integer('jumlah_tamu')->default(0);
            $table->enum('status', ['Pending', 'Menunggu Pembayaran', 'Menunggu Verifikasi', 'Approved', 'Rejected'])->default('Pending');
            $table->decimal('total_harga', 15, 2);
            $table->string('bukti_bayar')->nullable();
            $table->timestamp('tanggal_pemesanan')->useCurrent();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pesanan');
    }
};
