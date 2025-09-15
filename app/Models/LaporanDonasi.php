<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LaporanDonasi extends Model
{
    use HasFactory;

    protected $table = 'laporan_donasi';
    protected $fillable = ['id_admin','id_relawan','total_donasi','jumlah_anak','jumlah_penyalur'];

    public function admin()
    {
        return $this->belongsTo(TabelAdmin::class,'id_admin');
    }

    public function relawan()
    {
        return $this->belongsTo(TabelRelawan::class,'id_relawan');
    }
}
