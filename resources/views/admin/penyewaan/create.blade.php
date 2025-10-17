@extends('layouts.admin')

@section('title', 'Tambah Penyewaan')

@section('content')
  <!-- Error Messages -->
  @if ($errors->any())
    <div class="mb-6 bg-gradient-to-r from-red-50 to-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg shadow-md">
      <div class="flex items-start gap-2">
        <svg class="w-5 h-5 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
          <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
        </svg>
        <div class="flex-1">
          <p class="font-semibold mb-1">Terdapat beberapa kesalahan:</p>
          <ul class="list-disc list-inside space-y-1">
            @foreach ($errors->all() as $e)
              <li class="text-sm">{{ $e }}</li>
            @endforeach
          </ul>
        </div>
      </div>
    </div>
  @endif

  <!-- Form Container -->
  <div class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden">
    <div class="bg-gradient-to-r from-gray-50 to-gray-100 px-6 py-4 border-b border-gray-200">
      <h2 class="text-xl font-semibold text-gray-800">Form Tambah Penyewaan</h2>
    </div>

    <form action="{{ route('admin.penyewaan.store') }}" method="POST" class="p-6">
      @csrf

      <div class="grid md:grid-cols-2 gap-6">
        <!-- Motor Selection -->
        <div class="md:col-span-2">
          <label class="block text-sm font-semibold text-gray-700 mb-2">
            Pilih Motor <span class="text-red-500">*</span>
          </label>
          <select name="motor_id" 
                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors" 
                  required>
            <option value="">-- Pilih Motor yang Tersedia --</option>
            @foreach($motors as $m)
              <option value="{{ $m->motor_id }}" {{ old('motor_id') == $m->motor_id ? 'selected' : '' }}>
                {{ $m->merk }} {{ $m->model }} — {{ $m->no_polisi }}
                @if($m->pemilik) (Pemilik: {{ $m->pemilik->name }}) @endif
              </option>
            @endforeach
          </select>
        </div>

        <!-- Penyewa Selection -->
        <div class="md:col-span-2">
          <label class="block text-sm font-semibold text-gray-700 mb-2">
            Pilih Penyewa <span class="text-red-500">*</span>
          </label>
          <select name="penyewa_id" 
                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors" 
                  required>
            <option value="">-- Pilih Penyewa --</option>
            @foreach($penyewa as $p)
              <option value="{{ $p->id }}" {{ old('penyewa_id') == $p->id ? 'selected' : '' }}>
                {{ $p->name }} — {{ $p->email }}
              </option>
            @endforeach
          </select>
        </div>

        <!-- Tanggal Mulai -->
        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-2">
            Tanggal Mulai <span class="text-red-500">*</span>
          </label>
          <input type="date" 
                 name="tanggal_mulai" 
                 value="{{ old('tanggal_mulai') }}" 
                 class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors" 
                 required>
        </div>

        <!-- Tanggal Selesai -->
        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-2">
            Tanggal Selesai <span class="text-red-500">*</span>
          </label>
          <input type="date" 
                 name="tanggal_selesai" 
                 value="{{ old('tanggal_selesai') }}" 
                 class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors" 
                 required>
        </div>

        <!-- Catatan -->
        <div class="md:col-span-2">
          <label class="block text-sm font-semibold text-gray-700 mb-2">
            Catatan (Opsional)
          </label>
          <textarea name="catatan" 
                    rows="3"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                    placeholder="Tambahkan catatan jika diperlukan...">{{ old('catatan') }}</textarea>
        </div>
      </div>

      <!-- Action Buttons -->
      <div class="flex items-center gap-3 mt-8 pt-6 border-t border-gray-200">
        <button type="submit" 
                class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-green-500 to-green-600 text-white rounded-xl font-semibold shadow-lg hover:from-green-600 hover:to-green-700 transition-all transform hover:scale-105">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
          </svg>
          Simpan Penyewaan
        </button>
        <a href="{{ route('admin.penyewaan.index') }}" 
           class="inline-flex items-center gap-2 px-6 py-3 bg-gray-200 text-gray-700 rounded-xl font-semibold hover:bg-gray-300 transition-all">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
          </svg>
          Batal
        </a>
      </div>
    </form>
  </div>
@endsection