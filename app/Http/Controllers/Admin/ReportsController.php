<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Motor;
use App\Models\Penyewaan;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf; // <— untuk export PDF

class ReportsController extends Controller
{
    public function index(Request $request)
    {
        // ringkasan cepat
        $totalMotorTerdaftar = Motor::count();
        $totalMotorDisewa    = Motor::whereIn('status', ['disewa','booking'])->count();
        $totalPenyewaan      = Penyewaan::count();

        // saldo hasil bagi (dari pembayaran PAID)
        $adminSaldo   = (float) Pembayaran::where('status','paid')->sum(DB::raw('COALESCE(admin_share,0)'));
        $pemilikSaldo = (float) Pembayaran::where('status','paid')->sum(DB::raw('COALESCE(pemilik_share,0)'));

        // list motor terdaftar & disewa
        $motorsTerdaftar = Motor::latest('motor_id')->take(10)->get();
        $motorsDisewa    = Motor::whereIn('status',['disewa','booking'])->latest('motor_id')->take(10)->get();

        // data chart penyewaan 12 bulan terakhir (jumlah booking+berjalan+selesai per bulan)
        $chart = Penyewaan::select(
                    DB::raw("DATE_FORMAT(tanggal_mulai, '%Y-%m') AS ym"),
                    DB::raw("COUNT(*) AS total")
                )
                ->where('tanggal_mulai', '>=', now()->subMonths(11)->startOfMonth()->toDateString())
                ->groupBy('ym')
                ->orderBy('ym')
                ->get();

        $labels = [];
        $values = [];
        // isi label kosong utk bulan yang tidak ada data
        $cursor = now()->subMonths(11)->startOfMonth();
        for ($i = 0; $i < 12; $i++) {
            $key = $cursor->format('Y-m');
            $labels[] = $cursor->format('M Y');
            $values[] = (int) ($chart->firstWhere('ym', $key)->total ?? 0);
            $cursor->addMonth();
        }

        return view('admin.reports.index', compact(
            'totalMotorTerdaftar','totalMotorDisewa','totalPenyewaan',
            'adminSaldo','pemilikSaldo','motorsTerdaftar','motorsDisewa',
            'labels','values'
        ));
    }

    public function chartPenyewaan()
    {
        // endpoint JSON (opsional)
        $data = Penyewaan::select(
                    DB::raw("DATE_FORMAT(tanggal_mulai, '%Y-%m') AS ym"),
                    DB::raw("COUNT(*) AS total")
                )
                ->where('tanggal_mulai', '>=', now()->subMonths(11)->startOfMonth()->toDateString())
                ->groupBy('ym')
                ->orderBy('ym')
                ->get();

        return response()->json($data);
    }

    // ===== EXPORT CSV SEDERHANA (tanpa package) =====

    public function exportPenyewaan()
    {
        $rows = Penyewaan::with(['penyewa','motor'])->latest()->get();

        $csv  = "ID Sewa,Penyewa,Motor,Tgl Mulai,Tgl Selesai,Durasi,Total,Status\n";
        foreach ($rows as $r) {
            $csv .= implode(",", [
                $r->sewa_id,
                $this->csv($r->penyewa->name ?? '-'),
                $this->csv(($r->motor->merk ?? '-').' '.($r->motor->model ?? '')),
                $r->tanggal_mulai,
                $r->tanggal_selesai,
                $r->lama_hari,
                $r->total_biaya,
                $r->status,
            ])."\n";
        }

        return $this->downloadCsv($csv, 'penyewaan.csv');
    }

    public function exportPembayaran()
    {
        $rows = Pembayaran::with(['penyewaan.penyewa','penyewaan.motor'])->latest()->get();

        $csv  = "ID Bayar,ID Sewa,Penyewa,Motor,Metode,Nominal,Status,Admin Share,Pemilik Share,Paid At\n";
        foreach ($rows as $r) {
            $csv .= implode(",", [
                $r->pembayaran_id,
                $r->sewa_id,
                $this->csv(optional($r->penyewaan->penyewa)->name),
                $this->csv(optional($r->penyewaan->motor)->merk.' '.optional($r->penyewaan->motor)->model),
                $r->method,
                $r->amount,
                $r->status,
                (float)$r->admin_share,
                (float)$r->pemilik_share,
                $r->paid_at,
            ])."\n";
        }

        return $this->downloadCsv($csv, 'pembayaran.csv');
    }

    public function exportPendapatan()
    {
        // rekap sederhana per bulan dari pembayaran paid
        $rows = Pembayaran::select(
                    DB::raw("DATE_FORMAT(paid_at, '%Y-%m') AS ym"),
                    DB::raw("SUM(COALESCE(admin_share,0)) AS admin_total"),
                    DB::raw("SUM(COALESCE(pemilik_share,0)) AS pemilik_total")
                )
                ->where('status','paid')
                ->groupBy('ym')
                ->orderBy('ym')
                ->get();

        $csv  = "Periode (YYYY-MM),Admin (30%),Pemilik (70%)\n";
        foreach ($rows as $r) {
            $csv .= "{$r->ym},{$r->admin_total},{$r->pemilik_total}\n";
        }

        return $this->downloadCsv($csv, 'pendapatan.csv');
    }

    // =================== BARU: Riwayat Bagi Hasil (Admin) ===================

    public function bagiHasil()
    {
        $rows = Pembayaran::with(['penyewaan.motor.pemilik'])
            ->where('status','paid')
            ->latest()
            ->get();

        return view('admin.reports.bagi_hasil', compact('rows'));
    }

    public function exportBagiHasilCsv()
    {
        $rows = Pembayaran::with(['penyewaan.motor.pemilik'])
            ->where('status','paid')->latest()->get();

        $filename = 'bagi-hasil-'.date('Ymd_His').'.csv';

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function () use ($rows) {
            $out = fopen('php://output', 'w');
            // BOM untuk Excel Windows
            fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF));

            fputcsv($out, ['ID','Motor','Pemilik','Total Pembayaran','Admin Share (30%)','Pemilik Share (70%)','Tanggal Dibayar']);

            foreach ($rows as $r) {
                fputcsv($out, [
                    $r->pembayaran_id,
                    optional($r->penyewaan->motor)->merk.' '.optional($r->penyewaan->motor)->model,
                    optional(optional($r->penyewaan->motor)->pemilik)->name,
                    (int) $r->amount,
                    (int) $r->admin_share,
                    (int) $r->pemilik_share,
                    optional($r->paid_at)?->format('Y-m-d H:i'),
                ]);
            }
            fclose($out);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportBagiHasilPdf()
    {
        $rows = Pembayaran::with(['penyewaan.motor.pemilik'])
            ->where('status','paid')->latest()->get();

        $pdf = Pdf::loadView('admin.reports.bagi_hasil_pdf', [
            'rows'         => $rows,
            'generated_at' => now(),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('bagi-hasil-'.date('Ymd_His').'.pdf');
    }

    // =================== Helpers ===================

    private function csv($value)
    {
        $v = str_replace('"','""', (string) $value);
        return "\"{$v}\"";
    }

    private function downloadCsv(string $csv, string $filename)
    {
        return Response::make($csv, 200, [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }
}
