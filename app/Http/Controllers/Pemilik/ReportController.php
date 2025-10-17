<?php

namespace App\Http\Controllers\Pemilik;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\BagiHasilPemilikExport;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function bagiHasil(Request $request)
    {
        $pemilikId = Auth::id();

        // (opsional) filter tanggal
        $from = $request->query('from');
        $to   = $request->query('to');

        $riwayat = Pembayaran::with(['penyewaan.motor'])
            ->where('pemilik_share', '>', 0)
            ->whereHas('penyewaan.motor', function ($q) use ($pemilikId) {
                $q->where('users_id', $pemilikId);
            })
            ->when($from, fn($q) => $q->whereDate('created_at', '>=', $from))
            ->when($to,   fn($q) => $q->whereDate('created_at', '<=', $to))
            ->latest()
            ->get();

        $totalPemilik = (int) $riwayat->sum('pemilik_share');
        $totalAdmin   = (int) $riwayat->sum('admin_share');
        $grandTotal   = (int) $riwayat->sum('amount');

        return view('pemilik.reports.bagi-hasil', compact(
            'riwayat', 'totalPemilik', 'totalAdmin', 'grandTotal', 'from', 'to'
        ));
    }

    public function exportExcel(Request $request)
    {
        $pemilikId = Auth::id();
        $from = $request->query('from');
        $to   = $request->query('to');

        return Excel::download(
            new BagiHasilPemilikExport($pemilikId, $from, $to),
            'riwayat-bagi-hasil-'.now()->format('Ymd_His').'.xlsx'
        );
    }

    public function exportPdf(Request $request)
    {
        $pemilikId = Auth::id();
        $from = $request->query('from');
        $to   = $request->query('to');

        $riwayat = Pembayaran::with(['penyewaan.motor'])
            ->where('pemilik_share', '>', 0)
            ->whereHas('penyewaan.motor', function ($q) use ($pemilikId) {
                $q->where('users_id', $pemilikId);
            })
            ->when($from, fn($q) => $q->whereDate('created_at', '>=', $from))
            ->when($to,   fn($q) => $q->whereDate('created_at', '<=', $to))
            ->latest()
            ->get();

        $totalPemilik = (int) $riwayat->sum('pemilik_share');
        $totalAdmin   = (int) $riwayat->sum('admin_share');
        $grandTotal   = (int) $riwayat->sum('amount');

        $pdf = Pdf::loadView('pemilik.reports.bagi-hasil-pdf', [
            'riwayat'      => $riwayat,
            'totalPemilik' => $totalPemilik,
            'totalAdmin'   => $totalAdmin,
            'grandTotal'   => $grandTotal,
            'from'         => $from,
            'to'           => $to,
        ])->setPaper('a4', 'portrait');

        return $pdf->download('riwayat-bagi-hasil-'.now()->format('Ymd_His').'.pdf');
    }
}
