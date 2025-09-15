<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('upload_artikel', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_admin')->nullable()->constrained('tabel_admin')->onDelete('no action');
            $table->enum('jenis',['umum','urgensi'])->nullable();
            $table->dateTime('tanggal')->nullable();
            $table->string('foto',255)->nullable();
            $table->text('deskripsi')->nullable();
            $table->text('judul')->nullable();
            $table->decimal('dana_terkumpul',20,6)->nullable();
            $table->decimal('target_dana',20,6)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('upload_artikel');
    }
};
