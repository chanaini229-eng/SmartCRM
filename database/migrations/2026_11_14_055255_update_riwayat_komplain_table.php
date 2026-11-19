<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('riwayat_komplain', function (Blueprint $table) {
            $table->foreignId('komplain_id')
                ->constrained('komplain')
                ->cascadeOnDelete();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('status_sebelumnya')->nullable();

            $table->string('status_baru');

            $table->text('catatan')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('riwayat_komplain', function (Blueprint $table) {
            $table->dropConstrainedForeignId('user_id');
            $table->dropConstrainedForeignId('komplain_id');

            $table->dropColumn([
                'status_sebelumnya',
                'status_baru',
                'catatan',
            ]);
        });
    }
};
