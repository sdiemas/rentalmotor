<?php

namespace App\Http\Controllers\Penyewa;

use App\Http\Controllers\Controller;
use App\Models\Penyewaan;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class PembayaranController extends Controller
{
    /**
     * Form pembayaran untuk 1 penyewaan tertentu.
     * Route: GET /penyewa/penyewaan/{penyewaan}/bayar
     */
    public function create(Penyewaan $penyewaan)
    {
        // hanya pemilik penyewaan yang boleh
        abort_unless($penyewaan->penyewa_id === Auth::id(), 403);

        // hanya bisa bayar jika sudah diverifikasi admin
        if ($penyewaan->status !== 'waiting_payment') {
            return redirect()->route('penyewa.penyewaan.index')
                ->with('error', 'Penyewaan ini belum diverifikasi admin atau sudah tidak bisa dibayar.');
        }

        return view('penyewa.pembayaran.create', compact('penyewaan'));
    }

    /**
     * Simpan pembayaran.
     * Route: POST /penyewa/penyewaan/{penyewaan}/bayar
     */
    public function store(Request $request, Penyewaan $penyewaan)
    {
        abort_unless($penyewaan->penyewa_id === Auth::id(), 403);

        if ($penyewaan->status !== 'waiting_payment') {
            return back()->with('error', 'Status penyewaan tidak valid untuk pembayaran.');
        }

        $validated = $request->validate([
            'method' => ['required','in:qris,cash,cod'],
            'proof'  => ['nullable','file','mimes:jpg,jpeg,png,pdf','max:3072'],
        ]);

        $payData = [
            'sewa_id'   => $penyewaan->sewa_id,
            'method'    => $validated['method'],
            'amount'    => $penyewaan->total_biaya,
            'status'    => 'waiting_verification', // admin yang verifikasi
            'reference' => null,
            'paid_at'   => null,
            'proof'     => null,
            'notes'     => 'Pembayaran oleh penyewa',
        ];

        if ($request->hasFile('proof')) {
            $payData['proof'] = $request->file('proof')->store('pembayaran', 'public');
        }

        Pembayaran::create($payData);

        return redirect()->route('penyewa.penyewaan.index')
            ->with('success', 'Bukti pembayaran dikirim. Menunggu verifikasi admin.');
    }

    /**
     * Preview struk (HTML).
     * Route: GET /penyewa/pembayaran/{pembayaran}/receipt
     */
    public function receipt(Pembayaran $pembayaran)
    {
        abort_unless($pembayaran->penyewaan->penyewa_id === Auth::id(), 403);

        return view('penyewa.pembayaran.receipt', [
            'p'     => $pembayaran,
            'sewa'  => $pembayaran->penyewaan,
            'motor' => optional($pembayaran->penyewaan)->motor,
        ]);
    }

    /**
     * Download struk PDF (hanya jika PAID).
     * Route: GET /penyewa/pembayaran/{pembayaran}/receipt.pdf
     */
    public function receiptPdf(Pembayaran $pembayaran)
    {
        abort_unless($pembayaran->penyewaan->penyewa_id === Auth::id(), 403);

        if ($pembayaran->status !== 'paid') {
            return back()->with('error', 'PDF hanya tersedia jika status pembayaran sudah PAID.');
        }

        $pdf = Pdf::loadView('penyewa.pembayaran.receipt', [
            'p'     => $pembayaran,
            'sewa'  => $pembayaran->penyewaan,
            'motor' => optional($pembayaran->penyewaan)->motor,
            'pdf'   => true, // untuk sembunyikan tombol saat render PDF
        ])->setPaper('a5','portrait');

        return $pdf->download('struk-'.$pembayaran->pembayaran_id.'.pdf');
    }
}
