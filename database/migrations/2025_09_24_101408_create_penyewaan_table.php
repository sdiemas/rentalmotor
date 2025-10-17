<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('penyewaan', function (Blueprint $table) {
            $table->id('sewa_id');
            $table->unsignedBigInteger('motor_id');     // FK -> motors.motor_id
            $table->unsignedBigInteger('penyewa_id');   // FK -> users.id (role: penyewa)

            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->unsignedInteger('lama_hari');
            $table->decimal('harga_harian', 12, 2);     // snapshot dr tarif saat itu
            $table->decimal('total_biaya', 12, 2);

            $table->enum('status', ['booking','berjalan','selesai','batal'])->default('berjalan');
            $table->string('catatan', 255)->nullable();

            $table->timestamps();

            $table->foreign('motor_id')->references('motor_id')->on('motors')->onDelete('cascade');
            $table->foreign('penyewa_id')->references('id')->on('users')->onDelete('restrict');

            // Optional: cegah overlap sewa aktif pada motor yg sama (booking/berjalan)
            // Index bantu pencarian
            $table->index(['motor_id', 'tanggal_mulai', 'tanggal_selesai']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penyewaan');
    }
};
