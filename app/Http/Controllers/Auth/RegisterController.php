<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class RegisterController extends Controller
{
    // Tampilkan form
    public function create()
    {
        // Hanya tampilkan 2 pilihan role di UI
        $rolesForUi = ['penyewa', 'pemilik'];

        return view('auth.register', compact('rolesForUi'));
    }

    // Simpan user baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'       => ['required', 'string', 'max:100'],
            'no_telepon' => ['required', 'string', 'max:20'],
            'email'      => ['required', 'email', 'max:150', 'unique:users,email'],
            // Role yang boleh dari form hanya dua ini (admin ditolak)
            'role'       => ['required', Rule::in(['penyewa', 'pemilik'])],
            'password'   => ['required', 'string', 'min:8'],
        ]);

        $user = User::create([
            'name'       => $validated['name'],
            'no_telepon' => $validated['no_telepon'],
            'email'      => $validated['email'],
            'role'       => $validated['role'], // tetap kompatibel dengan enum 3 nilai di DB
            'password'   => Hash::make($validated['password']),
        ]);

        // (opsional) auto-login:
        // Auth::login($user);

        return redirect()->route('login')
            ->with('status', 'Registrasi berhasil. Silakan login.');
    }
}
