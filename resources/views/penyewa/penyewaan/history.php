@extends('layouts.penyewa')
@section('title','Riwayat Penyewaan')
@section('page_title','Riwayat Penyewaan')
@section('page_description','Lihat histori lengkap penyewaan motor Anda')

@section('content')
  <div class="mb-6">
    <a href="{{ route('penyewa.penyewaan.index') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl transition-colors font-medium">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
      </svg>
      Kembali ke Penyewaan
    </a>
  </div>

  @if($riwayat->isEmpty())
    <div class="text-center py-16">
      <div class="w-20 h-20 mx-auto mb-6 rounded-2xl bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center">
        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
        </svg>
      </div>
      <h3 class="text-lg font-semibold text-gray-900 mb-2">Belum Ada Riwayat</h3>
      <p class="text-gray-600 mb-6">Anda belum memiliki riwayat penyewaan motor.</p>
      <a href="{{ route('penyewa.motor.index') }}" class="btn-primary px-6 py-3 text-white rounded-xl font-medium inline-flex items-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
        </svg>
        Lihat Katalog Motor
      </a>
    </div>
  @else
    <div class="bg-white/90 backdrop-blur-sm rounded-2xl border border-gray-200/50 shadow-lg overflow-hidden">
      <div class="overflow-x-auto">
        <table class="w-full">
          <thead>
            <tr class="bg-gradient-to-r from-indigo-500 to-blue-500 text-white">
              <th class="px-6 py-4 text-left font-semibold">Motor</th>
              <th class="px-6 py-4 text-left font-semibold">Periode Sewa</th>
              <th class="px-6 py-4 text-left font-semibold">Total Biaya</th>
              <th class="px-6 py-4 text-left font-semibold">Status</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200">
            @foreach($riwayat as $index => $s)
              <tr class="hover:bg-gray-50 transition-colors fade-in-up" style="animation-delay: {{ $index * 0.1 }}s">
                <td class="px-6 py-4">
                  <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl gradient-bg flex items-center justify-center text-white font-semibold">
                      {{ substr($s->motor->merk ?? 'M', 0, 1) }}
                    </div>
                    <div>
                      <div class="font-semibold text-gray-900">{{ $s->motor->merk ?? '' }} {{ $s->motor->model ?? '' }}</div>
                      <div class="text-sm text-gray-500">{{ $s->motor->no_polisi ?? '' }}</div>
                    </div>
                  </div>
                </td>
                <td class="px-6 py-4">
                  <div class="text-sm">
                    <div class="font-medium text-gray-900">{{ $s->tanggal_mulai }} - {{ $s->tanggal_selesai }}</div>
                    <div class="text-gray-500">{{ $s->lama_hari ?? 0 }} hari</div>
                  </div>
                </td>
                <td class="px-6 py-4">
                  <div class="font-bold text-indigo-700">Rp {{ number_format($s->total_biaya,0,',','.') }}</div>
                </td>
                <td class="px-6 py-4">
                  @php
                    $statusClass = match($s->status) {
                      'selesai' => 'bg-green-100 text-green-800',
                      'aktif' => 'bg-blue-100 text-blue-800',
                      'dibatalkan' => 'bg-red-100 text-red-800',
                      default => 'bg-gray-100 text-gray-800'
                    };
                  @endphp
                  <span class="px-3 py-1 rounded-full text-xs font-medium capitalize {{ $statusClass }}">
                    {{ str_replace('_',' ', $s->status) }}
                  </span>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  @endif
@endsection