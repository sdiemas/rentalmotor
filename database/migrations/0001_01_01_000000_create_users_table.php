<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100); // Nama lengkap
            $table->string('no_telepon', 20); // Nomor telepon
            $table->string('email', 150)->unique(); // Email unik
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password'); // Hash password
            $table->enum('role', ['admin', 'pemilik', 'penyewa'])->default('penyewa'); // Role
            $table->rememberToken(); // Untuk fitur remember me
            $table->timestamps(); // created_at & updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
