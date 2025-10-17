<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('motors', function (Blueprint $table) {
            if (Schema::hasColumn('motors', 'tarif_harian')) {
                $table->dropColumn('tarif_harian');
            }
            if (Schema::hasColumn('motors', 'tarif_mingguan')) {
                $table->dropColumn('tarif_mingguan');
            }
            if (Schema::hasColumn('motors', 'tarif_bulanan')) {
                $table->dropColumn('tarif_bulanan');
            }
        });
    }

    public function down(): void
    {
        Schema::table('motors', function (Blueprint $table) {
            // tambahkan kembali jika di-rollback (nullable supaya tak ganggu alur baru)
            if (!Schema::hasColumn('motors', 'tarif_harian')) {
                $table->decimal('tarif_harian', 12, 2)->nullable()->after('status');
            }
            if (!Schema::hasColumn('motors', 'tarif_mingguan')) {
                $table->decimal('tarif_mingguan', 12, 2)->nullable()->after('tarif_harian');
            }
            if (!Schema::hasColumn('motors', 'tarif_bulanan')) {
                $table->decimal('tarif_bulanan', 12, 2)->nullable()->after('tarif_mingguan');
            }
        });
    }
};
