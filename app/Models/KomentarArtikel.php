<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KomentarArtikel extends Model
{
    use HasFactory;

    protected $table = 'komentar_artikel';
    protected $fillable = ['id_artikel','id_user','tanggal','text'];

    public function user()
    {
        return $this->belongsTo(TabelUser::class,'id_user');
    }

    public function artikel()
    {
        return $this->belongsTo(UploadArtikel::class,'id_artikel');
    }
}
