<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengajuanAnak extends Model
{
    use HasFactory;

    protected $table = 'pengajuan_anak';
    protected $fillable = [
        'id_user','nama_anak','status','tempat_tanggallahir','jenis_kelamin','alamat',
        'nama_pendamping','no_pendamping','asal_sekolah','nama_wali','alamat_wali',
        'foto_kk','surat_kematian','nama_pengaju','no_pengaju'
    ];

    public function user()
    {
        return $this->belongsTo(TabelUser::class,'id_user');
    }
}
