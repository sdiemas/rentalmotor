@extends('layouts.admin')

@section('title', 'Tambah Motor')

@section('content')
  <form action="{{ route('admin.motors.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
    @csrf
    <div>
      <label class="block text-sm">Pemilik</label>
      <select name="users_id" class="w-full border rounded p-2" required>
        <option value="">-- Pilih Pemilik --</option>
        @foreach ($pemilik as $p)
          <option value="{{ $p->id }}">{{ $p->name }}</option>
        @endforeach
      </select>
    </div>
    <div>
      <label class="block text-sm">Merk</label>
      <input type="text" name="merk" class="w-full border rounded p-2" required>
    </div>
    <div>
      <label class="block text-sm">Model</label>
      <input type="text" name="model" class="w-full border rounded p-2" required>
    </div>
    <div>
      <label class="block text-sm">CC</label>
      <input type="number" name="cc" class="w-full border rounded p-2" required>
    </div>
    <div>
      <label class="block text-sm">Tahun</label>
      <input type="number" name="tahun" class="w-full border rounded p-2" required>
    </div>
    <div>
      <label class="block text-sm">Warna</label>
      <input type="text" name="warna" class="w-full border rounded p-2" required>
    </div>
    <div>
      <label class="block text-sm">No Polisi</label>
      <input type="text" name="no_polisi" class="w-full border rounded p-2" required>
    </div>
    <div>
      <label class="block text-sm">Status</label>
      <select name="status" class="w-full border rounded p-2">
        <option value="tersedia">Tersedia</option>
        <option value="disewa">Disewa</option>
        <option value="perawatan">Perawatan</option>
        <option value="booking">Booking</option>
      </select>
    </div>
    <div>
      <label class="block text-sm">Foto</label>
      <input type="file" name="foto" class="w-full border rounded p-2">
    </div>
    <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded">Simpan</button>
  </form>
@endsection
