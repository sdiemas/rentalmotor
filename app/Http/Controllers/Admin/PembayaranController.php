<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Penyewaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Barryvdh\DomPDF\Facade\Pdf;

class PembayaranController extends Controller
{
    public function index()
    {
        $pembayaran = Pembayaran::with(['penyewaan.motor','penyewaan.penyewa'])
            ->latest()->get();

        return view('admin.pembayaran.index', compact('pembayaran'));
    }

    public function create()
    {
        // tampilkan daftar penyewaan yang masuk akal untuk dibikinkan pembayaran:
        // setelah diverifikasi (waiting_payment) atau sedang berjalan (berjalan)
        $sewa = Penyewaan::with(['motor','penyewa'])
            ->whereIn('status', ['waiting_payment','berjalan'])
            ->latest()
            ->get();

        return view('admin.pembayaran.create', compact('sewa'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'sewa_id'   => ['required', Rule::exists('penyewaan','sewa_id')],
            'method'    => ['required', Rule::in(['qris','cash','cod'])],
            'channel'   => ['nullable','string','max:50'],
            'amount'    => ['required','numeric','min:0.01'],
            'status'    => ['required', Rule::in(['pending','waiting_verification','paid','failed','refunded'])],
            'reference' => ['nullable','string','max:100'],
            'proof'     => ['nullable','file','mimes:jpg,jpeg,png,pdf','max:3072'],
            'notes'     => ['nullable','string','max:255'],
        ]);

        if ($request->hasFile('proof')) {
            $validated['proof'] = $request->file('proof')->store('pembayaran', 'public');
        }

        if ($validated['status'] === 'paid') {
            $validated['paid_at'] = now();
        }

        Pembayaran::create($validated);

        return redirect()->route('admin.pembayaran.index')->with('success', 'Pembayaran berhasil ditambahkan.');
    }

    public function edit(Pembayaran $pembayaran)
    {
        return view('admin.pembayaran.edit', compact('pembayaran'));
    }

    public function update(Request $request, Pembayaran $pembayaran)
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['pending','waiting_verification','paid','failed','refunded'])],
            'notes'  => ['nullable','string','max:255'],
        ]);

        if ($validated['status'] === 'paid' && !$pembayaran->paid_at) {
            $validated['paid_at'] = now();
        }

        $pembayaran->update($validated);

        return redirect()->route('admin.pembayaran.index')->with('success', 'Pembayaran berhasil diperbarui.');
    }

    public function destroy(Pembayaran $pembayaran)
    {
        if ($pembayaran->proof) {
            Storage::disk('public')->delete($pembayaran->proof);
        }
        $pembayaran->delete();

        return redirect()->route('admin.pembayaran.index')->with('success', 'Pembayaran berhasil dihapus.');
    }

    // ===== Aksi verifikasi / tolak (opsional, jika kamu pakai) =====

    public function verifikasi(Pembayaran $pembayaran)
    {
        if (!in_array($pembayaran->status, ['waiting_verification','pending'], true)) {
            return back()->with('error','Status pembayaran tidak valid untuk diverifikasi.');
        }

        $amount       = (float) $pembayaran->amount;
        $adminShare   = round($amount * 0.30, 2);
        $pemilikShare = round($amount * 0.70, 2);

        $pembayaran->update([
            'status'        => 'paid',
            'paid_at'       => now(),
            'admin_share'   => $adminShare,
            'pemilik_share' => $pemilikShare,
        ]);

        // Jika penyewaannya masih menunggu pembayaran, lanjut ke berjalan
        $sewa = $pembayaran->penyewaan;
        if ($sewa && $sewa->status === 'waiting_payment') {
            $sewa->update(['status' => 'berjalan']);
        }

        return back()->with('success','Pembayaran diverifikasi & dibukukan.');
    }

    public function tolak(Pembayaran $pembayaran)
    {
        if ($pembayaran->status === 'paid') {
            return back()->with('error','Tidak bisa menolak pembayaran yang sudah PAID.');
        }

        $pembayaran->update([
            'status'        => 'failed',
            'admin_share'   => 0,
            'pemilik_share' => 0,
        ]);

        return back()->with('success','Pembayaran ditolak.');
    }

    // ===== Struk (opsional, jika dipakai) =====

    public function receipt(Pembayaran $pembayaran)
    {
        $pembayaran->load(['penyewaan.motor','penyewaan.penyewa']);
        return view('penyewa.pembayaran.receipt', [
            'p'     => $pembayaran,
            'sewa'  => $pembayaran->penyewaan,
            'motor' => optional($pembayaran->penyewaan)->motor,
        ]);
    }

    public function receiptPdf(Pembayaran $pembayaran)
    {
        if ($pembayaran->status !== 'paid') {
            return back()->with('error','PDF hanya untuk pembayaran berstatus PAID.');
        }

        $pembayaran->load(['penyewaan.motor','penyewaan.penyewa']);

        $pdf = Pdf::loadView('penyewa.pembayaran.receipt', [
            'p'     => $pembayaran,
            'sewa'  => $pembayaran->penyewaan,
            'motor' => optional($pembayaran->penyewaan)->motor,
            'pdf'   => true,
        ])->setPaper('a5','portrait');

        return $pdf->download('struk-'.$pembayaran->pembayaran_id.'.pdf');
    }
}
