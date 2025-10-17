<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id('pembayaran_id');
            $table->unsignedBigInteger('sewa_id'); // FK -> penyewaan.sewa_id
            $table->enum('method', ['cash','bank_transfer','qris','cod'])->default('cash');
            $table->string('channel', 50)->nullable();
            $table->decimal('amount', 14, 2);
            $table->enum('status', ['pending','waiting_verification','paid','failed','refunded'])->default('pending');
            $table->string('reference', 100)->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->string('proof')->nullable(); // path bukti transfer
            $table->string('notes', 255)->nullable();
            $table->timestamps();

            $table->foreign('sewa_id')->references('sewa_id')->on('penyewaan')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
