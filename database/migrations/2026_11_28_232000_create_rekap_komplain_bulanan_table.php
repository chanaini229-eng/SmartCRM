<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rekap_komplain_bulanan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bisnis_id')->constrained('bisnis')->cascadeOnDelete();
            $table->integer('tahun');
            $table->tinyInteger('bulan');
            $table->string('status_progres')->default('Belum Dievaluasi');
            $table->text('catatan_progres')->nullable();
            $table->timestamps();

            $table->unique(['bisnis_id', 'tahun', 'bulan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rekap_komplain_bulanan');
    }
};
