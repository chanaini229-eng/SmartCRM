<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('komplain', function (Blueprint $table) {
            $table->foreignId('bisnis_id')
                ->constrained('bisnis')
                ->cascadeOnDelete();

            $table->foreignId('produk_id')
                ->nullable()
                ->constrained('produks')
                ->nullOnDelete();

            $table->string('nama_pelanggan')->default('Anonim');

            $table->enum('jenis_komentar', [
                'Kritik',
                'Keluhan',
                'Saran',
            ]);

            $table->text('isi_komplain');

            $table->enum('status', [
                'Baru',
                'Diproses',
                'Menunggu Informasi',
                'Selesai',
            ])->default('Baru');

            $table->string('token_hash', 64)->unique();

            $table->index(['bisnis_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::table('komplain', function (Blueprint $table) {
            $table->dropIndex(['bisnis_id', 'status']);
            $table->dropUnique(['token_hash']);
            $table->dropConstrainedForeignId('produk_id');
            $table->dropConstrainedForeignId('bisnis_id');

            $table->dropColumn([
                'nama_pelanggan',
                'jenis_komentar',
                'isi_komplain',
                'status',
                'token_hash',
            ]);
        });
    }
};
