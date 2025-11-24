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
        Schema::create('pemesanans', function (Blueprint $table) {
            $table->id();
            $table->string('Nama_Pemesanan');
            $table->enum('Jenis_Kelamin', ['Laki-laki', 'Perempuan']);
            $table->string('Nomor_Identitas', 50)->unique();
            $table->string('Tipe_Kamar');
            $table->decimal('Harga', 12, 2);
            $table->date('Tanggal_Pesan');
            $table->integer('Durasi_Menginap');
            $table->boolean('Termasuk_Breakfeast')->default(false);
            $table->decimal('Total_Bayar', 12, 2);
            $table->integer('Discount')->default(0); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pemesanans');
    }
};
