<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TbDonasi extends Model
{
    use HasFactory;

    protected $table = 'tb_donasi';
    protected $fillable = ['id_user','nama_donasi','tanggal','nominal','metode','jenis_donasi','status','pesan'];

    public function user()
    {
        return $this->belongsTo(TabelUser::class,'id_user');
    }
}
