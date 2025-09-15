<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('tb_donasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_user')->nullable()->constrained('tabel_user')->onDelete('no action');
            $table->string('nama_donasi',100)->nullable();
            $table->date('tanggal')->nullable();
            $table->decimal('nominal',12,2)->nullable();
            $table->enum('metode',['Y','N'])->nullable();
            $table->enum('jenis_donasi',['Urgensi','Umum'])->nullable();
            $table->enum('status',['Berhasil','Pending'])->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_donasi');
    }
};
