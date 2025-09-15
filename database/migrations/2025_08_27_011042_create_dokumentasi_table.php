<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('dokumentasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_user')->nullable()->constrained('tabel_user')->onDelete('no action');
            $table->foreignId('id_admin')->nullable()->constrained('tabel_admin')->onDelete('no action');
            $table->foreignId('id_relawan')->nullable()->constrained('tabel_relawan')->onDelete('no action');
            $table->date('tanggal')->nullable();
            $table->string('tempat',255)->nullable();
            $table->decimal('nominal',20,6)->nullable();
            $table->string('upload_foto',255)->nullable();
            $table->string('keterangan',255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dokumentasi');
    }
};
