@extends('layouts.pemilik')
@section('title','Motorku')

@section('content')
  @if(session('success'))
    <div class="mb-4 bg-green-50 text-green-700 p-3 rounded text-sm">{{ session('success') }}</div>
  @endif
  @if(session('error'))
    <div class="mb-4 bg-red-50 text-red-700 p-3 rounded text-sm">{{ session('error') }}</div>
  @endif

  <a href="{{ route('pemilik.motors.create') }}" class="px-4 py-2 bg-green-600 text-white rounded">Tambah Motor</a>

  <table class="mt-4 w-full border-collapse border bg-white shadow rounded text-sm">
    <thead>
      <tr class="bg-gray-200">
        <th class="border px-2 py-1">ID</th>
        <th class="border px-2 py-1">Motor</th>
        <th class="border px-2 py-1">No. Polisi</th>
        <th class="border px-2 py-1">Status</th>
        <th class="border px-2 py-1">Verifikasi</th>
        <th class="border px-2 py-1">Aksi</th>
      </tr>
    </thead>
    <tbody>
      @forelse($motors as $m)
        <tr>
          <td class="border px-2 py-1">#{{ $m->motor_id }}</td>
          <td class="border px-2 py-1">{{ $m->merk }} {{ $m->model }}</td>
          <td class="border px-2 py-1">{{ $m->no_polisi }}</td>
          <td class="border px-2 py-1 capitalize">{{ $m->status }}</td>
          <td class="border px-2 py-1">
            @if($m->verified)
              <span class="px-2 py-1 rounded text-xs bg-emerald-100 text-emerald-700">Verified</span>
            @else
              <span class="px-2 py-1 rounded text-xs bg-yellow-100 text-yellow-700">Menunggu</span>
            @endif
          </td>
          <td class="border px-2 py-1">
            <div class="flex flex-wrap gap-1">
              <a href="{{ route('pemilik.motors.edit', $m->motor_id) }}" class="px-2 py-1 bg-blue-600 text-white rounded">Edit</a>
              <form action="{{ route('pemilik.motors.destroy', $m->motor_id) }}" method="POST"
                    onsubmit="return confirm('Hapus motor ini?')">
                @csrf @method('DELETE')
                <button class="px-2 py-1 bg-red-600 text-white rounded">Hapus</button>
              </form>
            </div>
          </td>
        </tr>
      @empty
        <tr><td colspan="6" class="border px-2 py-4 text-center text-gray-500">Belum ada motor.</td></tr>
      @endforelse
    </tbody>
  </table>
@endsection
