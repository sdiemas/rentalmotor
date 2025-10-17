@extends('layouts.admin')
@section('title','Dashboard / Laporan')
@section('subtitle', 'Overview sistem rental motor')

@section('content')
  {{-- Statistics Cards --}}
  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Motor Terdaftar Card -->
    <div class="bg-white rounded-2xl shadow-lg border border-gray-200 p-6 hover:shadow-xl transition-all duration-300 transform hover:scale-105">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Motor Terdaftar</p>
          <p class="text-3xl font-bold text-gray-900 mt-2">{{ $totalMotorTerdaftar }}</p>
          <div class="flex items-center mt-2 text-sm">
            <svg class="w-4 h-4 text-green-500 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
            </svg>
            <span class="text-green-600 font-medium">Total armada</span>
          </div>
        </div>
        <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center">
          <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
          </svg>
        </div>
      </div>
    </div>

    <!-- Motor Disewa Card -->
    <div class="bg-white rounded-2xl shadow-lg border border-gray-200 p-6 hover:shadow-xl transition-all duration-300 transform hover:scale-105">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Motor Disewa/Booking</p>
          <p class="text-3xl font-bold text-gray-900 mt-2">{{ $totalMotorDisewa }}</p>
          <div class="flex items-center mt-2 text-sm">
            <svg class="w-4 h-4 text-orange-500 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <span class="text-orange-600 font-medium">Aktif</span>
          </div>
        </div>
        <div class="w-16 h-16 bg-gradient-to-br from-orange-500 to-orange-600 rounded-2xl flex items-center justify-center">
          <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
          </svg>
        </div>
      </div>
    </div>

    <!-- Total Penyewaan Card -->
    <div class="bg-white rounded-2xl shadow-lg border border-gray-200 p-6 hover:shadow-xl transition-all duration-300 transform hover:scale-105">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Total Penyewaan</p>
          <p class="text-3xl font-bold text-gray-900 mt-2">{{ $totalPenyewaan }}</p>
          <div class="flex items-center mt-2 text-sm">
            <svg class="w-4 h-4 text-indigo-500 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
            </svg>
            <span class="text-indigo-600 font-medium">Semua waktu</span>
          </div>
        </div>
        <div class="w-16 h-16 bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-2xl flex items-center justify-center">
          <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
          </svg>
        </div>
      </div>
    </div>

    <!-- Saldo Card -->
    <div class="bg-white rounded-2xl shadow-lg border border-gray-200 p-6 hover:shadow-xl transition-all duration-300 transform hover:scale-105">
      <div class="flex items-center justify-between">
        <div class="w-full">
          <p class="text-sm font-medium text-gray-500 uppercase tracking-wider mb-3">Saldo (Admin / Pemilik)</p>
          <div class="space-y-2">
            <div class="flex items-center justify-between">
              <span class="text-sm text-gray-600">Admin:</span>
              <span class="text-lg font-bold text-green-600">Rp {{ number_format($adminSaldo,0,',','.') }}</span>
            </div>
            <div class="flex items-center justify-between">
              <span class="text-sm text-gray-600">Pemilik:</span>
              <span class="text-lg font-bold text-purple-600">Rp {{ number_format($pemilikSaldo,0,',','.') }}</span>
            </div>
          </div>
        </div>
        <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-purple-600 rounded-2xl flex items-center justify-center ml-4">
          <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/>
          </svg>
        </div>
      </div>
    </div>
  </div>

  {{-- Chart Penyewaan --}}
  <div class="bg-white rounded-2xl shadow-lg border border-gray-200 p-6 mb-8">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6">
      <div>
        <h3 class="text-xl font-bold text-gray-900">Grafik Penyewaan</h3>
        <p class="text-sm text-gray-600 mt-1">Tren penyewaan 12 bulan terakhir</p>
      </div>
      <div class="flex items-center mt-4 sm:mt-0">
        <div class="flex items-center gap-4 text-sm">
          <div class="flex items-center">
            <div class="w-3 h-3 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-full mr-2"></div>
            <span class="text-gray-600">Penyewaan</span>
          </div>
        </div>
      </div>
    </div>
    <div class="relative" style="height: 400px;">
      <canvas id="chartPenyewaan"></canvas>
    </div>
  </div>

  {{-- Data Tables --}}
  <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <!-- Motor Terdaftar Table -->
    <div class="bg-white rounded-2xl shadow-lg border border-gray-200 p-6">
      <div class="flex items-center justify-between mb-6">
        <div>
          <h3 class="text-lg font-bold text-gray-900">Motor Terdaftar</h3>
          <p class="text-sm text-gray-600">10 data terbaru</p>
        </div>
        <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center">
          <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
          </svg>
        </div>
      </div>
      <div class="overflow-x-auto">
        <table class="w-full">
          <thead>
            <tr class="bg-gradient-to-r from-gray-50 to-gray-100">
              <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider rounded-l-lg">ID</th>
              <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Motor</th>
              <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider rounded-r-lg">Status</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-100">
            @foreach($motorsTerdaftar as $m)
              <tr class="hover:bg-gray-50 transition-colors">
                <td class="px-4 py-3 text-sm font-medium text-gray-900">#{{ $m->motor_id }}</td>
                <td class="px-4 py-3">
                  <div class="text-sm font-medium text-gray-900">{{ $m->merk }} {{ $m->model }}</div>
                </td>
                <td class="px-4 py-3">
                  <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                    @if($m->status == 'tersedia') bg-green-100 text-green-800
                    @elseif($m->status == 'disewa') bg-orange-100 text-orange-800
                    @else bg-red-100 text-red-800
                    @endif">
                    {{ ucfirst($m->status) }}
                  </span>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>

    <!-- Motor Disewa Table -->
    <div class="bg-white rounded-2xl shadow-lg border border-gray-200 p-6">
      <div class="flex items-center justify-between mb-6">
        <div>
          <h3 class="text-lg font-bold text-gray-900">Motor Disewa/Booking</h3>
          <p class="text-sm text-gray-600">10 data terbaru</p>
        </div>
        <div class="w-10 h-10 bg-orange-100 rounded-xl flex items-center justify-center">
          <svg class="w-5 h-5 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
          </svg>
        </div>
      </div>
      <div class="overflow-x-auto">
        <table class="w-full">
          <thead>
            <tr class="bg-gradient-to-r from-gray-50 to-gray-100">
              <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider rounded-l-lg">ID</th>
              <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Motor</th>
              <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider rounded-r-lg">Status</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-100">
            @forelse($motorsDisewa as $m)
              <tr class="hover:bg-gray-50 transition-colors">
                <td class="px-4 py-3 text-sm font-medium text-gray-900">#{{ $m->motor_id }}</td>
                <td class="px-4 py-3">
                  <div class="text-sm font-medium text-gray-900">{{ $m->merk }} {{ $m->model }}</div>
                </td>
                <td class="px-4 py-3">
                  <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                    @if($m->status == 'disewa') bg-orange-100 text-orange-800
                    @elseif($m->status == 'booking') bg-blue-100 text-blue-800
                    @else bg-gray-100 text-gray-800
                    @endif">
                    {{ ucfirst($m->status) }}
                  </span>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="3" class="px-4 py-8 text-center">
                  <div class="flex flex-col items-center">
                    <svg class="w-12 h-12 text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                    </svg>
                    <p class="text-gray-500 text-sm">Tidak ada motor yang sedang disewa</p>
                  </div>
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>

  {{-- Export Section --}}
  <div class="bg-white rounded-2xl shadow-lg border border-gray-200 p-6">
    <div class="flex items-center gap-3 mb-6">
      <div class="w-10 h-10 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center">
        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
        </svg>
      </div>
      <div>
        <h3 class="text-lg font-bold text-gray-900">Export Laporan</h3>
        <p class="text-sm text-gray-600">Download laporan dalam format CSV</p>
      </div>
    </div>
    
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
      <a href="{{ route('admin.reports.penyewaan.export') }}" 
         class="flex items-center justify-center gap-2 px-6 py-3 bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-xl hover:from-blue-600 hover:to-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-all transform hover:scale-105 shadow-md">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
        </svg>
        <span class="font-medium">Export Penyewaan</span>
      </a>
      
      <a href="{{ route('admin.reports.pembayaran.export') }}" 
         class="flex items-center justify-center gap-2 px-6 py-3 bg-gradient-to-r from-green-500 to-green-600 text-white rounded-xl hover:from-green-600 hover:to-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition-all transform hover:scale-105 shadow-md">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
        </svg>
        <span class="font-medium">Export Pembayaran</span>
      </a>
      
      <a href="{{ route('admin.reports.pendapatan.export') }}" 
         class="flex items-center justify-center gap-2 px-6 py-3 bg-gradient-to-r from-purple-500 to-purple-600 text-white rounded-xl hover:from-purple-600 hover:to-purple-700 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-offset-2 transition-all transform hover:scale-105 shadow-md">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/>
        </svg>
        <span class="font-medium">Export Pendapatan</span>
      </a>
    </div>
  </div>

  {{-- Chart.js (CDN) --}}
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const ctx = document.getElementById('chartPenyewaan').getContext('2d');
      
      // Create gradient for the chart
      const gradient = ctx.createLinearGradient(0, 0, 0, 400);
      gradient.addColorStop(0, 'rgba(79, 70, 229, 0.3)');
      gradient.addColorStop(0.5, 'rgba(147, 51, 234, 0.2)');
      gradient.addColorStop(1, 'rgba(147, 51, 234, 0.1)');

      const borderGradient = ctx.createLinearGradient(0, 0, 0, 400);
      borderGradient.addColorStop(0, 'rgb(79, 70, 229)');
      borderGradient.addColorStop(1, 'rgb(147, 51, 234)');

      const chart = new Chart(ctx, {
        type: 'line',
        data: {
          labels: @json($labels),
          datasets: [{
            label: 'Penyewaan',
            data: @json($values),
            fill: true,
            backgroundColor: gradient,
            borderColor: borderGradient,
            borderWidth: 3,
            tension: 0.4,
            pointBackgroundColor: 'white',
            pointBorderColor: borderGradient,
            pointBorderWidth: 3,
            pointRadius: 6,
            pointHoverRadius: 8,
            pointHoverBackgroundColor: 'white',
            pointHoverBorderWidth: 4
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: {
              display: false
            },
            tooltip: {
              backgroundColor: 'rgba(0, 0, 0, 0.8)',
              titleColor: 'white',
              bodyColor: 'white',
              borderColor: 'rgba(79, 70, 229, 0.3)',
              borderWidth: 1,
              cornerRadius: 8,
              displayColors: false,
              callbacks: {
                title: function(context) {
                  return 'Bulan: ' + context[0].label;
                },
                label: function(context) {
                  return 'Total Penyewaan: ' + context.parsed.y + ' transaksi';
                }
              }
            }
          },
          scales: {
            x: {
              grid: {
                display: false
              },
              ticks: {
                color: '#6B7280',
                font: {
                  size: 12,
                  weight: '500'
                }
              }
            },
            y: {
              beginAtZero: true,
              grid: {
                color: 'rgba(229, 231, 235, 0.5)',
                drawBorder: false
              },
              ticks: {
                color: '#6B7280',
                font: {
                  size: 12,
                  weight: '500'
                },
                callback: function(value) {
                  return value + ' transaksi';
                }
              }
            }
          },
          interaction: {
            intersect: false,
            mode: 'index'
          },
          animation: {
            duration: 2000,
            easing: 'easeInOutQuart'
          }
        }
      });

      // Add loading animation
      const chartContainer = document.getElementById('chartPenyewaan').parentElement;
      chartContainer.style.opacity = '0';
      setTimeout(() => {
        chartContainer.style.transition = 'opacity 0.5s ease-in-out';
        chartContainer.style.opacity = '1';
      }, 100);

      // Counter animation for stats cards
      const statNumbers = document.querySelectorAll('.text-3xl.font-bold, .text-lg.font-bold');
      
      const animateCounter = (element, start, end, duration) => {
        let startTimestamp = null;
        const step = (timestamp) => {
          if (!startTimestamp) startTimestamp = timestamp;
          const progress = Math.min((timestamp - startTimestamp) / duration, 1);
          const current = Math.floor(progress * (end - start) + start);
          
          if (element.textContent.includes('Rp')) {
            element.textContent = 'Rp ' + current.toLocaleString('id-ID');
          } else {
            element.textContent = current.toLocaleString('id-ID');
          }
          
          if (progress < 1) {
            window.requestAnimationFrame(step);
          }
        };
        window.requestAnimationFrame(step);
      };

      // Animate stats on page load
      statNumbers.forEach(stat => {
        const text = stat.textContent;
        const number = parseInt(text.replace(/[^0-9]/g, ''));
        
        if (number && number > 0) {
          stat.textContent = '0';
          setTimeout(() => {
            animateCounter(stat, 0, number, 2000);
          }, 500);
        }
      });
    });
  </script>
@endsection