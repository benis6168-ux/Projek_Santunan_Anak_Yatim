<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('laporan_donasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_admin')->nullable()->constrained('tabel_admin')->onDelete('no action');
            $table->foreignId('id_relawan')->nullable()->constrained('tabel_relawan')->onDelete('no action');
            $table->decimal('total_donasi',15,2)->nullable();
            $table->integer('jumlah_anak')->nullable();
            $table->integer('jumlah_penyalur')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporan_donasi');
    }
};
