<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tarif;
use App\Models\Motor;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TarifController extends Controller
{
    public function index()
    {
        $tarifs = Tarif::with(['motor.pemilik'])->latest()->get();
        return view('admin.tarif.index', compact('tarifs'));
    }

    public function create()
    {
        // hanya tampilkan motor yang belum punya tarif (unik per motor)
        $motorSudah = Tarif::pluck('motor_id')->all();
        $motors = Motor::with('pemilik')
            ->when(count($motorSudah) > 0, fn($q) => $q->whereNotIn('motor_id', $motorSudah))
            ->get();

        return view('admin.tarif.create', compact('motors'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'motor_id'       => ['required', Rule::exists('motors','motor_id'), Rule::unique('tarif','motor_id')],
            'tarif_harian'   => ['required','numeric','min:0'],
            'tarif_mingguan' => ['required','numeric','min:0'],
            'tarif_bulanan'  => ['required','numeric','min:0'],
        ]);

        Tarif::create($validated);
        return redirect()->route('admin.tarif.index')->with('success','Tarif berhasil ditambahkan.');
    }

    public function edit(Tarif $tarif)
    {
        // motor tidak diubah saat edit (biar FK unik konsisten)
        return view('admin.tarif.edit', compact('tarif'));
    }

    public function update(Request $request, Tarif $tarif)
    {
        $validated = $request->validate([
            'tarif_harian'   => ['required','numeric','min:0'],
            'tarif_mingguan' => ['required','numeric','min:0'],
            'tarif_bulanan'  => ['required','numeric','min:0'],
        ]);

        $tarif->update($validated);
        return redirect()->route('admin.tarif.index')->with('success','Tarif berhasil diperbarui.');
    }

    public function destroy(Tarif $tarif)
    {
        $tarif->delete();
        return redirect()->route('admin.tarif.index')->with('success','Tarif berhasil dihapus.');
    }
}
