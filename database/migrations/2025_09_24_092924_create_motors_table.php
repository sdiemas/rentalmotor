<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('motors', function (Blueprint $table) {
            $table->id('motor_id'); // Primary Key
            $table->foreignId('users_id')->constrained('users')->onDelete('cascade'); // FK ke pemilik
            $table->string('merk', 100);
            $table->string('model', 100);
            $table->integer('cc');
            $table->year('tahun');
            $table->string('warna', 50);
            $table->string('no_polisi', 20)->unique();
            $table->enum('status', ['disewa', 'perawatan', 'tersedia'])->default('tersedia');
            $table->decimal('tarif_harian', 12, 2);
            $table->decimal('tarif_mingguan', 12, 2);
            $table->decimal('tarif_bulanan', 12, 2);
            $table->string('foto')->nullable(); // path foto
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('motors');
    }
};
