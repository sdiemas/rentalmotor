@extends('layouts.penyewa')

@section('title','Riwayat Penyewaan')
@section('page_title','Riwayat Penyewaan')
@section('page_description','Lihat histori lengkap penyewaan motor Anda')

@section('content')
  <div class="mb-4 flex items-center gap-2">
    <a href="{{ route('penyewa.penyewaan.history.export.csv') }}"
       class="px-4 py-2 rounded bg-green-600 text-white">Export Excel (CSV)</a>
    <a href="{{ route('penyewa.penyewaan.history.export.pdf') }}"
       class="px-4 py-2 rounded bg-red-600 text-white">Export PDF</a>
  </div>

  @if($riwayat->isEmpty())
    <div class="p-6 bg-white rounded shadow text-center text-gray-600">
      Belum ada riwayat penyewaan.
    </div>
  @else
    <div class="bg-white rounded shadow overflow-x-auto">
      <table class="w-full text-sm">
        <thead class="bg-gray-100">
          <tr>
            <th class="px-3 py-2 text-left">ID</th>
            <th class="px-3 py-2 text-left">Motor</th>
            <th class="px-3 py-2 text-left">No Polisi</th>
            <th class="px-3 py-2 text-left">Mulai</th>
            <th class="px-3 py-2 text-left">Selesai</th>
            <th class="px-3 py-2 text-left">Durasi</th>
            <th class="px-3 py-2 text-left">Total</th>
            <th class="px-3 py-2 text-left">Status</th>
          </tr>
        </thead>
        <tbody>
          @foreach($riwayat as $r)
            <tr class="border-t">
              <td class="px-3 py-2">#{{ $r->sewa_id }}</td>
              <td class="px-3 py-2">{{ $r->motor->merk ?? '-' }} {{ $r->motor->model ?? '' }}</td>
              <td class="px-3 py-2">{{ $r->motor->no_polisi ?? '-' }}</td>
              <td class="px-3 py-2">{{ optional($r->tanggal_mulai)->format('d/m/Y') }}</td>
              <td class="px-3 py-2">{{ optional($r->tanggal_selesai)->format('d/m/Y') }}</td>
              <td class="px-3 py-2">{{ $r->lama_hari }} hari</td>
              <td class="px-3 py-2">Rp {{ number_format($r->total_biaya,0,',','.') }}</td>
              <td class="px-3 py-2">{{ str_replace('_',' ', $r->status) }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  @endif
@endsection
