<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends \Illuminate\Database\Migrations\Migration {
    public function up(): void
    {
        // Tambahkan 'booking' ke enum
        DB::statement("
            ALTER TABLE motors 
            MODIFY COLUMN status ENUM('tersedia','booking','disewa','perawatan') 
            NOT NULL DEFAULT 'tersedia'
        ");
    }

    public function down(): void
    {
        // Balikkan tanpa 'booking' (hati-hati bila ada data 'booking' saat rollback)
        DB::statement("
            ALTER TABLE motors 
            MODIFY COLUMN status ENUM('tersedia','disewa','perawatan') 
            NOT NULL DEFAULT 'tersedia'
        ");
    }
};
