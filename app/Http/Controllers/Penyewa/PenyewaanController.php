<?php

namespace App\Http\Controllers\Penyewa;

use App\Http\Controllers\Controller;
use App\Models\Penyewaan;
use App\Models\Motor;
use App\Models\Tarif;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class PenyewaanController extends Controller
{
    // ====== LIST AKTIF ======
    public function index()
    {
        $sewa = Penyewaan::with(['motor'])
            ->where('penyewa_id', Auth::id())
            ->whereIn('status', ['booking','waiting_payment','berjalan','aktif']) // aktif/berjalan sesuai skema kamu
            ->latest()
            ->get();

        return view('penyewa.penyewaan.index', compact('sewa'));
    }

    // ====== RIWAYAT ======
    public function history()
    {
        $riwayat = Penyewaan::with(['motor'])
            ->where('penyewa_id', Auth::id())
            ->whereIn('status', ['selesai','ditolak','batal','dibatalkan'])
            ->latest()
            ->get();

        return view('penyewa.penyewaan.history', compact('riwayat'));
    }

    // ====== FORM BOOKING ======
    public function create(Request $request)
    {
        $motors = Motor::with('tarif')
            ->where('status','tersedia')
            ->orderBy('merk')
            ->get();

        $selectedMotorId = (int) $request->query('motor_id');

        return view('penyewa.penyewaan.create', compact('motors','selectedMotorId'));
    }

    // ====== SIMPAN BOOKING ======
    public function store(Request $request)
    {
        $validated = $request->validate([
            'motor_id'      => ['required','exists:motors,motor_id'],
            'tanggal_mulai' => ['required','date'],
            'durasi_hari'   => ['required','integer','min:1'],
        ]);

        $motor = Motor::where('motor_id',$validated['motor_id'])
            ->where('status','tersedia')->first();

        if (!$motor) {
            return back()->withErrors(['motor_id' => 'Motor tidak tersedia.'])->withInput();
        }

        $mulai   = Carbon::parse($validated['tanggal_mulai'])->startOfDay();
        $lama    = (int) $validated['durasi_hari'];
        $selesai = (clone $mulai)->addDays($lama - 1);

        $tarif = Tarif::where('motor_id',$motor->motor_id)->first();
        if (!$tarif) {
            return back()->withErrors(['motor_id' => 'Tarif belum diatur.'])->withInput();
        }

        $total = (int) $tarif->tarif_harian * $lama;

        Penyewaan::create([
            'motor_id'        => $motor->motor_id,
            'penyewa_id'      => Auth::id(),
            'tanggal_mulai'   => $mulai->toDateString(),
            'tanggal_selesai' => $selesai->toDateString(),
            'lama_hari'       => $lama,
            'harga_harian'    => (int) $tarif->tarif_harian,
            'total_biaya'     => $total,
            'status'          => 'booking',
        ]);

        $motor->update(['status' => 'booking']);

        return redirect()->route('penyewa.penyewaan.index')->with('success','Pemesanan dibuat. Menunggu verifikasi admin.');
    }

    // ====== BATALKAN SENDIRI (booking/waiting_payment) ======
    public function destroy(Penyewaan $penyewaan)
    {
        if ($penyewaan->penyewa_id !== Auth::id()) abort(403);
        if (!in_array($penyewaan->status, ['booking','waiting_payment'], true)) {
            return back()->with('error','Tidak bisa membatalkan penyewaan ini.');
        }

        if ($penyewaan->motor) {
            $penyewaan->motor->update(['status' => 'tersedia']);
        }

        foreach ($penyewaan->pembayaran as $pay) {
            if ($pay->proof) Storage::disk('public')->delete($pay->proof);
            $pay->delete();
        }

        $penyewaan->delete();

        return redirect()->route('penyewa.penyewaan.index')->with('success','Penyewaan dibatalkan.');
    }

    // ====== EXPORT RIWAYAT -> CSV (Excel) ======
    public function exportHistoryCsv()
    {
        $rows = Penyewaan::with(['motor'])
            ->where('penyewa_id', Auth::id())
            ->whereIn('status', ['selesai','ditolak','batal','dibatalkan'])
            ->orderByDesc('sewa_id')
            ->get();

        $filename = 'riwayat-penyewaan-'.date('Ymd_His').'.csv';

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function () use ($rows) {
            $handle = fopen('php://output', 'w');
            // BOM utk Excel Windows
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));

            // header kolom
            fputcsv($handle, [
                'ID Sewa', 'Motor', 'No Polisi', 'Tanggal Mulai', 'Tanggal Selesai',
                'Durasi (hari)', 'Harga Harian', 'Total Biaya', 'Status'
            ]);

            foreach ($rows as $r) {
                fputcsv($handle, [
                    $r->sewa_id,
                    optional($r->motor)->merk.' '.optional($r->motor)->model,
                    optional($r->motor)->no_polisi,
                    optional($r->tanggal_mulai)?->format('Y-m-d'),
                    optional($r->tanggal_selesai)?->format('Y-m-d'),
                    $r->lama_hari,
                    (int) $r->harga_harian,
                    (int) $r->total_biaya,
                    $r->status,
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    // ====== EXPORT RIWAYAT -> PDF (DomPDF) ======
    public function exportHistoryPdf()
    {
        $riwayat = Penyewaan::with(['motor'])
            ->where('penyewa_id', Auth::id())
            ->whereIn('status', ['selesai','ditolak','batal','dibatalkan'])
            ->orderByDesc('sewa_id')
            ->get();

        $pdf = Pdf::loadView('penyewa.penyewaan.history_pdf', [
            'items'        => $riwayat,
            'user'         => Auth::user(),
            'generated_at' => now(),
        ])->setPaper('a4', 'portrait');

        return $pdf->download('riwayat-penyewaan-'.date('Ymd_His').'.pdf');
    }
}
