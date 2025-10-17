<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';
    protected $primaryKey = 'pembayaran_id';

    protected $fillable = [
        'sewa_id','method','channel','amount','status',
        'reference','paid_at','proof','notes',
        'admin_share','pemilik_share',
    ];

    protected $casts = [
        'paid_at' => 'datetime',
        'amount' => 'decimal:2',
        'admin_share' => 'decimal:2',
        'pemilik_share' => 'decimal:2',
    ];

    public function penyewaan()
    {
        return $this->belongsTo(\App\Models\Penyewaan::class, 'sewa_id', 'sewa_id');
    }

    /** Batasi pembayaran yang motornya milik $ownerId */
    public function scopeForOwner($q, int $ownerId)
    {
        return $q->whereHas('penyewaan.motor', function ($qq) use ($ownerId) {
            $qq->where('users_id', $ownerId);
        });
    }
}
