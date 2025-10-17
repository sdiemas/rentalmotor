@extends('layouts.admin')

@section('title', 'Edit Pembayaran')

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
      <h2 class="text-xl font-semibold text-gray-800">Form Edit Pembayaran #{{ $pembayaran->pembayaran_id }}</h2>
    </div>

    <form action="{{ route('admin.pembayaran.update', $pembayaran->pembayaran_id) }}" method="POST" class="p-6">
      @csrf 
      @method('PUT')

      <div class="grid md:grid-cols-2 gap-6">
        <!-- ID Penyewaan (Read Only) -->
        <div class="md:col-span-2">
          <label class="block text-sm font-semibold text-gray-700 mb-2">
            ID Penyewaan
          </label>
          <div class="w-full px-4 py-3 bg-gray-50 border border-gray-300 rounded-lg text-gray-600 font-medium">
            #{{ $pembayaran->sewa_id }}
          </div>
          <p class="mt-1 text-xs text-gray-500">ID penyewaan tidak dapat diubah</p>
        </div>

        <!-- Detail Penyewaan Info -->
        <div class="md:col-span-2">
          <div class="p-4 bg-blue-50 border border-blue-200 rounded-lg">
            <div class="grid md:grid-cols-2 gap-4 text-sm">
              <div>
                <p class="text-gray-600 mb-1">Motor:</p>
                <p class="font-semibold text-gray-900">
                  {{ $pembayaran->penyewaan->motor->merk ?? '-' }} 
                  {{ $pembayaran->penyewaan->motor->model ?? '' }}
                </p>
              </div>
              <div>
                <p class="text-gray-600 mb-1">Penyewa:</p>
                <p class="font-semibold text-gray-900">
                  {{ $pembayaran->penyewaan->penyewa->name ?? '-' }}
                </p>
              </div>
              <div>
                <p class="text-gray-600 mb-1">Total Penyewaan:</p>
                <p class="font-semibold text-gray-900">
                  Rp {{ number_format($pembayaran->penyewaan->total_biaya ?? 0, 0, ',', '.') }}
                </p>
              </div>
              <div>
                <p class="text-gray-600 mb-1">Status Penyewaan:</p>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                  {{ ucfirst($pembayaran->penyewaan->status ?? '-') }}
                </span>
              </div>
            </div>
          </div>
        </div>

        <!-- Metode (Read Only) -->
        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-2">
            Metode Pembayaran
          </label>
          <div class="w-full px-4 py-3 bg-gray-50 border border-gray-300 rounded-lg text-gray-600">
            {{ strtoupper($pembayaran->method) }}
            @if($pembayaran->channel)
              <span class="text-gray-500"> — {{ $pembayaran->channel }}</span>
            @endif
          </div>
          <p class="mt-1 text-xs text-gray-500">Metode pembayaran tidak dapat diubah</p>
        </div>

        <!-- Nominal (Read Only) -->
        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-2">
            Nominal Pembayaran
          </label>
          <div class="w-full px-4 py-3 bg-gray-50 border border-gray-300 rounded-lg text-gray-900 font-semibold">
            Rp {{ number_format($pembayaran->amount, 0, ',', '.') }}
          </div>
          <p class="mt-1 text-xs text-gray-500">Nominal tidak dapat diubah</p>
        </div>

        <!-- Status (Editable) -->
        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-2">
            Status Pembayaran <span class="text-red-500">*</span>
          </label>
          <select name="status" 
                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors" 
                  required>
            @foreach(['pending','waiting_verification','paid','failed','refunded'] as $st)
              <option value="{{ $st }}" {{ old('status', $pembayaran->status) === $st ? 'selected' : '' }}>
                {{ ucfirst(str_replace('_', ' ', $st)) }}
              </option>
            @endforeach
          </select>
        </div>

        <!-- Tanggal Pembayaran (Info) -->
        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-2">
            Tanggal Pembayaran
          </label>
          <div class="w-full px-4 py-3 bg-gray-50 border border-gray-300 rounded-lg text-gray-600">
            {{ $pembayaran->created_at->format('d M Y H:i') }}
          </div>
        </div>

        <!-- Catatan (Editable) -->
        <div class="md:col-span-2">
          <label class="block text-sm font-semibold text-gray-700 mb-2">
            Catatan
          </label>
          <textarea name="notes" 
                    rows="3"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                    placeholder="Tambahkan catatan jika diperlukan...">{{ old('notes', $pembayaran->notes) }}</textarea>
        </div>

        <!-- Bukti Transfer (Display) -->
        <div class="md:col-span-2">
          <label class="block text-sm font-semibold text-gray-700 mb-2">
            Bukti Transfer
          </label>
          @if($pembayaran->proof)
            <div class="flex items-center gap-4 p-4 bg-green-50 border border-green-200 rounded-lg">
              <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
              </svg>
              <div class="flex-1">
                <p class="font-medium text-gray-900">Bukti tersedia</p>
                <p class="text-sm text-gray-600">File bukti transfer telah diunggah</p>
              </div>
              <a href="{{ asset('storage/'.$pembayaran->proof) }}" 
                 target="_blank" 
                 class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-green-300 text-green-700 rounded-lg font-medium hover:bg-green-50 transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                </svg>
                Lihat Bukti
              </a>
            </div>
          @else
            <div class="flex items-center gap-4 p-4 bg-gray-50 border border-gray-200 rounded-lg">
              <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
              </svg>
              <div>
                <p class="font-medium text-gray-700">Tidak ada bukti</p>
                <p class="text-sm text-gray-500">Belum ada file bukti transfer yang diunggah</p>
              </div>
            </div>
          @endif
        </div>
      </div>

      <!-- Action Buttons -->
      <div class="flex items-center gap-3 mt-8 pt-6 border-t border-gray-200">
        <button type="submit" 
                class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-xl font-semibold shadow-lg hover:from-blue-600 hover:to-blue-700 transition-all transform hover:scale-105">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
          </svg>
          Update Pembayaran
        </button>
        <a href="{{ route('admin.pembayaran.index') }}" 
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