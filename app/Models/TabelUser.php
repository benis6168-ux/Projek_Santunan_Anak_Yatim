<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Tymon\JWTAuth\Contracts\JWTSubject;

class TabelUser extends Authenticatable implements JWTSubject
{
    use HasFactory;

    protected $table = 'tabel_user';
    protected $fillable = ['username','email','password','foto_profil'];
    protected $hidden = ['password'];

    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [];
    }

    public function dokumentasi()
    {
        return $this->hasMany(Dokumentasi::class,'id_user');
    }

    public function komentarArtikel()
    {
        return $this->hasMany(KomentarArtikel::class,'id_user');
    }

    public function pengajuanAnak()
    {
        return $this->hasMany(PengajuanAnak::class,'id_user');
    }

    public function rekapPenyalur()
    {
        return $this->hasMany(RekapPenyalur::class,'id_user');
    }

    public function tbDonasi()
    {
        return $this->hasMany(TbDonasi::class,'id_user');
    }
}
