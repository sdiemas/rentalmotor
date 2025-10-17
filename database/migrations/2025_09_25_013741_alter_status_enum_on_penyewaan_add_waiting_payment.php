<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        // Tambahkan semua status yang dipakai aplikasi:
        // booking | waiting_payment | berjalan | selesai | ditolak | batal
        DB::statement("
            ALTER TABLE penyewaan
            MODIFY COLUMN status ENUM(
                'booking','waiting_payment','berjalan','selesai','ditolak','batal'
            ) NOT NULL DEFAULT 'booking'
        ");
    }

    public function down(): void
    {
        // Kembalikan ke versi tanpa waiting_payment (sesuaikan jika perlu)
        DB::statement("
            ALTER TABLE penyewaan
            MODIFY COLUMN status ENUM(
                'booking','berjalan','selesai','ditolak','batal'
            ) NOT NULL DEFAULT 'booking'
        ");
    }
};
