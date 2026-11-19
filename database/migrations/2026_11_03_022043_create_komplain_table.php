<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('komplain', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bisnis_id')->constrained('bisnis')->cascadeOnDelete();
            $table->foreignId('produk_id')->nullable()->constrained('produks')->nullOnDelete();
            $table->string('kode_tiket')->unique();
            $table->string('nama_pelanggan');
            $table->text('isi_komplain');
            $table->text('saran')->nullable();
            $table->enum('status', [
                'Baru',
                'Diproses',
                'Menunggu Informasi',
                'Selesai'
            ])->default('Baru');
            $table->timestamps();

            $table->index(['bisnis_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('komplain');
    }
};
