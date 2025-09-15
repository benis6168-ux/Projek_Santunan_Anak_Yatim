<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Tymon\JWTAuth\Contracts\JWTSubject;

class TabelAdmin extends Authenticatable implements JWTSubject
{
    use HasFactory;

    protected $table = 'tabel_admin';
    protected $fillable = ['username','email','password','status','foto_profil','terakhir_login'];

    protected $hidden = ['password'];
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [];
    }
    public function dataAnak()
    {
        return $this->hasMany(DataAnak::class,'id');
    }
    public function dokumentasi()
    {
        return $this->hasMany(Dokumentasi::class,'id');
    }

    public function laporanDonasi()
    {
        return $this->hasMany(LaporanDonasi::class,'id');
    }

    public function rekapPenyalur()
    {
        return $this->hasMany(RekapPenyalur::class,'id');
    }

    public function uploadArtikel()
    {
        return $this->hasMany(UploadArtikel::class,'id');
    }
}
