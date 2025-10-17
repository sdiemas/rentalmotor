<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('tarif', function (Blueprint $table) {
            $table->id('tarif_id');
            $table->unsignedBigInteger('motor_id'); // FK ke motors.motor_id
            $table->decimal('tarif_harian', 12, 2);
            $table->decimal('tarif_mingguan', 12, 2);
            $table->decimal('tarif_bulanan', 12, 2);
            $table->timestamps();

            $table->foreign('motor_id')->references('motor_id')->on('motors')->onDelete('cascade');
            $table->unique('motor_id'); // satu tarif per motor
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tarif');
    }
};
