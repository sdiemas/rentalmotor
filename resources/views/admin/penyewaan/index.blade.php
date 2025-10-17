@extends('layouts.admin')

@section('title', 'Kelola Penyewaan')

@section('content')
  <!-- Alert Messages -->
  @if(session('success'))
    <div class="mb-6 bg-gradient-to-r from-green-50 to-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-lg shadow-md">
      <div class="flex items-center gap-2">
        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
          <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
        </svg>
        <span class="font-medium">{{ session('success') }}</span>
      </div>
    </div>
  @endif

  @if(session('error'))
    <div class="mb-6 bg-gradient-to-r from-red-50 to-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg shadow-md">
      <div class="flex items-center gap-2">
        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
          <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
        </svg>
        <span class="font-medium">{{ session('error') }}</span>
      </div>
    </div>
  @endif

  <!-- Header Actions -->
  <div class="mb-6">
    <a href="{{ route('admin.penyewaan.create') }}" 
       class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-green-500 to-green-600 text-white rounded-xl font-semibold shadow-lg hover:from-green-600 hover:to-green-700 transition-all transform hover:scale-105">
      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
      </svg>
      Tambah Penyewaan
    </a>
  </div>

  <!-- Table Container -->
  <div class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full">
        <thead>
          <tr class="bg-gradient-to-r from-gray-50 to-gray-100 border-b border-gray-200">
            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">ID Sewa</th>
            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Penyewa</th>
            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Motor</th>
            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Tanggal</th>
            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Total Biaya</th>
            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Status</th>
            <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
          @foreach($list as $s)
          <tr class="hover:bg-gray-50 transition-colors">
            <td class="px-6 py-4 text-sm font-medium text-gray-900">#{{ $s->sewa_id }}</td>
            <td class="px-6 py-4 text-sm text-gray-600">{{ $s->penyewa->name ?? '-' }}</td>
            <td class="px-6 py-4 text-sm text-gray-600">{{ $s->motor->merk ?? '-' }} {{ $s->motor->model ?? '' }}</td>
            <td class="px-6 py-4 text-sm text-gray-600">
              <div class="flex flex-col">
                <span>{{ $s->tanggal_mulai }}</span>
                <span class="text-xs text-gray-500">s/d {{ $s->tanggal_selesai }}</span>
              </div>
            </td>
            <td class="px-6 py-4 text-sm font-medium text-gray-900">Rp {{ number_format($s->total_biaya,0,',','.') }}</td>
            <td class="px-6 py-4">
              <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium
                {{ $s->status === 'booking' ? 'bg-yellow-100 text-yellow-800' : '' }}
                {{ $s->status === 'berjalan' ? 'bg-blue-100 text-blue-800' : '' }}
                {{ $s->status === 'selesai' ? 'bg-green-100 text-green-800' : '' }}
                {{ $s->status === 'batal' ? 'bg-red-100 text-red-800' : '' }}">
                {{ ucfirst($s->status) }}
              </span>
            </td>
            <td class="px-6 py-4">
              <div class="flex items-center justify-center gap-2">
                @if($s->status === 'booking')
                  <form action="{{ route('admin.penyewaan.verifikasi',$s->sewa_id) }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" 
                            class="inline-flex items-center gap-1 px-3 py-2 bg-gradient-to-r from-green-500 to-green-600 text-white text-sm rounded-lg font-medium hover:from-green-600 hover:to-green-700 transition-all transform hover:scale-105">
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                      </svg>
                      Verifikasi
                    </button>
                  </form>
                  <form action="{{ route('admin.penyewaan.tolak',$s->sewa_id) }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" 
                            class="inline-flex items-center gap-1 px-3 py-2 bg-gradient-to-r from-red-500 to-red-600 text-white text-sm rounded-lg font-medium hover:from-red-600 hover:to-red-700 transition-all transform hover:scale-105"
                            onclick="return confirm('Tolak penyewaan ini?')">
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                      </svg>
                      Tolak
                    </button>
                  </form>
                @elseif($s->status === 'berjalan')
                  <form action="{{ route('admin.penyewaan.selesai.manual',$s->sewa_id) }}" method="POST" class="inline"
                        onsubmit="return confirm('Paksa selesaikan penyewaan ini sekarang?')">
                    @csrf
                    <button type="submit" 
                            class="inline-flex items-center gap-1 px-3 py-2 bg-gradient-to-r from-yellow-500 to-yellow-600 text-white text-sm rounded-lg font-medium hover:from-yellow-600 hover:to-yellow-700 transition-all transform hover:scale-105">
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                      </svg>
                      Selesai Manual
                    </button>
                  </form>
                @else
                  <span class="text-gray-400 text-sm">-</span>
                @endif
              </div>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
@endsection