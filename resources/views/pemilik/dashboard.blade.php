@extends('layouts.pemilik')
@section('title','Dashboard Pemilik')

@section('content')
  {{-- Ringkasan --}}
  <div class="grid md:grid-cols-4 gap-4">
    <div class="bg-white rounded shadow p-4">
      <div class="text-sm text-gray-500">Saldo Bagi Hasil</div>
      <div class="text-2xl font-bold">Rp {{ number_format($saldo,0,',','.') }}</div>
      <div class="text-xs text-gray-400">Akumulasi pembayaran PAID</div>
    </div>
    <div class="bg-white rounded shadow p-4">
      <div class="text-sm text-gray-500">Motor Terdaftar</div>
      <div class="text-2xl font-bold">{{ $totalMotor }}</div>
    </div>
    <div class="bg-white rounded shadow p-4">
      <div class="text-sm text-gray-500">Sedang Disewa/Booking</div>
      <div class="text-2xl font-bold">{{ $motorAktif }}</div>
    </div>
    <div class="bg-white rounded shadow p-4">
      <div class="text-sm text-gray-500">Total Penyewaan</div>
      <div class="text-2xl font-bold">{{ $totalPenyewaan }}</div>
    </div>
  </div>

  {{-- Chart kecil (opsional) --}}
  <div class="mt-6 bg-white rounded shadow p-4">
    <h3 class="font-semibold mb-2">Bagi Hasil / Bulan (12 bln)</h3>
    <canvas id="chartOwner" height="80"></canvas>
  </div>

  {{-- Pembayaran terbaru --}}
  <div class="mt-6 bg-white rounded shadow p-4">
    <div class="flex justify-between items-center mb-3">
      <h3 class="font-semibold">Pembayaran Terbaru</h3>
    </div>
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead>
          <tr class="bg-gray-100">
            <th class="px-2 py-1 text-left">ID</th>
            <th class="px-2 py-1 text-left">Sewa</th>
            <th class="px-2 py-1 text-left">Motor</th>
            <th class="px-2 py-1 text-left">Penyewa</th>
            <th class="px-2 py-1 text-left">Metode</th>
            <th class="px-2 py-1 text-left">Nominal</th>
            <th class="px-2 py-1 text-left">Share Saya</th>
            <th class="px-2 py-1 text-left">Status</th>
          </tr>
        </thead>
        <tbody>
          @forelse($pembayaranTerbaru as $p)
            <tr class="border-t">
              <td class="px-2 py-1">#{{ $p->pembayaran_id }}</td>
              <td class="px-2 py-1">#{{ $p->sewa_id }}</td>
              <td class="px-2 py-1">
                {{ $p->penyewaan->motor->merk ?? '-' }} {{ $p->penyewaan->motor->model ?? '' }}
              </td>
              <td class="px-2 py-1">{{ $p->penyewaan->penyewa->name ?? '-' }}</td>
              <td class="px-2 py-1">{{ strtoupper($p->method) }}</td>
              <td class="px-2 py-1">Rp {{ number_format($p->amount,0,',','.') }}</td>
              <td class="px-2 py-1 font-semibold text-emerald-700">
                Rp {{ number_format($p->pemilik_share ?? 0,0,',','.') }}
              </td>
              <td class="px-2 py-1 capitalize">{{ $p->status }}</td>
            </tr>
          @empty
            <tr><td colspan="8" class="px-2 py-3 text-center text-gray-500">Belum ada pembayaran</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script>
    const ctx = document.getElementById('chartOwner').getContext('2d');
    new Chart(ctx, {
      type: 'bar',
      data: {
        labels: @json($labels),
        datasets: [{ label: 'Rp', data: @json($values) }]
      },
      options: { responsive: true, plugins: { legend: { display:false } }, scales:{ y:{ beginAtZero:true }}}
    });
  </script>
@endsection
