@extends('layouts.admin')

@section('title', 'Edit User')

@section('content')
  <form action="{{ route('admin.users.update',$user->id) }}" method="POST" class="space-y-4">
    @csrf @method('PUT')
    <input type="text" name="name" value="{{ $user->name }}" class="w-full border rounded p-2">
    <input type="text" name="no_telepon" value="{{ $user->no_telepon }}" class="w-full border rounded p-2">
    <input type="email" name="email" value="{{ $user->email }}" class="w-full border rounded p-2">
    <input type="password" name="password" placeholder="Isi jika mau ganti password" class="w-full border rounded p-2">
    <select name="role" class="w-full border rounded p-2">
      <option value="admin" {{ $user->role=='admin'?'selected':'' }}>Admin</option>
      <option value="pemilik" {{ $user->role=='pemilik'?'selected':'' }}>Pemilik</option>
      <option value="penyewa" {{ $user->role=='penyewa'?'selected':'' }}>Penyewa</option>
    </select>
    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Update</button>
  </form>
@endsection
