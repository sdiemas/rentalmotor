@extends('layouts.admin')
@section('title','Dashboard')

@section('content')
  {{-- Kartu Ringkasan --}}
  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded shadow p-4">
      <div class="text-gray-500 text-sm">Total Motor</div>
      <div class="text-2xl font-bold">{{ $totalMotor }}</div>
    </div>
    <div class="bg-white rounded shadow p-4">
      <div class="text-gray-500 text-sm">Tersedia</div>
      <div class="text-2xl font-bold">{{ $motorTersedia }}</div>
    </div>
    <div class="bg-white rounded shadow p-4">
      <div class="text-gray-500 text-sm">Sedang Disewa</div>
      <div class="text-2xl font-bold">{{ $motorDisewa }}</div>
    </div>
    <div class="bg-white rounded shadow p-4">
      <div class="text-gray-500 text-sm">Booking</div>
      <div class="text-2xl font-bold">{{ $motorBooking }}</div>
    </div>
  </div>

  {{-- Saldo Bagi Hasil --}}
  <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
    <div class="bg-white rounded shadow p-4">
      <div class="text-gray-500 text-sm">Saldo Admin (30%)</div>
      <div class="text-2xl font-bold">Rp {{ number_format($saldoAdmin,0,',','.') }}</div>
    </div>
    <div class="bg-white rounded shadow p-4">
      <div class="text-gray-500 text-sm">Saldo Pemilik (70%)</div>
      <div class="text-2xl font-bold">Rp {{ number_format($saldoPemilik,0,',','.') }}</div>
    </div>
  </div>

  {{-- Grafik Penyewaan per Bulan --}}
  <div class="bg-white rounded shadow p-4 mb-6">
    <div class="flex items-center justify-between">
      <h3 class="font-semibold">Grafik Penyewaan per Bulan ({{ $tahun }})</h3>
    </div>
    <canvas id="chartPenyewaan" class="mt-4"></canvas>
  </div>

  {{-- Daftar Motor Disewa --}}
  <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
    <div class="bg-white rounded shadow p-4">
      <h3 class="font-semibold mb-3">Daftar Motor Disewa (10 terbaru)</h3>
      <div class="overflow-x-auto">
        <table class="w-full text-sm">
          <thead class="bg-gray-100">
            <tr>
              <th class="p-2 text-left">Motor</th>
              <th class="p-2 text-left">Pemilik</th>
              <th class="p-2 text-left">Status</th>
            </tr>
          </thead>
          <tbody>
            @forelse($listMotorDisewa as $m)
              <tr class="border-b">
                <td class="p-2">{{ $m->merk }} {{ $m->model }}</td>
                <td class="p-2">{{ $m->pemilik->name ?? '-' }}</td>
                <td class="p-2">{{ $m->status }}</td>
              </tr>
            @empty
              <tr><td class="p-3 text-gray-500" colspan="3">Kosong</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

    <div class="bg-white rounded shadow p-4">
      <h3 class="font-semibold mb-3">Daftar Motor Terdaftar (10 terbaru)</h3>
      <div class="overflow-x-auto">
        <table class="w-full text-sm">
          <thead class="bg-gray-100">
            <tr>
              <th class="p-2 text-left">Motor</th>
              <th class="p-2 text-left">Pemilik</th>
              <th class="p-2 text-left">Status</th>
            </tr>
          </thead>
          <tbody>
            @forelse($listMotorTerdaftar as $m)
              <tr class="border-b">
                <td class="p-2">{{ $m->merk }} {{ $m->model }}</td>
                <td class="p-2">{{ $m->pemilik->name ?? '-' }}</td>
                <td class="p-2">{{ $m->status }}</td>
              </tr>
            @empty
              <tr><td class="p-3 text-gray-500" colspan="3">Kosong</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>

  {{-- Penyewaan Terbaru --}}
  <div class="bg-white rounded shadow p-4 mt-6">
    <h3 class="font-semibold mb-3">Penyewaan Terbaru</h3>
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead class="bg-gray-100">
          <tr>
            <th class="p-2 text-left">Sewa</th>
            <th class="p-2 text-left">Penyewa</th>
            <th class="p-2 text-left">Motor</th>
            <th class="p-2 text-left">Periode</th>
            <th class="p-2 text-left">Total</th>
            <th class="p-2 text-left">Status</th>
          </tr>
        </thead>
        <tbody>
          @forelse($penyewaanTerbaru as $s)
            <tr class="border-b">
              <td class="p-2">#{{ $s->sewa_id }}</td>
              <td class="p-2">{{ $s->penyewa->name ?? '-' }}</td>
              <td class="p-2">{{ $s->motor->merk ?? '-' }} {{ $s->motor->model ?? '' }}</td>
              <td class="p-2">{{ $s->tanggal_mulai }} – {{ $s->tanggal_selesai }}</td>
              <td class="p-2">Rp {{ number_format($s->total_biaya,0,',','.') }}</td>
              <td class="p-2">{{ str_replace('_',' ',$s->status) }}</td>
            </tr>
          @empty
            <tr><td class="p-3 text-gray-500" colspan="6">Belum ada data</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  {{-- ChartJS --}}
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script>
    const labels = Array.from({length:12}, (_,i)=> i+1);
    const dataServer = @json($grafik);
    const dataset = labels.map(b => dataServer[b] ?? 0);

    new Chart(document.getElementById('chartPenyewaan'), {
      type: 'bar',
      data: {
        labels,
        datasets: [{
          label: 'Jumlah Penyewaan',
          data: dataset,
          backgroundColor: 'rgba(59,130,246,0.7)'
        }]
      },
      options: {
        scales: { y: { beginAtZero: true } }
      }
    });
  </script>
@endsection
