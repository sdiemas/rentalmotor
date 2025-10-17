@extends('layouts.admin')

@section('title', 'Tambah User')

@section('content')
  <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-4">
    @csrf
    <input type="text" name="name" placeholder="Nama" class="w-full border rounded p-2">
    <input type="text" name="no_telepon" placeholder="No Telepon" class="w-full border rounded p-2">
    <input type="email" name="email" placeholder="Email" class="w-full border rounded p-2">
    <input type="password" name="password" placeholder="Password" class="w-full border rounded p-2">
    <select name="role" class="w-full border rounded p-2">
      <option value="admin">Admin</option>
      <option value="pemilik">Pemilik</option>
      <option value="penyewa">Penyewa</option>
    </select>
    <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded">Simpan</button>
  </form>
@endsection
