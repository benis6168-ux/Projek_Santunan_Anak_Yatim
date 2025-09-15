<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pengajuan_anak', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_user')->nullable()->constrained('tabel_user')->onDelete('no action');
            $table->string('nama_anak',100)->nullable();
            $table->enum('status',['anak_yatim','anak_piatu'])->nullable();
            $table->string('tempat_tanggallahir',100)->nullable();
            $table->enum('jenis_kelamin',['laki-laki','perempuan'])->nullable();
            $table->text('alamat')->nullable();
            $table->string('nama_pendamping',100)->nullable();
            $table->string('no_pendamping',15)->nullable();
            $table->string('asal_sekolah',255)->nullable();
            $table->string('nama_wali',100)->nullable();
            $table->text('alamat_wali')->nullable();
            $table->string('foto_kk',255)->nullable();
            $table->string('surat_kematian',255)->nullable();
            $table->string('nama_pengaju',100)->nullable();
            $table->string('no_pengaju',15)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengajuan_anak');
    }
};
