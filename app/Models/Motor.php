<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Motor extends Model
{
    use HasFactory;

    protected $table      = 'motors';
    protected $primaryKey = 'motor_id';
    public $incrementing  = true;
    protected $keyType    = 'int';

    protected $fillable = [
        'users_id',
        'merk',
        'model',
        'cc',
        'tahun',
        'warna',
        'no_polisi',
        'status',     // enum: tersedia, booking, disewa, perawatan
        'foto',
        'verified',   // bool
    ];

    protected $casts = [
        'verified' => 'boolean',
    ];

    public function pemilik()
    {
        return $this->belongsTo(\App\Models\User::class,'users_id','id');
    }

    public function tarif()
    {
        return $this->hasOne(Tarif::class, 'motor_id', 'motor_id');
    }

    // Relasi ke Penyewaan
    public function penyewaan()
    {
        return $this->hasMany(Penyewaan::class, 'motor_id', 'motor_id');
    }
}
