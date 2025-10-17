<?php

namespace App\Http\Controllers\Penyewa;

use App\Http\Controllers\Controller;
use App\Models\Motor;

class MotorController extends Controller
{
    public function index()
    {
        // hanya motor tersedia; tampilkan juga pemilik & tarif
        $motors = Motor::with(['pemilik','tarif'])
            ->where('status', 'tersedia')
            ->latest()
            ->paginate(12); // pagination biar nyaman

        return view('penyewa.motor.index', compact('motors'));
    }
    
}
