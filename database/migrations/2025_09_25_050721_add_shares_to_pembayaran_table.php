<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('pembayaran', function (Blueprint $table) {
            $table->decimal('admin_share', 14, 2)->default(0)->after('amount');
            $table->decimal('pemilik_share', 14, 2)->default(0)->after('admin_share');
        });
    }

    public function down(): void
    {
        Schema::table('pembayaran', function (Blueprint $table) {
            $table->dropColumn(['admin_share','pemilik_share']);
        });
    }
};
