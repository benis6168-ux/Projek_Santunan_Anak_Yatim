<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DataAnak extends Model
{
    use HasFactory;

    protected $table = 'data_anak';
    protected $fillable = [
        'id_admin','id_relawan','nama_lengkap','tempat_tanggallahir','jenis_kelamin',
        'alamat','asal_sekolah','nama_pendamping','no_pendamping','nama_wali',
        'alamat_wali','foto_kk','surat_kematian','status','nama_pengaju','no_pengaju','no_rekening'
    ];

    public function admin()
    {
        return $this->belongsTo(TabelAdmin::class,'id_admin');
    }

    public function relawan()
    {
        return $this->belongsTo(TabelRelawan::class,'id_relawan');
    }
}
