<?php

namespace App\Http\Controllers\Penyewa;

use App\Http\Controllers\Controller;
use App\Models\Penyewaan;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        // Ringkasan
        $countAktif = Penyewaan::where('penyewa_id', $userId)
            ->whereIn('status', ['booking','waiting_payment','berjalan'])
            ->count();

        $countRiwayat = Penyewaan::where('penyewa_id', $userId)
            ->whereIn('status', ['selesai','ditolak','batal'])
            ->count();

        // Riwayat terbaru (5 terakhir) untuk panel "Ringkasan / Riwayat"
        $riwayatTerbaru = Penyewaan::with('motor')
            ->where('penyewa_id', $userId)
            ->whereIn('status', ['selesai','ditolak','batal'])
            ->latest('sewa_id')
            ->limit(5)
            ->get();

        // Penyewaan aktif (opsional ditampilkan di dashboard juga)
        $aktifTerbaru = Penyewaan::with('motor')
            ->where('penyewa_id', $userId)
            ->whereIn('status', ['booking','waiting_payment','berjalan'])
            ->latest('sewa_id')
            ->limit(5)
            ->get();

        return view('penyewa.dashboard', compact(
            'countAktif','countRiwayat','riwayatTerbaru','aktifTerbaru'
        ));
    }
}
