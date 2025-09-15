<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('notifikasi', function (Blueprint $table) {
            $table->id();
            $table->integer('id_penerima')->nullable();
            $table->enum('jenis_penerima',['admin','relawan','user'])->nullable();
            $table->string('judul')->nullable();
            $table->text('pesan')->nullable();
            $table->enum('tipe_notifikasi',['informasi','peringatan','transaksi'])->nullable();
            $table->boolean('status_baca')->nullable();
            $table->dateTime('tanggal_dibuat')->nullable();
            $table->dateTime('tanggal_dibaca')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifikasi');
    }
};
