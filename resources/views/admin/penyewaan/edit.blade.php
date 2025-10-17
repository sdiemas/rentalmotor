@extends('layouts.admin')

@section('title', 'Edit Penyewaan')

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
      <h2 class="text-xl font-semibold text-gray-800">Form Edit Penyewaan #{{ $s->sewa_id }}</h2>
    </div>

    <form action="{{ route('admin.penyewaan.update', $s->sewa_id) }}" method="POST" class="p-6">
      @csrf 
      @method('PUT')

      <div class="grid md:grid-cols-2 gap-6">
        <!-- Motor (Read Only) -->
        <div class="md:col-span-2">
          <label class="block text-sm font-semibold text-gray-700 mb-2">
            Motor
          </label>
          <div class="w-full px-4 py-3 bg-gray-50 border border-gray-300 rounded-lg text-gray-600">
            {{ $s->motor->merk ?? '-' }} {{ $s->motor->model ?? '' }} — {{ $s->motor->no_polisi ?? '' }}
          </div>
          <p class="mt-1 text-xs text-gray-500">Data motor tidak dapat diubah</p>
        </div>

        <!-- Penyewa (Read Only) -->
        <div class="md:col-span-2">
          <label class="block text-sm font-semibold text-gray-700 mb-2">
            Penyewa
          </label>
          <div class="w-full px-4 py-3 bg-gray-50 border border-gray-300 rounded-lg text-gray-600">
            {{ $s->penyewa->name ?? '-' }} ({{ $s->penyewa->email ?? '' }})
          </div>
          <p class="mt-1 text-xs text-gray-500">Data penyewa tidak dapat diubah</p>
        </div>

        <!-- Tanggal Mulai -->
        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-2">
            Tanggal Mulai <span class="text-red-500">*</span>
          </label>
          <input type="date" 
                 name="tanggal_mulai" 
                 value="{{ old('tanggal_mulai', $s->tanggal_mulai->format('Y-m-d')) }}" 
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
                 value="{{ old('tanggal_selesai', $s->tanggal_selesai->format('Y-m-d')) }}" 
                 class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors" 
                 required>
        </div>

        <!-- Status -->
        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-2">
            Status <span class="text-red-500">*</span>
          </label>
          <select name="status" 
                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors" 
                  required>
            @foreach (['booking','berjalan','selesai','batal'] as $st)
              <option value="{{ $st }}" {{ old('status',$s->status)===$st ? 'selected' : '' }}>
                {{ ucfirst($st) }}
              </option>
            @endforeach
          </select>
        </div>

        <!-- Catatan -->
        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-2">
            Catatan (Opsional)
          </label>
          <input type="text" 
                 name="catatan" 
                 value="{{ old('catatan',$s->catatan) }}" 
                 class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                 placeholder="Tambahkan catatan jika diperlukan...">
        </div>

        <!-- Total Biaya (Info) -->
        <div class="md:col-span-2">
          <label class="block text-sm font-semibold text-gray-700 mb-2">
            Total Biaya
          </label>
          <div class="w-full px-4 py-3 bg-blue-50 border border-blue-200 rounded-lg text-blue-900 font-semibold">
            Rp {{ number_format($s->total_biaya, 0, ',', '.') }}
          </div>
          <p class="mt-1 text-xs text-gray-500">Total biaya akan dihitung ulang jika tanggal diubah</p>
        </div>
      </div>

      <!-- Action Buttons -->
      <div class="flex items-center gap-3 mt-8 pt-6 border-t border-gray-200">
        <button type="submit" 
                class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-xl font-semibold shadow-lg hover:from-blue-600 hover:to-blue-700 transition-all transform hover:scale-105">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
          </svg>
          Update Penyewaan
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