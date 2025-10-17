<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penyewaan extends Model
{
    protected $table = 'penyewaan';
    protected $primaryKey = 'sewa_id';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'motor_id','penyewa_id','tanggal_mulai','tanggal_selesai',
        'lama_hari','harga_harian','total_biaya','status','catatan',
    ];

    protected $casts = [
        'tanggal_mulai'   => 'date',
        'tanggal_selesai' => 'date',
    ];

    // Relasi
    public function motor()   { return $this->belongsTo(\App\Models\Motor::class, 'motor_id','motor_id'); }
    public function penyewa() { return $this->belongsTo(\App\Models\User::class,  'penyewa_id','id'); }
    public function pembayaran() { return $this->hasMany(\App\Models\Pembayaran::class, 'sewa_id','sewa_id'); }
}
