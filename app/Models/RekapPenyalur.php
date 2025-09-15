<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RekapPenyalur extends Model
{
    use HasFactory;

    protected $table = 'rekap_penyalur';
    protected $fillable = ['id_admin','id_relawan','id_user','tanggal','nama_anak','donasi_masuk','donasi_keluar','nama_penyalur','no_rekening','bukti_tasaruf','status'];

    public function admin()
    {
        return $this->belongsTo(TabelAdmin::class,'id_admin');
    }

    public function relawan()
    {
        return $this->belongsTo(TabelRelawan::class,'id_relawan');
    }

    public function user()
    {
        return $this->belongsTo(TabelUser::class,'id_user');
    }
}
