<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Tymon\JWTAuth\Contracts\JWTSubject;

class TabelRelawan extends Authenticatable implements JWTSubject
{
    use HasFactory;

    protected $table = 'tabel_relawan';
    protected $fillable = ['username','email','password','foto_profil'];
    protected $hidden = ['password'];
    protected $primaryKey = 'id';
    public $incrementing = true;
    protected $keyType = 'int';
    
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
}
