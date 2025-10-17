@extends('layouts.admin')

@section('title', 'Tambah Pembayaran')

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
      <h2 class="text-xl font-semibold text-gray-800">Form Tambah Pembayaran</h2>
    </div>

    <form action="{{ route('admin.pembayaran.store') }}" method="POST" enctype="multipart/form-data" class="p-6">
      @csrf

      <div class="grid md:grid-cols-2 gap-6">
        <!-- Pilih Penyewaan -->
        <div class="md:col-span-2">
          <label class="block text-sm font-semibold text-gray-700 mb-2">
            Pilih Penyewaan <span class="text-red-500">*</span>
          </label>
          <select name="sewa_id" id="sewa_id" 
                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors" 
                  required>
            <option value="">-- Pilih Penyewaan --</option>
            @foreach($sewa as $s)
              <option value="{{ $s->sewa_id }}"
                      data-total="{{ (int)$s->total_biaya }}"
                      data-motor="{{ $s->motor->merk.' '.$s->motor->model }}"
                      data-penyewa="{{ $s->penyewa->name }}"
                      data-status="{{ $s->status }}"
                      {{ old('sewa_id') == $s->sewa_id ? 'selected' : '' }}>
                #{{ $s->sewa_id }} — {{ $s->penyewa->name }} — {{ $s->motor->merk }} {{ $s->motor->model }} — Rp {{ number_format($s->total_biaya,0,',','.') }} ({{ $s->status }})
              </option>
            @endforeach
          </select>
          <p class="mt-2 text-xs text-gray-500">
            <svg class="w-4 h-4 inline mr-1" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
            </svg>
            Menampilkan penyewaan berstatus <b>waiting_payment</b> atau <b>berjalan</b>
          </p>
          <div id="hint-total" class="mt-2 p-3 bg-blue-50 border border-blue-200 rounded-lg text-sm text-blue-800 hidden">
            <div class="flex items-start gap-2">
              <svg class="w-5 h-5 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
              </svg>
              <span id="hint-text">—</span>
            </div>
          </div>
        </div>

        <!-- Metode -->
        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-2">
            Metode <span class="text-red-500">*</span>
          </label>
          <select name="method" 
                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors" 
                  required>
            <option value="qris" {{ old('method') == 'qris' ? 'selected' : '' }}>QRIS</option>
            <option value="cash" {{ old('method') == 'cash' ? 'selected' : '' }}>Cash</option>
            <option value="cod" {{ old('method') == 'cod' ? 'selected' : '' }}>COD</option>
          </select>
        </div>

        <!-- Channel -->
        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-2">
            Channel (Opsional)
          </label>
          <input type="text" 
                 name="channel" 
                 value="{{ old('channel') }}"
                 class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors" 
                 placeholder="contoh: QRIS / Kasir / dsb">
        </div>

        <!-- Nominal -->
        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-2">
            Nominal <span class="text-red-500">*</span>
          </label>
          <input type="number" 
                 step="0.01" 
                 name="amount" 
                 id="amount" 
                 value="{{ old('amount') }}"
                 class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors" 
                 placeholder="0"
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
            <option value="waiting_verification" {{ old('status') == 'waiting_verification' ? 'selected' : '' }}>Waiting Verification</option>
            <option value="paid" {{ old('status') == 'paid' ? 'selected' : '' }}>Paid (langsung lunas)</option>
            <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="failed" {{ old('status') == 'failed' ? 'selected' : '' }}>Failed</option>
            <option value="refunded" {{ old('status') == 'refunded' ? 'selected' : '' }}>Refunded</option>
          </select>
        </div>

        <!-- Bukti -->
        <div class="md:col-span-2">
          <label class="block text-sm font-semibold text-gray-700 mb-2">
            Bukti Transfer (jpg/png/pdf, maks 3 MB)
          </label>
          <input type="file" 
                 name="proof" 
                 accept=".jpg,.jpeg,.png,.pdf"
                 class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
          <p class="mt-1 text-xs text-gray-500">Format: JPG, PNG, atau PDF. Maksimal ukuran 3 MB</p>
        </div>

        <!-- Catatan -->
        <div class="md:col-span-2">
          <label class="block text-sm font-semibold text-gray-700 mb-2">
            Catatan (Opsional)
          </label>
          <textarea name="notes" 
                    rows="3"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                    placeholder="Tambahkan catatan tambahan jika diperlukan...">{{ old('notes') }}</textarea>
        </div>
      </div>

      <!-- Action Buttons -->
      <div class="flex items-center gap-3 mt-8 pt-6 border-t border-gray-200">
        <button type="submit" 
                class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-green-500 to-green-600 text-white rounded-xl font-semibold shadow-lg hover:from-green-600 hover:to-green-700 transition-all transform hover:scale-105">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
          </svg>
          Simpan Pembayaran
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

  <script>
    const sewaSel   = document.getElementById('sewa_id');
    const amountEl  = document.getElementById('amount');
    const hintTotal = document.getElementById('hint-total');
    const hintText  = document.getElementById('hint-text');

    function updateAmountHint() {
      const opt = sewaSel.selectedOptions[0];
      if (!opt || !opt.value) {
        hintTotal.classList.add('hidden');
        return;
      }
      
      const total   = parseInt(opt.dataset.total || '0', 10);
      const motor   = opt.dataset.motor || '-';
      const penyewa = opt.dataset.penyewa || '-';
      const status  = opt.dataset.status || '-';
      
      if (!amountEl.value) amountEl.value = total;
      
      hintText.innerHTML = `
        <strong>Total penyewaan:</strong> Rp ${(total||0).toLocaleString('id-ID')}<br>
        <strong>Motor:</strong> ${motor} • <strong>Penyewa:</strong> ${penyewa} • <strong>Status:</strong> ${status}
      `;
      hintTotal.classList.remove('hidden');
    }

    sewaSel?.addEventListener('change', updateAmountHint);
    document.addEventListener('DOMContentLoaded', updateAmountHint);
  </script>
@endsection