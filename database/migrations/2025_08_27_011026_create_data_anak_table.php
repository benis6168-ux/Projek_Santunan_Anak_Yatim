<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('data_anak', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_admin')->nullable()->constrained('tabel_admin')->onDelete('no action');
            $table->foreignId('id_relawan')->nullable()->constrained('tabel_relawan')->onDelete('no action');
            $table->string('nama_lengkap',100)->nullable();
            $table->string('tempat_tanggallahir',100)->nullable();
            $table->enum('jenis_kelamin',['laki-laki','perempuan'])->nullable();
            $table->text('alamat')->nullable();
            $table->string('asal_sekolah',255)->nullable();
            $table->string('nama_pendamping',100)->nullable();
            $table->string('no_pendamping',15)->nullable();
            $table->string('nama_wali',100)->nullable();
            $table->text('alamat_wali')->nullable();
            $table->string('foto_kk',255)->nullable();
            $table->string('surat_kematian',255)->nullable();
            $table->enum('status',['Aktif','Tidak Aktif'])->nullable();
            $table->enum('keterangan',['Yatim','Piatu'])->nullable();
            $table->string('nama_pengaju',100)->nullable();
            $table->string('no_pengaju',15)->nullable();
            $table->string('no_rekening',20)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('data_anak');
    }
};
