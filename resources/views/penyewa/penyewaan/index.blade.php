@extends('layouts.penyewa')

@section('title','Penyewaan Saya')
@section('page_title','Penyewaan Saya')
@section('page_description','Kelola dan pantau status penyewaan motor Anda')

@section('content')
  @if($sewa->isEmpty())
    <div class="text-center py-16">
      <div class="w-20 h-20 mx-auto mb-6 rounded-2xl bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center">
        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
        </svg>
      </div>
      <h3 class="text-lg font-semibold text-gray-900 mb-2">Belum Ada Penyewaan</h3>
      <p class="text-gray-600 mb-6">Anda belum memiliki penyewaan motor aktif atau dalam proses.</p>
      <a href="{{ route('penyewa.motor.index') }}" class="btn-primary px-6 py-3 text-white rounded-xl font-medium inline-flex items-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
        </svg>
        Mulai Sewa Motor
      </a>
    </div>
  @else
    <div class="bg-white/90 backdrop-blur-sm rounded-2xl border border-gray-200/50 shadow-lg overflow-hidden">
      <div class="overflow-x-auto">
        <table class="w-full">
          <thead>
            <tr class="bg-gradient-to-r from-indigo-500 to-blue-500 text-white">
              <th class="px-4 py-4 text-left font-semibold">ID</th>
              <th class="px-4 py-4 text-left font-semibold">Motor</th>
              <th class="px-4 py-4 text-left font-semibold">Periode</th>
              <th class="px-4 py-4 text-left font-semibold">Durasi</th>
              <th class="px-4 py-4 text-left font-semibold">Total</th>
              <th class="px-4 py-4 text-left font-semibold">Status</th>
              <th class="px-4 py-4 text-left font-semibold">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200">
            @foreach($sewa as $index => $s)
              @php
                // Ambil pembayaran PAID terbaru (kalau ada)
                $paid = $s->pembayaran()->where('status','paid')->latest()->first();
                // Peta label status terbaru
                $statusLabel = [
                  'booking'          => ['bg-orange-100 text-orange-800', 'Booking'],
                  'waiting_payment'  => ['bg-yellow-100 text-yellow-800', 'Menunggu Pembayaran'],
                  'berjalan'         => ['bg-blue-100 text-blue-800', 'Berjalan'],
                  'selesai'          => ['bg-green-100 text-green-800', 'Selesai'],
                  'batal'            => ['bg-red-100 text-red-800', 'Dibatalkan'],
                  'ditolak'          => ['bg-red-100 text-red-800', 'Ditolak'],
                ][$s->status] ?? ['bg-gray-100 text-gray-800', str_replace('_',' ', $s->status)];
              @endphp

              <tr class="hover:bg-gray-50 transition-colors fade-in-up" style="animation-delay: {{ $index * 0.1 }}s">
                <td class="px-4 py-4">
                  <span class="px-2 py-1 bg-indigo-100 text-indigo-800 rounded-lg text-sm font-mono">#{{ $s->sewa_id }}</span>
                </td>

                <td class="px-4 py-4">
                  <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl gradient-bg flex items-center justify-center text-white font-semibold">
                      {{ substr($s->motor->merk ?? 'M', 0, 1) }}
                    </div>
                    <div>
                      <div class="font-semibold text-gray-900">{{ $s->motor->merk ?? '-' }} {{ $s->motor->model ?? '' }}</div>
                      <div class="text-sm text-gray-500">{{ $s->motor->no_polisi ?? '' }}</div>
                    </div>
                  </div>
                </td>

                <td class="px-4 py-4">
                  <div class="text-sm">
                    <div class="font-medium text-gray-900">{{ $s->tanggal_mulai }}</div>
                    <div class="text-gray-500">{{ $s->tanggal_selesai }}</div>
                  </div>
                </td>

                <td class="px-4 py-4">
                  <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded-lg text-sm font-medium">
                    {{ $s->lama_hari }} hari
                  </span>
                </td>

                <td class="px-4 py-4">
                  <div class="font-bold text-lg gradient-text">Rp {{ number_format($s->total_biaya,0,',','.') }}</div>
                </td>

                <td class="px-4 py-4">
                  <span class="px-3 py-1 rounded-full text-xs font-medium {{ $statusLabel[0] }}">
                    {{ $statusLabel[1] }}
                  </span>
                </td>

                <td class="px-4 py-4">
                  <div class="flex items-center gap-2 flex-wrap">
                    {{-- BAYAR & BATAL saat booking / waiting_payment --}}
                    @if(in_array($s->status, ['waiting_payment','booking']))
                      <a href="{{ route('penyewa.pembayaran.create', ['penyewaan' => $s->sewa_id]) }}"
                         class="px-3 py-1.5 bg-green-600 hover:bg-green-700 text-white rounded-lg text-sm font-medium transition-colors inline-flex items-center gap-1">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/>
                        </svg>
                        Bayar
                      </a>

                      <form action="{{ route('penyewa.penyewaan.destroy', $s->sewa_id) }}" method="POST" class="inline"
                            onsubmit="return confirm('Yakin ingin membatalkan penyewaan ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="px-3 py-1.5 bg-red-600 hover:bg-red-700 text-white rounded-lg text-sm font-medium transition-colors inline-flex items-center gap-1">
                          <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                          </svg>
                          Batal
                        </button>
                      </form>
                    @endif

                    {{-- STRUK & PDF: tampil SEGERA setelah pembayaran PAID (apapun status sewa) --}}
                    @if($paid)
                      <a href="{{ route('penyewa.pembayaran.receipt', $paid->pembayaran_id) }}"
                         target="_blank" class="px-3 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-sm font-medium transition-colors inline-flex items-center gap-1">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        Struk
                      </a>
                    @endif

                    {{-- Bila memang tidak ada aksi --}}
                    @if(
                      !in_array($s->status, ['waiting_payment','booking']) &&
                      !$paid
                    )
                      <span class="text-gray-400 text-sm">Tidak ada aksi</span>
                    @endif
                  </div>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  @endif

  @if($sewa->isNotEmpty())
    <div class="mt-6 flex justify-center">
      <a href="{{ route('penyewa.penyewaan.history') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl transition-colors font-medium">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        Lihat Riwayat Lengkap
      </a>
    </div>
  @endif
@endsection
