<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dokumentasi extends Model
{
    use HasFactory;

    protected $table = 'dokumentasi';
    protected $fillable = ['id_user','id_admin','id_relawan','tanggal','tempat','nominal','upload_foto','keterangan'];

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
