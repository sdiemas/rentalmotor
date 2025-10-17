@extends('layouts.admin')

@section('title', 'Kelola Pembayaran')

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
    <a href="{{ route('admin.pembayaran.create') }}" 
       class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-green-500 to-green-600 text-white rounded-xl font-semibold shadow-lg hover:from-green-600 hover:to-green-700 transition-all transform hover:scale-105">
      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
      </svg>
      Tambah Pembayaran
    </a>
  </div>

  <!-- Table Container -->
  <div class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full">
        <thead>
          <tr class="bg-gradient-to-r from-gray-50 to-gray-100 border-b border-gray-200">
            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">ID</th>
            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Penyewaan</th>
            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Motor</th>
            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Penyewa</th>
            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Metode</th>
            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Nominal</th>
            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Status</th>
            <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700">Bukti</th>
            <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
          @forelse($pembayaran as $p)
          <tr class="hover:bg-gray-50 transition-colors">
            <td class="px-6 py-4 text-sm font-medium text-gray-900">#{{ $p->pembayaran_id }}</td>
            <td class="px-6 py-4 text-sm text-gray-600">#{{ $p->sewa_id }}</td>
            <td class="px-6 py-4 text-sm text-gray-600">
              {{ $p->penyewaan->motor->merk ?? '-' }}
              {{ $p->penyewaan->motor->model ?? '' }}
            </td>
            <td class="px-6 py-4 text-sm text-gray-600">
              {{ $p->penyewaan->penyewa->name ?? '-' }}
            </td>
            <td class="px-6 py-4 text-sm text-gray-600">
              <div class="flex flex-col">
                <span class="font-medium">{{ strtoupper($p->method) }}</span>
                @if($p->channel)
                  <span class="text-xs text-gray-500">{{ $p->channel }}</span>
                @endif
              </div>
            </td>
            <td class="px-6 py-4 text-sm font-semibold text-gray-900">
              Rp {{ number_format($p->amount,0,',','.') }}
            </td>
            <td class="px-6 py-4">
              <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium
                {{ $p->status === 'paid' ? 'bg-green-100 text-green-800' : '' }}
                {{ $p->status === 'waiting_verification' ? 'bg-yellow-100 text-yellow-800' : '' }}
                {{ $p->status === 'pending' ? 'bg-blue-100 text-blue-800' : '' }}
                {{ $p->status === 'failed' ? 'bg-red-100 text-red-800' : '' }}
                {{ $p->status === 'refunded' ? 'bg-purple-100 text-purple-800' : '' }}">
                {{ ucfirst(str_replace('_',' ', $p->status)) }}
              </span>
            </td>
            <td class="px-6 py-4 text-center">
              @if($p->proof)
                <a href="{{ asset('storage/'.$p->proof) }}" target="_blank" 
                   class="inline-flex items-center gap-1 text-blue-600 hover:text-blue-800 font-medium">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                  </svg>
                  Lihat
                </a>
              @else
                <span class="text-gray-400 text-sm">-</span>
              @endif
            </td>
            <td class="px-6 py-4">
              <div class="flex items-center justify-center gap-2 flex-wrap">
                @if($p->status === 'waiting_verification')
                  <form action="{{ route('admin.pembayaran.verifikasi',$p->pembayaran_id) }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" 
                            class="inline-flex items-center gap-1 px-3 py-2 bg-gradient-to-r from-green-500 to-green-600 text-white text-sm rounded-lg font-medium hover:from-green-600 hover:to-green-700 transition-all transform hover:scale-105">
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                      </svg>
                      Verifikasi
                    </button>
                  </form>
                  <form action="{{ route('admin.pembayaran.tolak',$p->pembayaran_id) }}" method="POST" class="inline"
                        onsubmit="return confirm('Tolak pembayaran ini?')">
                    @csrf
                    <button type="submit" 
                            class="inline-flex items-center gap-1 px-3 py-2 bg-gradient-to-r from-yellow-500 to-yellow-600 text-white text-sm rounded-lg font-medium hover:from-yellow-600 hover:to-yellow-700 transition-all transform hover:scale-105">
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                      </svg>
                      Tolak
                    </button>
                  </form>
                @endif

                @if($p->status === 'paid')
                  <a href="{{ route('admin.pembayaran.receipt', $p->pembayaran_id) }}"
                     target="_blank" 
                     class="inline-flex items-center gap-1 px-3 py-2 bg-gradient-to-r from-indigo-500 to-indigo-600 text-white text-sm rounded-lg font-medium hover:from-indigo-600 hover:to-indigo-700 transition-all transform hover:scale-105">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Struk
                  </a>
                  <a href="{{ route('admin.pembayaran.receipt.pdf', $p->pembayaran_id) }}"
                     class="inline-flex items-center gap-1 px-3 py-2 bg-gradient-to-r from-indigo-600 to-indigo-700 text-white text-sm rounded-lg font-medium hover:from-indigo-700 hover:to-indigo-800 transition-all transform hover:scale-105">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                    </svg>
                    PDF
                  </a>
                @endif

                <a href="{{ route('admin.pembayaran.edit', $p->pembayaran_id) }}"
                   class="inline-flex items-center gap-1 px-3 py-2 bg-gradient-to-r from-blue-500 to-blue-600 text-white text-sm rounded-lg font-medium hover:from-blue-600 hover:to-blue-700 transition-all transform hover:scale-105">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                  </svg>
                  Edit
                </a>

                <form action="{{ route('admin.pembayaran.destroy', $p->pembayaran_id) }}" method="POST" class="inline"
                      onsubmit="return confirm('Hapus pembayaran ini?')">
                  @csrf
                  @method('DELETE')
                  <button type="submit" 
                          class="inline-flex items-center gap-1 px-3 py-2 bg-gradient-to-r from-red-500 to-red-600 text-white text-sm rounded-lg font-medium hover:from-red-600 hover:to-red-700 transition-all transform hover:scale-105">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                    Hapus
                  </button>
                </form>
              </div>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="9" class="px-6 py-12 text-center">
              <div class="flex flex-col items-center justify-center">
                <svg class="w-16 h-16 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <p class="text-gray-500 font-medium">Belum ada data pembayaran</p>
                <p class="text-gray-400 text-sm mt-1">Tambahkan pembayaran baru dengan klik tombol di atas</p>
              </div>
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection