@extends('layouts.penyewa')

@section('title', 'Katalog Motor')
@section('page_title', 'Katalog Motor Tersedia')
@section('page_description', 'Jelajahi koleksi motor terbaik dengan harga terjangkau')

@section('content')
  @if($motors->isEmpty())
    <div class="text-center py-16">
      <div class="w-20 h-20 mx-auto mb-6 rounded-2xl bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center">
        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
        </svg>
      </div>
      <h3 class="text-lg font-semibold text-gray-900 mb-2">Belum Ada Motor Tersedia</h3>
      <p class="text-gray-600 mb-6">Koleksi motor sedang dalam persiapan. Silakan kembali lagi nanti.</p>
      <a href="{{ route('penyewa.dashboard') }}" class="btn-primary px-6 py-3 text-white rounded-xl font-medium inline-flex items-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"/>
        </svg>
        Kembali ke Dashboard
      </a>
    </div>
  @else
    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
      @foreach($motors as $m)
        <div class="bg-white/90 backdrop-blur-sm rounded-2xl border border-gray-200/50 shadow-lg overflow-hidden card-hover fade-in-up group">
          <!-- Motor Image -->
          <div class="relative h-48 w-full bg-gradient-to-br from-gray-100 to-gray-200 overflow-hidden">
            @if($m->foto)
              <img src="{{ asset('storage/'.$m->foto) }}" alt="Foto {{ $m->merk }} {{ $m->model }}"
                   class="h-48 w-full object-cover group-hover:scale-110 transition-transform duration-500">
            @else
              <div class="h-48 flex items-center justify-center">
                <div class="text-center">
                  <svg class="w-12 h-12 text-gray-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                  </svg>
                  <span class="text-sm text-gray-500">Tidak ada foto</span>
                </div>
              </div>
            @endif
            <!-- Availability Badge -->
            <div class="absolute top-4 left-4">
              <span class="px-3 py-1 bg-green-500/90 text-white text-xs font-medium rounded-full backdrop-blur-sm">
                Tersedia
              </span>
            </div>
          </div>

          <!-- Motor Details -->
          <div class="p-6">
            <div class="mb-4">
              <h3 class="font-bold text-lg text-gray-900 mb-2">{{ $m->merk }} {{ $m->model }}</h3>
              
              <div class="grid grid-cols-2 gap-3 text-sm text-gray-600 mb-3">
                <div class="flex items-center gap-2">
                  <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                  </svg>
                  CC: {{ $m->cc }}
                </div>
                <div class="flex items-center gap-2">
                  <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2-2v16a2 2 0 002 2z"/>
                  </svg>
                  Tahun: {{ $m->tahun }}
                </div>
                <div class="flex items-center gap-2">
                  <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zM21 5a2 2 0 00-2-2h-4a2 2 0 00-2 2v12a4 4 0 004 4h4a2 2 0 002-2V5z"/>
                  </svg>
                  {{ $m->warna }}
                </div>
                <div class="flex items-center gap-2">
                  <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                  </svg>
                  {{ $m->no_polisi }}
                </div>
              </div>
            </div>

            <!-- Pricing -->
            <div class="mb-4">
              @if($m->tarif)
                <div class="p-4 bg-gradient-to-br from-indigo-50 to-blue-50 rounded-xl border border-indigo-200/50">
                  <div class="text-indigo-700 font-bold text-xl mb-2">
                    Rp {{ number_format($m->tarif->tarif_harian,0,',','.') }}
                    <span class="text-sm font-normal text-indigo-600">/ hari</span>
                  </div>
                  <div class="text-xs text-gray-600 space-y-1">
                    <div>Mingguan: Rp {{ number_format($m->tarif->tarif_mingguan,0,',','.') }}</div>
                    <div>Bulanan: Rp {{ number_format($m->tarif->tarif_bulanan,0,',','.') }}</div>
                  </div>
                </div>
              @else
                <div class="p-4 bg-red-50 rounded-xl border border-red-200">
                  <div class="text-red-700 font-medium text-sm flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Tarif belum tersedia
                  </div>
                </div>
              @endif
            </div>

            <!-- Action Button -->
            <div class="flex gap-3">
              @if($m->tarif)
                <a href="{{ route('penyewa.penyewaan.create', ['motor_id' => $m->motor_id]) }}"
                   class="flex-1 btn-primary px-4 py-3 text-white rounded-xl font-medium text-center transition-all duration-300 hover:shadow-lg">
                  <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                  </svg>
                  Sewa Sekarang
                </a>
              @else
                <button class="flex-1 px-4 py-3 rounded-xl bg-gray-200 text-gray-500 font-medium text-center cursor-not-allowed" disabled>
                  <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728L5.636 5.636m12.728 12.728L18.364 5.636M5.636 18.364l12.728-12.728"/>
                  </svg>
                  Tidak Tersedia
                </button>
              @endif
            </div>
          </div>
        </div>
      @endforeach
    </div>

    <!-- Pagination -->
    <div class="mt-8">
      {{ $motors->links() }}
    </div>
  @endif
@endsection