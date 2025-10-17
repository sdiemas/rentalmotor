<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tarif extends Model
{
    protected $table = 'tarif';           // tabel singular
    protected $primaryKey = 'tarif_id';   // PK khusus

    protected $fillable = [
        'motor_id', 'tarif_harian', 'tarif_mingguan', 'tarif_bulanan',
    ];

    public function motor()
    {
        return $this->belongsTo(Motor::class, 'motor_id', 'motor_id');
    }
}
