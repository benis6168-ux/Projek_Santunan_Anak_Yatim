<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UploadArtikel extends Model
{
    use HasFactory;

    protected $table = 'upload_artikel';
    protected $primaryKey = 'id';
    protected $fillable = [
        'id_admin',
        'jenis',
        'tanggal',
        'foto',
        'judul',
        'deskripsi',
        'dana_terkumpul',
        'target_dana'
    ];

    public function admin()
    {
        return $this->belongsTo(TabelAdmin::class, 'id_admin');
    }

    public function komentar()
    {
        return $this->hasMany(KomentarArtikel::class, 'id_artikel');
    }
}
