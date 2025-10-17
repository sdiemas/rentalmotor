@extends('layouts.penyewa')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard Penyewa')
@section('page_description', 'Ringkasan aktivitas dan penyewaan motor Anda')

@section('content')
<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
  <div class="bg-white/80 backdrop-blur-sm rounded-2xl border border-gray-200/50 p-6 card-hover fade-in-up">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-sm font-medium text-gray-600">Penyewaan Aktif</p>
        <p class="text-3xl font-bold gradient-text">{{ $countAktif }}</p>
      </div>
      <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-green-100 to-emerald-100 flex items-center justify-center">
        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
      </div>
    </div>
    <div class="mt-4">
      <a href="{{ route('penyewa.penyewaan.index') }}" class="text-sm text-green-600 hover:text-green-700 font-medium">
        Lihat Detail →
      </a>
    </div>
  </div>

  <div class="bg-white/80 backdrop-blur-sm rounded-2xl border border-gray-200/50 p-6 card-hover fade-in-up" style="animation-delay: 0.1s;">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-sm font-medium text-gray-600">Total Riwayat</p>
        <p class="text-3xl font-bold gradient-text">{{ $countRiwayat }}</p>
      </div>
      <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-blue-100 to-indigo-100 flex items-center justify-center">
        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
      </div>
    </div>
    <div class="mt-4">
      <a href="{{ route('penyewa.penyewaan.history') }}" class="text-sm text-blue-600 hover:text-blue-700 font-medium">
        Lihat Riwayat →
      </a>
    </div>
  </div>

  <div class="bg-white/80 backdrop-blur-sm rounded-2xl border border-gray-200/50 p-6 card-hover fade-in-up" style="animation-delay: 0.2s;">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-sm font-medium text-gray-600">Motor Tersedia</p>
        <p class="text-3xl font-bold gradient-text">10+</p>
      </div>
      <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-purple-100 to-violet-100 flex items-center justify-center">
        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
        </svg>
      </div>
    </div>
    <div class="mt-4">
      <a href="{{ route('penyewa.motor.index') }}" class="text-sm text-purple-600 hover:text-purple-700 font-medium">
        Lihat Katalog →
      </a>
    </div>
  </div>

  <div class="bg-white/80 backdrop-blur-sm rounded-2xl border border-gray-200/50 p-6 card-hover fade-in-up" style="animation-delay: 0.3s;">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-sm font-medium text-gray-600">Member Sejak</p>
        <p class="text-lg font-bold gradient-text">{{ auth()->user()->created_at ? auth()->user()->created_at->format('M Y') : 'N/A' }}</p>
      </div>
      <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-orange-100 to-red-100 flex items-center justify-center">
        <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
        </svg>
      </div>
    </div>
    <div class="mt-4">
      <span class="text-sm text-orange-600 font-medium">Status: Member Aktif</span>
    </div>
  </div>
</div>

<!-- Main Content Grid -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
  
  <!-- Penyewaan Aktif Terbaru -->
  <div class="lg:col-span-2">
    <div class="bg-white/80 backdrop-blur-sm rounded-2xl border border-gray-200/50 shadow-lg card-hover fade-in-up">
      <div class="p-6 border-b border-gray-200/50">
        <div class="flex items-center justify-between">
          <h3 class="text-xl font-bold gradient-text">Penyewaan Aktif</h3>
          <a href="{{ route('penyewa.penyewaan.index') }}" 
             class="inline-flex items-center gap-2 text-sm font-medium text-indigo-600 hover:text-indigo-700 transition-colors">
            Lihat Semua
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
          </a>
        </div>
      </div>
      
      <div class="p-6">
        @if($aktifTerbaru->isEmpty())
          <div class="text-center py-12">
            <div class="w-16 h-16 mx-auto mb-4 rounded-xl bg-gray-100 flex items-center justify-center">
              <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
              </svg>
            </div>
            <p class="text-gray-500 font-medium">Tidak ada penyewaan aktif</p>
            <p class="text-sm text-gray-400 mt-1">Mulai sewa motor sekarang untuk melihat aktivitas di sini</p>
            <a href="{{ route('penyewa.motor.index') }}" 
               class="inline-flex items-center gap-2 mt-4 px-4 py-2 bg-gradient-to-r from-indigo-600 to-blue-600 text-white rounded-xl hover:from-indigo-700 hover:to-blue-700 transition-all font-medium">
              Lihat Katalog Motor
            </a>
          </div>
        @else
          <div class="space-y-4">
            @foreach($aktifTerbaru as $a)
              <div class="border border-gray-200 rounded-xl p-4 hover:shadow-md transition-shadow">
                <div class="flex items-start justify-between mb-3">
                  <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-indigo-100 to-blue-100 flex items-center justify-center">
                      <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                      </svg>
                    </div>
                    <div>
                      <h4 class="font-semibold text-gray-900">{{ $a->motor->merk ?? '-' }} {{ $a->motor->model ?? '' }}</h4>
                      <p class="text-sm text-gray-500">ID: #{{ $a->sewa_id }}</p>
                    </div>
                  </div>
                  <div class="text-right">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800 capitalize">
                      {{ str_replace('_', ' ', $a->status) }}
                    </span>
                  </div>
                </div>
                
                <div class="grid grid-cols-2 gap-4 text-sm">
                  <div>
                    <p class="text-gray-600">Periode Sewa</p>
                    <p class="font-medium">{{ \Carbon\Carbon::parse($a->tanggal_mulai)->format('d M Y') }} - {{ \Carbon\Carbon::parse($a->tanggal_selesai)->format('d M Y') }}</p>
                  </div>
                  <div>
                    <p class="text-gray-600">Total Biaya</p>
                    <p class="font-bold text-indigo-600">Rp {{ number_format($a->total_biaya, 0, ',', '.') }}</p>
                  </div>
                </div>
              </div>
            @endforeach
          </div>
        @endif
      </div>
    </div>
  </div>

  <!-- Sidebar with Recent History -->
  <div class="lg:col-span-1">
    <div class="bg-white/80 backdrop-blur-sm rounded-2xl border border-gray-200/50 shadow-lg card-hover fade-in-up">
      <div class="p-6 border-b border-gray-200/50">
        <div class="flex items-center justify-between">
          <h3 class="text-lg font-bold gradient-text">Riwayat Terbaru</h3>
          <a href="{{ route('penyewa.penyewaan.history') }}" 
             class="text-sm font-medium text-indigo-600 hover:text-indigo-700 transition-colors">
            Semua
          </a>
        </div>
      </div>
      
      <div class="p-6">
        @if($riwayatTerbaru->isEmpty())
          <div class="text-center py-8">
            <div class="w-12 h-12 mx-auto mb-3 rounded-lg bg-gray-100 flex items-center justify-center">
              <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
              </svg>
            </div>
            <p class="text-sm text-gray-500">Belum ada riwayat</p>
          </div>
        @else
          <div class="space-y-3">
            @foreach($riwayatTerbaru as $r)
              <div class="border border-gray-200 rounded-lg p-3 hover:bg-gray-50 transition-colors">
                <div class="flex items-center justify-between mb-2">
                  <h4 class="font-medium text-sm text-gray-900">{{ $r->motor->merk ?? '-' }} {{ $r->motor->model ?? '' }}</h4>
                  <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800 capitalize">
                    {{ str_replace('_', ' ', $r->status) }}
                  </span>
                </div>
                <div class="text-xs text-gray-600 space-y-1">
                  <p>{{ \Carbon\Carbon::parse($r->tanggal_mulai)->format('d M') }} - {{ \Carbon\Carbon::parse($r->tanggal_selesai)->format('d M Y') }}</p>
                  <p class="font-semibold text-indigo-600">Rp {{ number_format($r->total_biaya, 0, ',', '.') }}</p>
                </div>
              </div>
            @endforeach
          </div>
        @endif
      </div>
    </div>

    <!-- Quick Actions -->
    <div class="mt-6 bg-white/80 backdrop-blur-sm rounded-2xl border border-gray-200/50 shadow-lg card-hover fade-in-up">
      <div class="p-6">
        <h3 class="text-lg font-bold gradient-text mb-4">Aksi Cepat</h3>
        <div class="space-y-3">
          <a href="{{ route('penyewa.motor.index') }}" 
             class="flex items-center gap-3 p-3 rounded-xl hover:bg-gradient-to-r hover:from-indigo-50 hover:to-blue-50 transition-all group">
            <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-indigo-100 to-blue-100 flex items-center justify-center group-hover:scale-110 transition-transform">
              <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
              </svg>
            </div>
            <div>
              <p class="font-medium text-gray-900">Sewa Motor Baru</p>
              <p class="text-sm text-gray-600">Lihat katalog motor tersedia</p>
            </div>
          </a>

          <a href="{{ route('penyewa.penyewaan.index') }}" 
             class="flex items-center gap-3 p-3 rounded-xl hover:bg-gradient-to-r hover:from-green-50 hover:to-emerald-50 transition-all group">
            <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-green-100 to-emerald-100 flex items-center justify-center group-hover:scale-110 transition-transform">
              <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
              </svg>
            </div>
            <div>
              <p class="font-medium text-gray-900">Kelola Penyewaan</p>
              <p class="text-sm text-gray-600">Lihat status dan pembayaran</p>
            </div>
          </a>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
  // Counter animation for stats
  const statNumbers = document.querySelectorAll('.text-3xl');
  
  const observerOptions = {
    threshold: 0.5
  };

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        const target = entry.target;
        const finalNumber = parseInt(target.textContent.replace(/[^\d]/g, ''));
        
        if (finalNumber && !isNaN(finalNumber)) {
          animateCounter(target, 0, finalNumber, 1000);
        }
      }
    });
  }, observerOptions);

  statNumbers.forEach(stat => {
    observer.observe(stat);
  });

  function animateCounter(element, start, end, duration) {
    let startTimestamp = null;
    const step = (timestamp) => {
      if (!startTimestamp) startTimestamp = timestamp;
      const progress = Math.min((timestamp - startTimestamp) / duration, 1);
      const current = Math.floor(progress * (end - start) + start);
      
      if (element.textContent.includes('+')) {
        element.textContent = `${current}+`;
      } else {
        element.textContent = current;
      }
      
      if (progress < 1) {
        window.requestAnimationFrame(step);
      }
    };
    window.requestAnimationFrame(step);
  }
});
</script>
@endpush