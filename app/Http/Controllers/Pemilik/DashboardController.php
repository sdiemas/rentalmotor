<?php

namespace App\Http\Controllers\Pemilik;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Motor;
use App\Models\Penyewaan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $ownerId = Auth::id();

        // Saldo total (hasil bagi) yang sudah PAID untuk motor milik pemilik
        $saldo = (float) Pembayaran::where('status','paid')
            ->forOwner($ownerId)
            ->sum(DB::raw('COALESCE(pemilik_share,0)'));

        // Pembayaran terakhir (10)
        $pembayaranTerbaru = Pembayaran::with(['penyewaan.motor','penyewaan.penyewa'])
            ->forOwner($ownerId)
            ->latest('pembayaran_id')
            ->take(10)->get();

        // Ringkasan cepat
        $totalMotor        = Motor::where('users_id',$ownerId)->count();
        $motorAktif        = Motor::where('users_id',$ownerId)->whereIn('status',['disewa','booking'])->count();
        $totalPenyewaan    = Penyewaan::whereHas('motor', fn($q)=>$q->where('users_id',$ownerId))->count();

        // Rekap per-bulan (12 bulan) untuk chart kecil kalau mau dipakai
        $rekapBulanan = Pembayaran::select(
                DB::raw("DATE_FORMAT(COALESCE(paid_at, created_at), '%Y-%m') AS ym"),
                DB::raw("SUM(COALESCE(pemilik_share,0)) AS total_share")
            )
            ->where('status','paid')
            ->forOwner($ownerId)
            ->groupBy('ym')
            ->orderBy('ym')
            ->get();

        $labels = [];
        $values = [];
        $cursor = now()->subMonths(11)->startOfMonth();
        for ($i=0; $i<12; $i++) {
            $key = $cursor->format('Y-m');
            $labels[] = $cursor->format('M y');
            $values[] = (float) ($rekapBulanan->firstWhere('ym',$key)->total_share ?? 0);
            $cursor->addMonth();
        }

        return view('pemilik.dashboard', compact(
            'saldo','pembayaranTerbaru',
            'totalMotor','motorAktif','totalPenyewaan',
            'labels','values'
        ));
    }
}
