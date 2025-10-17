@extends('layouts.admin')

@section('title', 'Edit Motor')

@section('content')
  {{-- Notifikasi error validasi --}}
  @if ($errors->any())
    <div class="mb-4 bg-red-50 text-red-700 p-3 rounded">
      <ul class="list-disc list-inside text-sm">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form action="{{ route('admin.motors.update', $motor->motor_id) }}"
        method="POST" enctype="multipart/form-data"
        class="grid md:grid-cols-2 gap-4 bg-white p-4 rounded shadow">
    @csrf
    @method('PUT')

    <div>
      <label class="block text-sm font-medium">Pemilik</label>
      <select name="users_id" class="w-full border rounded p-2" required>
        @foreach ($pemilik as $p)
          <option value="{{ $p->id }}" {{ $motor->users_id == $p->id ? 'selected' : '' }}>
            {{ $p->name }}
          </option>
        @endforeach
      </select>
    </div>

    <div>
      <label class="block text-sm font-medium">Merk</label>
      <input type="text" name="merk" value="{{ old('merk', $motor->merk) }}"
             class="w-full border rounded p-2" required>
    </div>

    <div>
      <label class="block text-sm font-medium">Model</label>
      <input type="text" name="model" value="{{ old('model', $motor->model) }}"
             class="w-full border rounded p-2" required>
    </div>

    <div>
      <label class="block text-sm font-medium">CC</label>
      <input type="number" name="cc" value="{{ old('cc', $motor->cc) }}"
             class="w-full border rounded p-2" required>
    </div>

    <div>
      <label class="block text-sm font-medium">Tahun</label>
      <input type="number" name="tahun" value="{{ old('tahun', $motor->tahun) }}"
             class="w-full border rounded p-2" required>
    </div>

    <div>
      <label class="block text-sm font-medium">Warna</label>
      <input type="text" name="warna" value="{{ old('warna', $motor->warna) }}"
             class="w-full border rounded p-2" required>
    </div>

    <div>
      <label class="block text-sm font-medium">No Polisi</label>
      <input type="text" name="no_polisi" value="{{ old('no_polisi', $motor->no_polisi) }}"
             class="w-full border rounded p-2" required>
    </div>

    <div>
      <label class="block text-sm font-medium">Status</label>
      <select name="status" class="w-full border rounded p-2" required>
        <option value="tersedia"  {{ old('status', $motor->status) === 'tersedia'  ? 'selected' : '' }}>Tersedia</option>
        <option value="disewa"    {{ old('status', $motor->status) === 'disewa'    ? 'selected' : '' }}>Disewa</option>
        <option value="perawatan" {{ old('status', $motor->status) === 'perawatan' ? 'selected' : '' }}>Perawatan</option>
        <option value="booking"   {{ old('status', $motor->status) === 'booking'   ? 'selected' : '' }}>Booking</option>
      </select>
    </div>

    <div class="md:col-span-2">
      <label class="block text-sm font-medium">Foto</label>
      <input type="file" name="foto" class="w-full border rounded p-2">
      @if($motor->foto)
        <div class="mt-2">
          <span class="text-xs text-gray-600">Foto saat ini:</span>
          <img src="{{ asset('storage/'.$motor->foto) }}" alt="Foto Motor"
               class="h-20 mt-1 rounded object-cover border">
        </div>
      @endif
    </div>

    <div class="md:col-span-2 flex gap-2">
      <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Update</button>
      <a href="{{ route('admin.motors.index') }}" class="px-4 py-2 bg-gray-200 rounded">Batal</a>
    </div>
  </form>
@endsection
