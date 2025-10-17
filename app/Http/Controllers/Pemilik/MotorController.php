<?php

namespace App\Http\Controllers\Pemilik;

use App\Http\Controllers\Controller;
use App\Models\Motor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class MotorController extends Controller
{
    public function index()
    {
        $motors = Motor::where('users_id', Auth::id())
            ->latest('motor_id')->get();

        return view('pemilik.motors.index', compact('motors'));
    }

    public function create()
    {
        return view('pemilik.motors.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'merk'      => ['required','string','max:100'],
            'model'     => ['required','string','max:100'],
            'cc'        => ['required','integer','min:50'],
            'tahun'     => ['required','integer','digits:4'],
            'warna'     => ['required','string','max:50'],
            'no_polisi' => ['required','string','max:20','unique:motors,no_polisi'],
            'foto'      => ['nullable','image','mimes:jpg,jpeg,png','max:2048'],
        ]);

        $data = array_merge($validated, [
            'users_id' => Auth::id(),
            // Motor baru default tidak langsung tampil, tunggu verifikasi admin
            'status'   => 'perawatan', // aman agar tidak bisa disewa dulu
            'verified' => false,
        ]);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('motors', 'public');
        }

        Motor::create($data);

        return redirect()->route('pemilik.motors.index')
            ->with('success', 'Motor berhasil diajukan. Menunggu verifikasi admin.');
    }

    public function edit(Motor $motor)
    {
        // Pastikan ini motor milik pemilik
        if ($motor->users_id !== Auth::id()) abort(403);

        return view('pemilik.motors.edit', compact('motor'));
    }

    public function update(Request $request, Motor $motor)
    {
        if ($motor->users_id !== Auth::id()) abort(403);
        if (in_array($motor->status, ['disewa','booking'], true)) {
            return back()->with('error','Motor sedang aktif disewa/booking, tidak bisa diedit.');
        }

        $validated = $request->validate([
            'merk'      => ['required','string','max:100'],
            'model'     => ['required','string','max:100'],
            'cc'        => ['required','integer','min:50'],
            'tahun'     => ['required','integer','digits:4'],
            'warna'     => ['required','string','max:50'],
            'no_polisi' => ['required','string','max:20', Rule::unique('motors','no_polisi')->ignore($motor->motor_id,'motor_id')],
            'foto'      => ['nullable','image','mimes:jpg,jpeg,png','max:2048'],
        ]);

        $data = $validated;

        if ($request->hasFile('foto')) {
            if ($motor->foto) Storage::disk('public')->delete($motor->foto);
            $data['foto'] = $request->file('foto')->store('motors','public');
        }

        // Set ulang ke belum diverifikasi agar admin review lagi
        $data['verified'] = false;
        // Jangan ubah status ke tersedia; biarkan admin yang verifikasi
        if ($motor->status === 'tersedia') {
            $data['status'] = 'perawatan';
        }

        $motor->update($data);

        return redirect()->route('pemilik.motors.index')
            ->with('success','Perubahan disimpan. Menunggu verifikasi admin.');
    }

    public function destroy(Motor $motor)
    {
        if ($motor->users_id !== Auth::id()) abort(403);
        if (in_array($motor->status, ['disewa','booking'], true)) {
            return back()->with('error','Motor sedang aktif disewa/booking, tidak bisa dihapus.');
        }

        if ($motor->foto) Storage::disk('public')->delete($motor->foto);
        $motor->delete();

        return redirect()->route('pemilik.motors.index')->with('success','Motor dihapus.');
    }

    public function verify(\App\Models\Motor $motor)
{
    // Set diverifikasi & pastikan siap disewa kecuali ada alasan perawatan
    $motor->verified = true;
    if ($motor->status !== 'perawatan' && $motor->status !== 'disewa' && $motor->status !== 'booking') {
        $motor->status = 'tersedia';
    } else {
        // Kalau saat ini perawatan, biarkan perawatan tapi verified = true
        // Admin bisa ubah status di edit motor kalau mau langsung dibuka
    }
    $motor->save();

    return back()->with('success','Motor diverifikasi.');
}

public function reject(\App\Models\Motor $motor)
{
    // Ditolak: tetap tidak verified; pastikan tidak tampil untuk sewa
    $motor->verified = false;
    if (!in_array($motor->status, ['disewa','booking'], true)) {
        $motor->status = 'perawatan';
    }
    $motor->save();

    return back()->with('success','Pengajuan motor ditandai ditolak/perlu revisi.');
}

}
