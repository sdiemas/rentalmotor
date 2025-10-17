<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        $users = User::latest()->get();
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => ['required','string','max:100'],
            'email'       => ['required','email','max:255','unique:users,email'],
            'no_telepon'  => ['required','string','max:20'],
            'role'        => ['required','in:admin,penyewa,pemilik'],
            'password'    => ['required','string','min:6'],
        ]);

        User::create([
            'name'       => $validated['name'],
            'email'      => $validated['email'],
            'no_telepon' => $validated['no_telepon'],
            'role'       => $validated['role'],
            'password'   => Hash::make($validated['password']),
        ]);

        return redirect()->route('admin.users.index')->with('success','User berhasil ditambahkan');
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name'        => ['required','string','max:100'],
            'email'       => ['required','email','max:255', Rule::unique('users','email')->ignore($user->id)],
            'no_telepon'  => ['required','string','max:20'],
            'role'        => ['required','in:admin,penyewa,pemilik'],
            'password'    => ['nullable','string','min:6'],
        ]);

        $data = [
            'name'       => $validated['name'],
            'email'      => $validated['email'],
            'no_telepon' => $validated['no_telepon'],
            'role'       => $validated['role'],
        ];

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);

        return redirect()->route('admin.users.index')->with('success','User berhasil diperbarui');
    }

    public function destroy(User $user)
    {
        // Jika user punya relasi, bisa dihapus manual dulu di sini
        $user->delete();
        return redirect()->route('admin.users.index')->with('success','User berhasil dihapus');
    }
}
