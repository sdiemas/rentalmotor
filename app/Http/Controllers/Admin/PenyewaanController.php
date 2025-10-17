<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Penyewaan;

class PenyewaanController extends Controller
{
    public function index()
    {
        $list = Penyewaan::with(['motor','penyewa'])->latest()->get();
        return view('admin.penyewaan.index', compact('list'));
    }

    public function verifikasi(Penyewaan $penyewaan)
    {
        if ($penyewaan->status !== 'booking') {
            return back()->with('error','Hanya booking yang bisa diverifikasi.');
        }
        $penyewaan->update(['status' => 'waiting_payment']); // → tunggu pembayaran
        return back()->with('success','Pemesanan diverifikasi → menunggu pembayaran penyewa.');
    }

    public function tolak(Penyewaan $penyewaan)
    {
        if ($penyewaan->status !== 'booking') {
            return back()->with('error','Hanya booking yang bisa ditolak.');
        }
        $penyewaan->update(['status' => 'ditolak']);
        if ($penyewaan->motor) $penyewaan->motor->update(['status' => 'tersedia']);
        return back()->with('success','Pemesanan ditolak.');
    }

    public function selesaiManual(Penyewaan $penyewaan)
    {
        if (! in_array($penyewaan->status, ['berjalan','waiting_payment','booking'], true)) {
            return back()->with('error','Status ini tidak bisa dipaksa selesai.');
        }
        $penyewaan->update(['status' => 'selesai']);
        if ($penyewaan->motor) $penyewaan->motor->update(['status' => 'tersedia']);
        return back()->with('success','Penyewaan diselesaikan manual.');
    }
}
