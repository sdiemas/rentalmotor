@extends('layouts.penyewa')

@section('title','Bayar Penyewaan')
@section('page_title','Bayar Penyewaan')
@section('page_description','Upload bukti pembayaran setelah scan QR / melakukan pembayaran')

@section('content')
  @if ($errors->any())
    <div class="mb-4 bg-red-50 text-red-700 p-3 rounded text-sm">
      <ul class="list-disc list-inside">
        @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
      </ul>
    </div>
  @endif

  @php
    $tarif = optional(optional($penyewaan->motor)->tarif);
  @endphp

  <div class="grid md:grid-cols-2 gap-6">
    {{-- Ringkasan penyewaan --}}
    <div class="bg-white rounded-xl shadow p-6">
      <h3 class="text-lg font-bold mb-4">Ringkasan Penyewaan</h3>
      <dl class="text-sm space-y-2">
        <div class="flex justify-between">
          <dt>ID Sewa</dt><dd>#{{ $penyewaan->sewa_id }}</dd>
        </div>
        <div class="flex justify-between">
          <dt>Motor</dt>
          <dd>{{ $penyewaan->motor->merk ?? '-' }} {{ $penyewaan->motor->model ?? '' }}</dd>
        </div>
        <div class="flex justify-between">
          <dt>Periode</dt>
          <dd>{{ $penyewaan->tanggal_mulai }} – {{ $penyewaan->tanggal_selesai }} ({{ $penyewaan->lama_hari }} hari)</dd>
        </div>

        {{-- Rincian Tarif --}}
        <div class="pt-3 mt-3 border-t">
          <div class="font-semibold text-gray-900 mb-2">Rincian Tarif</div>
          @if($tarif)
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-2 text-sm">
              <div class="rounded-lg border p-3">
                <div class="text-gray-500 text-xs">Harian</div>
                <div class="font-semibold">Rp {{ number_format($tarif->tarif_harian ?? 0,0,',','.') }}</div>
              </div>
              <div class="rounded-lg border p-3">
                <div class="text-gray-500 text-xs">Mingguan</div>
                <div class="font-semibold">Rp {{ number_format($tarif->tarif_mingguan ?? 0,0,',','.') }}</div>
              </div>
              <div class="rounded-lg border p-3">
                <div class="text-gray-500 text-xs">Bulanan</div>
                <div class="font-semibold">Rp {{ number_format($tarif->tarif_bulanan ?? 0,0,',','.') }}</div>
              </div>
            </div>
          @else
            <div class="text-gray-500">Tarif belum diset untuk motor ini.</div>
          @endif
        </div>

        <div class="flex justify-between font-semibold pt-3 mt-3 border-t">
          <dt>Total Biaya</dt>
          <dd>Rp {{ number_format($penyewaan->total_biaya,0,',','.') }}</dd>
        </div>
        <div class="flex justify-between">
          <dt>Status</dt><dd>{{ str_replace('_',' ', $penyewaan->status) }}</dd>
        </div>
      </dl>
    </div>

    {{-- QRIS + Upload bukti --}}
    <div class="bg-white rounded-xl shadow p-6">
      <h3 class="text-lg font-bold mb-4">Pembayaran</h3>

      <form method="POST"
            action="{{ route('penyewa.pembayaran.store', ['penyewaan' => $penyewaan->sewa_id]) }}"
            enctype="multipart/form-data"
            class="space-y-4">
        @csrf

        <div>
          <label class="block text-sm font-medium">Metode</label>
          <select name="method" class="w-full border rounded p-3" required>
            <option value="qris">QRIS</option>
            <option value="cash">Cash</option>
            <option value="cod">COD</option>
          </select>
        </div>

        {{-- QRIS section (pakai config/payments.php) --}}
        <div class="rounded-xl border p-4 bg-indigo-50">
          <p class="text-sm text-gray-600 mb-2">Scan QR berikut, lalu upload bukti transfer:</p>
          <img src="{{ asset('storage/'.config('payments.qris_image')) }}"
               alt="QRIS" class="w-48 h-48 rounded-lg border bg-white object-contain">
          <p class="text-xs text-indigo-700 mt-2">
            {{ config('payments.qris_note', 'Pastikan nominal sesuai & upload bukti setelah bayar.') }}
          </p>
        </div>

        <div>
          <label class="block text-sm font-medium">Bukti Pembayaran (jpg/png/pdf, maks 3 MB)</label>
          <input type="file" name="proof" class="w-full border rounded p-3" accept=".jpg,.jpeg,.png,.pdf">
          <p class="text-xs text-gray-500 mt-1">Opsional untuk Cash/COD, wajib untuk QRIS.</p>
        </div>

        <div class="flex gap-2">
          <button type="submit" class="px-5 py-3 rounded bg-green-600 text-white">Kirim</button>
          <a href="{{ route('penyewa.penyewaan.index') }}" class="px-5 py-3 rounded bg-gray-200">Batal</a>
        </div>
      </form>
    </div>
  </div>
@endsection
