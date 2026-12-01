<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['penjual', 'pembeli'])->default('penjual')->after('email');
            $table->string('nomor_wa')->nullable()->after('role');
            $table->integer('poin_loyalitas')->default(0)->after('nomor_wa');
        });

        Schema::table('produks', function (Blueprint $table) {
            $table->string('kategori')->default('Hijab')->after('nama_produk');
            $table->string('warna')->nullable()->after('kategori');
            $table->decimal('harga', 15, 2)->default(0)->after('warna');
            $table->integer('stok')->default(0)->after('harga');
            $table->boolean('best_seller')->default(false)->after('aktif');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'nomor_wa', 'poin_loyalitas']);
        });

        Schema::table('produks', function (Blueprint $table) {
            $table->dropColumn(['kategori', 'warna', 'harga', 'stok', 'best_seller']);
        });
    }
};
