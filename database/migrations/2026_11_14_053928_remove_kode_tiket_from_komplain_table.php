<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('komplain', 'kode_tiket')) {
            Schema::table('komplain', function (Blueprint $table) {
                $table->dropUnique(['kode_tiket']);
                $table->dropColumn('kode_tiket');
            });
        }
    }

    public function down(): void
    {
        // Tidak perlu mengembalikan kode tiket.
    }
};
