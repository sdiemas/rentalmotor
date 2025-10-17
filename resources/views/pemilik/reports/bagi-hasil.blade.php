@extends('layouts.pemilik')

@section('title', 'Riwayat Bagi Hasil')
@section('page_title', 'Riwayat Bagi Hasil')
@section('page_description', 'Laporan bagi hasil dari transaksi yang telah dibayar')

@section('content')
  <!-- Filter Form -->
  <div class="bg-white rounded-2xl shadow-lg border border-gray-200 p-6 mb-6">
    <form method="GET" class="grid md:grid-cols-4 gap-4">
      <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">Dari Tanggal</label>
        <input type="date" 
               name="from" 
               value="{{ $from }}" 
               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors">
      </div>
      <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">Sampai Tanggal</label>
        <input type="date" 
               name="to" 
               value="{{ $to }}" 
               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors">
      </div>
      <div class="flex items-end gap-2">
        <button type="submit" 
                class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-indigo-500 to-indigo-600 text-white rounded-xl font-semibold shadow-lg hover:from-indigo-600 hover:to-indigo-700 transition-all transform hover:scale-105">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
          </svg>
          Terapkan
        </button>
        <a href="{{ route('pemilik.reports.bagi-hasil') }}" 
           class="inline-flex items-center gap-2 px-6 py-3 bg-gray-200 text-gray-700 rounded-xl font-semibold hover:bg-gray-300 transition-all">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
          </svg>
          Reset
        </a>
      </div>
      <div class="flex items-end justify-end gap-2">
        <a href="{{ route('pemilik.reports.bagi-hasil.excel', request()->only('from','to')) }}"
           class="inline-flex items-center gap-2 px-4 py-3 bg-gradient-to-r from-green-500 to-green-600 text-white rounded-xl font-semibold shadow-lg hover:from-green-600 hover:to-green-700 transition-all transform hover:scale-105">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
          </svg>
          Excel
        </a>
        <a href="{{ route('pemilik.reports.bagi-hasil.pdf', request()->only('from','to')) }}"
           class="inline-flex items-center gap-2 px-4 py-3 bg-gradient-to-r from-red-500 to-red-600 text-white rounded-xl font-semibold shadow-lg hover:from-red-600 hover:to-red-700 transition-all transform hover:scale-105"
           target="_blank">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
          </svg>
          PDF
        </a>
      </div>
    </form>
  </div>

  <!-- Summary Cards -->
  <div class="grid md:grid-cols-3 gap-6 mb-6">
    <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl p-6 border border-blue-200">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-sm text-blue-600 font-medium mb-1">Total Pembayaran</p>
          <p class="text-2xl font-bold text-blue-900">Rp {{ number_format($grandTotal, 0, ',', '.') }}</p>
        </div>
        <div class="w-12 h-12 bg-blue-500 rounded-lg flex items-center justify-center">
          <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
          </svg>
        </div>
      </div>
    </div>

    <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-xl p-6 border border-green-200">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-sm text-green-600 font-medium mb-1">Bagian Pemilik (70%)</p>
          <p class="text-2xl font-bold text-green-900">Rp {{ number_format($totalPemilik, 0, ',', '.') }}</p>
        </div>
        <div class="w-12 h-12 bg-green-500 rounded-lg flex items-center justify-center">
          <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
          </svg>
        </div>
      </div>
    </div>

    <div class="bg-gradient-to-br from-rose-50 to-rose-100 rounded-xl p-6 border border-rose-200">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-sm text-rose-600 font-medium mb-1">Bagian Admin (30%)</p>
          <p class="text-2xl font-bold text-rose-900">Rp {{ number_format($totalAdmin, 0, ',', '.') }}</p>
        </div>
        <div class="w-12 h-12 bg-rose-500 rounded-lg flex items-center justify-center">
          <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
          </svg>
        </div>
      </div>
    </div>
  </div>

  <!-- Table Container -->
  <div class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full">
        <thead>
          <tr class="bg-gradient-to-r from-gray-50 to-gray-100 border-b border-gray-200">
            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Tanggal</th>
            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Sewa</th>
            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Motor</th>
            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">No. Polisi</th>
            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Metode</th>
            <th class="px-6 py-4 text-right text-sm font-semibold text-gray-700">Total</th>
            <th class="px-6 py-4 text-right text-sm font-semibold text-gray-700">Pemilik</th>
            <th class="px-6 py-4 text-right text-sm font-semibold text-gray-700">Admin</th>
            <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700">Status</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
          @forelse($riwayat as $r)
          <tr class="hover:bg-gray-50 transition-colors">
            <td class="px-6 py-4 text-sm text-gray-600">{{ $r->created_at->format('d/m/Y') }}</td>
            <td class="px-6 py-4 text-sm font-medium text-gray-900">#{{ $r->sewa_id }}</td>
            <td class="px-6 py-4 text-sm text-gray-600">
              {{ $r->penyewaan->motor->merk ?? '-' }} {{ $r->penyewaan->motor->model ?? '' }}
            </td>
            <td class="px-6 py-4 text-sm text-gray-600">{{ $r->penyewaan->motor->no_polisi ?? '-' }}</td>
            <td class="px-6 py-4 text-sm text-gray-600">
              <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                {{ strtoupper($r->method) }}
              </span>
            </td>
            <td class="px-6 py-4 text-sm text-right font-semibold text-gray-900">
              Rp {{ number_format($r->amount, 0, ',', '.') }}
            </td>
            <td class="px-6 py-4 text-sm text-right">
              <div class="flex items-center justify-end gap-2">
                <div class="w-2 h-2 rounded-full bg-green-500"></div>
                <span class="font-semibold text-green-700">Rp {{ number_format($r->pemilik_share, 0, ',', '.') }}</span>
              </div>
            </td>
            <td class="px-6 py-4 text-sm text-right">
              <div class="flex items-center justify-end gap-2">
                <div class="w-2 h-2 rounded-full bg-rose-500"></div>
                <span class="font-semibold text-rose-700">Rp {{ number_format($r->admin_share, 0, ',', '.') }}</span>
              </div>
            </td>
            <td class="px-6 py-4 text-center">
              <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                {{ ucfirst($r->status) }}
              </span>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="9" class="px-6 py-12 text-center">
              <div class="flex flex-col items-center justify-center">
                <svg class="w-16 h-16 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                </svg>
                <p class="text-gray-500 font-medium">Belum ada data bagi hasil</p>
                <p class="text-gray-400 text-sm mt-1">Data akan muncul setelah ada pembayaran yang terverifikasi</p>
              </div>
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection