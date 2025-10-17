<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Motor;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Response;
use Barryvdh\DomPDF\Facade\Pdf;

class MotorController extends Controller
{
    public function index()
    {
        $motors = Motor::with('pemilik')->latest('motor_id')->get();
        return view('admin.motors.index', compact('motors'));
    }

    public function create()
    {
        $pemilik = User::where('role', 'pemilik')->orderBy('name')->get();
        return view('admin.motors.create', compact('pemilik'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'users_id'  => ['required','exists:users,id'],
            'merk'      => ['required','string','max:100'],
            'model'     => ['required','string','max:100'],
            'cc'        => ['required','integer'],
            'tahun'     => ['required','integer','digits:4'],
            'warna'     => ['required','string','max:50'],
            'no_polisi' => ['required','string','max:20','unique:motors,no_polisi'],
            'status'    => ['required','in:tersedia,disewa,perawatan,booking'],
            'foto'      => ['nullable','image','mimes:jpg,jpeg,png','max:2048'],
        ]);

        // default motor belum diverifikasi
        $validated['verified'] = $request->boolean('verified', false);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('motors', 'public');
        }

        Motor::create($validated);

        return redirect()->route('admin.motors.index')
            ->with('success', 'Motor berhasil ditambahkan.');
    }

    public function edit(Motor $motor)
    {
        $pemilik = User::where('role', 'pemilik')->orderBy('name')->get();
        return view('admin.motors.edit', compact('motor', 'pemilik'));
    }

    public function update(Request $request, Motor $motor)
    {
        $validated = $request->validate([
            'users_id'  => ['required','exists:users,id'],
            'merk'      => ['required','string','max:100'],
            'model'     => ['required','string','max:100'],
            'cc'        => ['required','integer'],
            'tahun'     => ['required','integer','digits:4'],
            'warna'     => ['required','string','max:50'],
            'no_polisi' => [
                'required','string','max:20',
                Rule::unique('motors','no_polisi')->ignore($motor->motor_id, 'motor_id'),
            ],
            'status'    => ['required','in:tersedia,disewa,perawatan,booking'],
            'foto'      => ['nullable','image','mimes:jpg,jpeg,png','max:2048'],
        ]);

        if ($request->hasFile('foto')) {
            if (!empty($motor->foto)) {
                Storage::disk('public')->delete($motor->foto);
            }
            $validated['foto'] = $request->file('foto')->store('motors', 'public');
        }

        $motor->update($validated);

        return redirect()->route('admin.motors.index')
            ->with('success', 'Motor berhasil diperbarui.');
    }

    public function destroy(Motor $motor)
    {
        if (!empty($motor->foto)) {
            Storage::disk('public')->delete($motor->foto);
        }
        $motor->delete();

        return redirect()->route('admin.motors.index')
            ->with('success', 'Motor berhasil dihapus.');
    }

    /** Verifikasi motor */
    public function verify(Motor $motor)
    {
        $motor->verified = true;
        if (!in_array($motor->status, ['disewa','booking','perawatan'], true)) {
            $motor->status = 'tersedia';
        }
        $motor->save();

        return redirect()->route('admin.motors.index')
            ->with('success', 'Motor berhasil diverifikasi.');
    }

    /** Tolak motor */
    public function reject(Motor $motor)
    {
        $motor->verified = false;
        if (!in_array($motor->status, ['disewa','booking'], true)) {
            $motor->status = 'perawatan';
        }
        $motor->save();

        return redirect()->route('admin.motors.index')
            ->with('success', 'Motor ditolak/ditandai revisi.');
    }

    // ================== EXPORT ==================

    /** Export CSV */
    public function exportCsv()
    {
        $rows = Motor::with('pemilik')->orderBy('motor_id','desc')->get();

        $filename = 'motors-'.date('Ymd_His').'.csv';
        $headers  = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function () use ($rows) {
            $out = fopen('php://output', 'w');
            fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF)); // BOM biar Excel rapi
            fputcsv($out, ['ID','Merk','Model','No Polisi','Pemilik','Status','Verified','Dibuat']);
            foreach ($rows as $m) {
                fputcsv($out, [
                    $m->motor_id,
                    $m->merk,
                    $m->model,
                    $m->no_polisi,
                    optional($m->pemilik)->name,
                    $m->status,
                    $m->verified ? 'Ya' : 'Tidak',
                    optional($m->created_at)?->format('Y-m-d H:i'),
                ]);
            }
            fclose($out);
        };

        return response()->stream($callback, 200, $headers);
    }

    /** Export PDF */
    public function exportPdf()
    {
        $rows = Motor::with('pemilik')->orderBy('motor_id','desc')->get();

        $pdf = Pdf::loadView('admin.motors.export_pdf', [
            'rows'         => $rows,
            'generated_at' => now(),
        ])->setPaper('a4','landscape');

        return $pdf->download('motors-'.date('Ymd_His').'.pdf');
    }
}
