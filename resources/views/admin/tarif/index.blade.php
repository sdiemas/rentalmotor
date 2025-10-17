@extends('layouts.admin')

@section('title','Kelola Tarif Rental')

@section('content')
  <!-- Success Message -->
  @if(session('success'))
    <div class="mb-6 bg-gradient-to-r from-green-50 to-green-100 border border-green-200 text-green-700 p-4 rounded-xl shadow-sm">
      <div class="flex items-center gap-2">
        <svg class="w-5 h-5 text-green-600" fill="currentColor" viewBox="0 0 20 20">
          <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
        </svg>
        <span class="font-medium">{{ session('success') }}</span>
      </div>
    </div>
  @endif

  <!-- Header Actions -->
  <div class="mb-6">
    <a href="{{ route('admin.tarif.create') }}" 
       class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-green-500 to-green-600 text-white rounded-xl font-semibold shadow-lg hover:from-green-600 hover:to-green-700 transition-all transform hover:scale-105">
      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
      </svg>
      Tambah Tarif
    </a>
  </div>

  <!-- Table Container -->
  <div class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead>
          <tr class="bg-gradient-to-r from-gray-50 to-gray-100 border-b border-gray-200">
            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">ID</th>
            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Motor</th>
            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Pemilik</th>
            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Harian</th>
            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Mingguan</th>
            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Bulanan</th>
            <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
          @forelse($tarifs as $t)
            <tr class="hover:bg-gray-50 transition-colors">
              <td class="px-6 py-4 text-sm text-gray-600">{{ $t->tarif_id }}</td>
              <td class="px-6 py-4">
                <div class="text-sm font-medium text-gray-900">
                  {{ $t->motor->merk ?? '-' }} {{ $t->motor->model ?? '' }}
                </div>
                <div class="text-xs text-gray-500 mt-1">
                  {{ $t->motor->no_polisi ?? '' }}
                </div>
              </td>
              <td class="px-6 py-4 text-sm text-gray-600">{{ $t->motor->pemilik->name ?? '-' }}</td>
              <td class="px-6 py-4">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                  Rp {{ number_format($t->tarif_harian,0,',','.') }}
                </span>
              </td>
              <td class="px-6 py-4">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                  Rp {{ number_format($t->tarif_mingguan,0,',','.') }}
                </span>
              </td>
              <td class="px-6 py-4">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                  Rp {{ number_format($t->tarif_bulanan,0,',','.') }}
                </span>
              </td>
              <td class="px-6 py-4">
                <div class="flex items-center justify-center gap-2">
                  <a href="{{ route('admin.tarif.edit', $t->tarif_id) }}" 
                     class="inline-flex items-center gap-1 px-3 py-2 bg-gradient-to-r from-blue-500 to-blue-600 text-white text-xs rounded-lg font-medium hover:from-blue-600 hover:to-blue-700 transition-all transform hover:scale-105">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    Edit
                  </a>
                  <form action="{{ route('admin.tarif.destroy', $t->tarif_id) }}" method="POST" class="inline">
                    @csrf @method('DELETE')
                    <button type="submit" 
                            onclick="return confirm('Hapus tarif ini?')"
                            class="inline-flex items-center gap-1 px-3 py-2 bg-gradient-to-r from-red-500 to-red-600 text-white text-xs rounded-lg font-medium hover:from-red-600 hover:to-red-700 transition-all transform hover:scale-105">
                      <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
              <td colspan="7" class="px-6 py-12 text-center">
                <div class="flex flex-col items-center gap-3">
                  <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/>
                  </svg>
                  <div class="text-gray-500 font-medium">Belum ada data tarif</div>
                  <div class="text-gray-400 text-sm">Tambahkan tarif rental pertama untuk memulai</div>
                </div>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection