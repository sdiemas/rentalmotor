@extends('layouts.pemilik')
@section('title','Tambah Motor')

@section('content')
  @if ($errors->any())
    <div class="mb-4 bg-red-50 text-red-700 p-3 rounded text-sm">
      <ul class="list-disc list-inside">
        @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
      </ul>
    </div>
  @endif

  <form action="{{ route('pemilik.motors.store') }}" method="POST" enctype="multipart/form-data" class="grid md:grid-cols-2 gap-4 bg-white p-4 rounded shadow">
    @csrf
    <div>
      <label class="block text-sm font-medium">Merk</label>
      <input type="text" name="merk" class="w-full border rounded p-2" value="{{ old('merk') }}" required>
    </div>
    <div>
      <label class="block text-sm font-medium">Model</label>
      <input type="text" name="model" class="w-full border rounded p-2" value="{{ old('model') }}" required>
    </div>
    <div>
      <label class="block text-sm font-medium">CC</label>
      <input type="number" name="cc" class="w-full border rounded p-2" value="{{ old('cc') }}" required>
    </div>
    <div>
      <label class="block text-sm font-medium">Tahun</label>
      <input type="number" name="tahun" class="w-full border rounded p-2" value="{{ old('tahun') }}" required>
    </div>
    <div>
      <label class="block text-sm font-medium">Warna</label>
      <input type="text" name="warna" class="w-full border rounded p-2" value="{{ old('warna') }}" required>
    </div>
    <div>
      <label class="block text-sm font-medium">No Polisi</label>
      <input type="text" name="no_polisi" class="w-full border rounded p-2" value="{{ old('no_polisi') }}" required>
    </div>
    <div class="md:col-span-2">
      <label class="block text-sm font-medium">Foto</label>
      <input type="file" name="foto" class="w-full border rounded p-2">
      <p class="text-xs text-gray-500 mt-1">JPG/PNG maks 2 MB. Setelah kirim, motor menunggu verifikasi admin.</p>
    </div>
    <div class="md:col-span-2">
      <button class="px-4 py-2 bg-green-600 text-white rounded">Simpan</button>
      <a href="{{ route('pemilik.motors.index') }}" class="px-4 py-2 bg-gray-200 rounded">Batal</a>
    </div>
  </form>
@endsection
