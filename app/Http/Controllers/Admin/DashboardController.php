<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Motor;
use App\Models\Penyewaan;
use App\Models\Pembayaran;

class DashboardController extends Controller
{
    public function index()
    {
        // ====== Ringkasan Motor ======
        $totalMotor     = Motor::count();
        $motorTersedia  = Motor::where('status','tersedia')->count();
        $motorDisewa    = Motor::where('status','disewa')->count();
        $motorBooking   = Motor::where('status','booking')->count();

        // ====== Saldo Bagi Hasil ======
        $saldoAdmin   = (float) Pembayaran::sum('admin_share');    // 30%
        $saldoPemilik = (float) Pembayaran::sum('pemilik_share');  // 70%

        // ====== Grafik Penyewaan per Bulan (tahun berjalan) ======
        $tahun = now()->year;
        $grafik = Penyewaan::selectRaw('MONTH(tanggal_mulai) as bulan, COUNT(*) as total')
            ->whereYear('tanggal_mulai', $tahun)
            ->groupBy('bulan')
            ->pluck('total','bulan'); // [bulan => total]

        // Untuk tabel ringkasan cepat
        $penyewaanTerbaru = Penyewaan::with(['motor','penyewa'])
            ->latest()->limit(10)->get();

        // Daftar motor disewa & daftar motor terdaftar
        $listMotorDisewa = Motor::with('pemilik')->where('status','disewa')->latest()->limit(10)->get();
        $listMotorTerdaftar = Motor::with('pemilik')->latest()->limit(10)->get();

        return view('admin.dashboard', compact(
            'totalMotor','motorTersedia','motorDisewa','motorBooking',
            'saldoAdmin','saldoPemilik','grafik','tahun',
            'penyewaanTerbaru','listMotorDisewa','listMotorTerdaftar'
        ));
    }
}
