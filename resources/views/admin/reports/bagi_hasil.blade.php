@extends('layouts.admin')

@section('title', 'Riwayat Bagi Hasil')

@section('content')
  <!-- Export Buttons -->
  <div class="mb-6 flex flex-wrap gap-3">
    <a href="{{ route('admin.reports.bagi-hasil.csv') }}" 
       class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-green-500 to-green-600 text-white rounded-xl font-semibold shadow-lg hover:from-green-600 hover:to-green-700 transition-all transform hover:scale-105">
      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
      </svg>
      Export Excel
    </a>
    <a href="{{ route('admin.reports.bagi-hasil.pdf') }}" 
       class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-red-500 to-red-600 text-white rounded-xl font-semibold shadow-lg hover:from-red-600 hover:to-red-700 transition-all transform hover:scale-105">
      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
      </svg>
      Export PDF
    </a>
  </div>

  <!-- Table Container -->
  <div class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full">
        <thead>
          <tr class="bg-gradient-to-r from-gray-50 to-gray-100 border-b border-gray-200">
            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">ID</th>
            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Motor</th>
            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Pemilik</th>
            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Total Pembayaran</th>
            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Admin Share (30%)</th>
            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Pemilik Share (70%)</th>
            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Tanggal Dibayar</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
          @forelse($rows as $r)
          <tr class="hover:bg-gray-50 transition-colors">
            <td class="px-6 py-4 text-sm font-medium text-gray-900">#{{ $r->pembayaran_id }}</td>
            <td class="px-6 py-4 text-sm text-gray-600">
              {{ optional($r->penyewaan->motor)->merk }}
              {{ optional($r->penyewaan->motor)->model }}
            </td>
            <td class="px-6 py-4 text-sm text-gray-600">
              {{ optional(optional($r->penyewaan->motor)->pemilik)->name ?? '-' }}
            </td>
            <td class="px-6 py-4 text-sm font-semibold text-gray-900">
              Rp {{ number_format($r->amount, 0, ',', '.') }}
            </td>
            <td class="px-6 py-4 text-sm text-gray-600">
              <div class="flex items-center gap-2">
                <div class="w-2 h-2 rounded-full bg-blue-500"></div>
                <span>Rp {{ number_format($r->admin_share, 0, ',', '.') }}</span>
              </div>
            </td>
            <td class="px-6 py-4 text-sm text-gray-600">
              <div class="flex items-center gap-2">
                <div class="w-2 h-2 rounded-full bg-green-500"></div>
                <span>Rp {{ number_format($r->pemilik_share, 0, ',', '.') }}</span>
              </div>
            </td>
            <td class="px-6 py-4 text-sm text-gray-600">
              {{ optional($r->paid_at)->format('d/m/Y H:i') ?? '-' }}
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="7" class="px-6 py-12 text-center">
              <div class="flex flex-col items-center justify-center">
                <svg class="w-16 h-16 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                </svg>
                <p class="text-gray-500 font-medium">Belum ada data bagi hasil</p>
                <p class="text-gray-400 text-sm mt-1">Data akan muncul setelah ada pembayaran yang diverifikasi</p>
              </div>
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <!-- Summary Card (Optional) -->
  @if($rows->count() > 0)
  <div class="mt-6 grid md:grid-cols-3 gap-4">
    <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl p-6 border border-blue-200">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-sm text-blue-600 font-medium mb-1">Total Transaksi</p>
          <p class="text-2xl font-bold text-blue-900">{{ $rows->count() }}</p>
        </div>
        <div class="w-12 h-12 bg-blue-500 rounded-lg flex items-center justify-center">
          <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
          </svg>
        </div>
      </div>
    </div>

    <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-xl p-6 border border-green-200">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-sm text-green-600 font-medium mb-1">Total Admin Share</p>
          <p class="text-2xl font-bold text-green-900">
            Rp {{ number_format($rows->sum('admin_share'), 0, ',', '.') }}
          </p>
        </div>
        <div class="w-12 h-12 bg-green-500 rounded-lg flex items-center justify-center">
          <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
          </svg>
        </div>
      </div>
    </div>

    <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-xl p-6 border border-purple-200">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-sm text-purple-600 font-medium mb-1">Total Pemilik Share</p>
          <p class="text-2xl font-bold text-purple-900">
            Rp {{ number_format($rows->sum('pemilik_share'), 0, ',', '.') }}
          </p>
        </div>
        <div class="w-12 h-12 bg-purple-500 rounded-lg flex items-center justify-center">
          <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
          </svg>
        </div>
      </div>
    </div>
  </div>
  @endif
@endsection