@extends('layouts.pemilik')
@section('title','Edit Motor')

@section('content')
  @if ($errors->any())
    <div class="mb-4 bg-red-50 text-red-700 p-3 rounded text-sm">
      <ul class="list-disc list-inside">
        @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
      </ul>
    </div>
  @endif

  <form action="{{ route('pemilik.motors.update', $motor->motor_id) }}" method="POST" enctype="multipart/form-data" class="grid md:grid-cols-2 gap-4 bg-white p-4 rounded shadow">
    @csrf @method('PUT')

    <div>
      <label class="block text-sm font-medium">Merk</label>
      <input type="text" name="merk" class="w-full border rounded p-2" value="{{ old('merk', $motor->merk) }}" required>
    </div>
    <div>
      <label class="block text-sm font-medium">Model</label>
      <input type="text" name="model" class="w-full border rounded p-2" value="{{ old('model', $motor->model) }}" required>
    </div>
    <div>
      <label class="block text-sm font-medium">CC</label>
      <input type="number" name="cc" class="w-full border rounded p-2" value="{{ old('cc', $motor->cc) }}" required>
    </div>
    <div>
      <label class="block text-sm font-medium">Tahun</label>
      <input type="number" name="tahun" class="w-full border rounded p-2" value="{{ old('tahun', $motor->tahun) }}" required>
    </div>
    <div>
      <label class="block text-sm font-medium">Warna</label>
      <input type="text" name="warna" class="w-full border rounded p-2" value="{{ old('warna', $motor->warna) }}" required>
    </div>
    <div>
      <label class="block text-sm font-medium">No Polisi</label>
      <input type="text" name="no_polisi" class="w-full border rounded p-2" value="{{ old('no_polisi', $motor->no_polisi) }}" required>
    </div>

    <div class="md:col-span-2">
      <label class="block text-sm font-medium">Foto</label>
      <input type="file" name="foto" class="w-full border rounded p-2">
      @if($motor->foto)
        <div class="mt-2">
          <span class="text-xs text-gray-600">Foto saat ini:</span>
          <img src="{{ asset('storage/'.$motor->foto) }}" class="h-20 mt-1 rounded object-cover border">
        </div>
      @endif
      <p class="text-xs text-gray-500 mt-1">Setelah edit, motor akan menunggu verifikasi admin lagi.</p>
    </div>

    <div class="md:col-span-2">
      <button class="px-4 py-2 bg-blue-600 text-white rounded">Simpan Perubahan</button>
      <a href="{{ route('pemilik.motors.index') }}" class="px-4 py-2 bg-gray-200 rounded">Batal</a>
    </div>
  </form>
@endsection
