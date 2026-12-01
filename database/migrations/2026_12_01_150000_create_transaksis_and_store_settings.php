<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bisnis_id')->constrained('bisnis')->cascadeOnDelete();
            $table->foreignId('pembeli_id')->constrained('users')->cascadeOnDelete();
            $table->string('kode_transaksi')->unique();
            $table->enum('metode_pembayaran', ['Cash', 'Cashless'])->default('Cash');
            $table->string('detail_pembayaran')->nullable();
            $table->decimal('total_harga', 15, 2)->default(0);
            $table->integer('poin_didapat')->default(0);
            $table->string('status')->default('Lunas');
            $table->timestamps();
        });

        Schema::table('mutasi_barangs', function (Blueprint $table) {
            $table->foreignId('transaksi_id')->nullable()->after('pembeli_id')->constrained('transaksis')->cascadeOnDelete();
            $table->string('metode_pembayaran')->nullable()->after('sumber_tujuan');
        });

        Schema::table('bisnis', function (Blueprint $table) {
            $table->text('info_pembayaran_cashless')->nullable()->after('alamat');
        });
    }

    public function down(): void
    {
        Schema::table('bisnis', function (Blueprint $table) {
            $table->dropColumn('info_pembayaran_cashless');
        });

        Schema::table('mutasi_barangs', function (Blueprint $table) {
            $table->dropConstrainedForeignId('transaksi_id');
            $table->dropColumn('metode_pembayaran');
        });

        Schema::dropIfExists('transaksis');
    }
};
