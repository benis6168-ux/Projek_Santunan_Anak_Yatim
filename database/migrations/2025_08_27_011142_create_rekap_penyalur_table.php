<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('rekap_penyalur', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_admin')->nullable()->constrained('tabel_admin')->onDelete('no action');
            $table->foreignId('id_relawan')->nullable()->constrained('tabel_relawan')->onDelete('no action');
            $table->foreignId('id_user')->nullable()->constrained('tabel_user')->onDelete('no action');
            $table->date('tanggal')->nullable();
            $table->string('nama_anak',100)->nullable();
            $table->decimal('donasi_masuk',20,6)->nullable();
            $table->decimal('donasi_keluar',20,6)->nullable();
            $table->string('nama_penyalur',100)->nullable();
            $table->string('no_rekening',30)->nullable();
            $table->string('bukti_tasaruf',255)->nullable();
            $table->enum('status',['berhasil','gagal'])->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rekap_penyalur');
    }
};
