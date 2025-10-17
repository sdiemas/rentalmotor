@extends('layouts.admin')

@section('title','Edit Tarif Motor')

@section('content')
  @if ($errors->any())
    <div class="mb-4 bg-red-50 text-red-700 p-3 rounded text-sm">
      <ul class="list-disc list-inside">
        @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
      </ul>
    </div>
  @endif

  <form action="{{ route('admin.tarif.update', $tarif->tarif_id) }}" method="POST"
        class="grid md:grid-cols-2 gap-4 bg-white p-4 rounded shadow">
    @csrf @method('PUT')

    <div class="md:col-span-2">
      <label class="block text-sm font-medium">Motor</label>
      <input type="text"
             value="{{ $tarif->motor->merk ?? '-' }} {{ $tarif->motor->model ?? '' }} — {{ $tarif->motor->no_polisi ?? '' }}"
             class="w-full border rounded p-2 bg-gray-50" disabled>
    </div>

    <div>
      <label class="block text-sm font-medium">Tarif Harian</label>
      <input type="number" step="0.01" name="tarif_harian" value="{{ old('tarif_harian',$tarif->tarif_harian) }}" class="w-full border rounded p-2" required>
    </div>

    <div>
      <label class="block text-sm font-medium">Tarif Mingguan</label>
      <input type="number" step="0.01" name="tarif_mingguan" value="{{ old('tarif_mingguan',$tarif->tarif_mingguan) }}" class="w-full border rounded p-2" required>
    </div>

    <div>
      <label class="block text-sm font-medium">Tarif Bulanan</label>
      <input type="number" step="0.01" name="tarif_bulanan" value="{{ old('tarif_bulanan',$tarif->tarif_bulanan) }}" class="w-full border rounded p-2" required>
    </div>

    <div class="md:col-span-2 flex gap-2">
      <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Update</button>
      <a href="{{ route('admin.tarif.index') }}" class="px-4 py-2 bg-gray-200 rounded">Batal</a>
    </div>
  </form>
@endsection
