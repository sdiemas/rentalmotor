<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // MOTORS: users_id -> users(id)
        Schema::table('motors', function (Blueprint $table) {
            // drop FK lama jika ada
            try { $table->dropForeign(['users_id']); } catch (\Throwable $e) {}
            $table->foreign('users_id')
                ->references('id')->on('users')
                ->onDelete('cascade'); // jika user dihapus -> motor ikut hapus
        });

        // PENYEWAAN: motor_id -> motors(motor_id), penyewa_id -> users(id)
        Schema::table('penyewaan', function (Blueprint $table) {
            try { $table->dropForeign(['motor_id']); } catch (\Throwable $e) {}
            try { $table->dropForeign(['penyewa_id']); } catch (\Throwable $e) {}

            $table->foreign('motor_id')
                ->references('motor_id')->on('motors')
                ->onDelete('cascade'); // hapus motor -> penyewaan ikut hapus

            $table->foreign('penyewa_id')
                ->references('id')->on('users')
                ->onDelete('cascade'); // hapus user penyewa -> penyewaan ikut hapus
        });

        // PEMBAYARAN: sewa_id -> penyewaan(sewa_id)
        Schema::table('pembayaran', function (Blueprint $table) {
            try { $table->dropForeign(['sewa_id']); } catch (\Throwable $e) {}
            $table->foreign('sewa_id')
                ->references('sewa_id')->on('penyewaan')
                ->onDelete('cascade'); // hapus sewa -> pembayaran ikut hapus
        });

        // TARIF: motor_id -> motors(motor_id)
        Schema::table('tarif', function (Blueprint $table) {
            try { $table->dropForeign(['motor_id']); } catch (\Throwable $e) {}
            $table->foreign('motor_id')
                ->references('motor_id')->on('motors')
                ->onDelete('cascade'); // hapus motor -> tarif ikut hapus
        });
    }

    public function down(): void
    {
        // optional: bisa dikosongkan atau kembalikan FK ke restrict
    }
};
