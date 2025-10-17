@props(['status'])
@php
  $map = [
    'booking' => 'bg-yellow-100 text-yellow-800',
    'berjalan' => 'bg-indigo-100 text-indigo-800',
    'selesai' => 'bg-green-100 text-green-800',
    'batal' => 'bg-gray-200 text-gray-700',
  ];
@endphp
<span class="px-2 py-0.5 rounded text-xs font-medium {{ $map[$status] ?? 'bg-gray-100 text-gray-700' }}">
  {{ ucfirst($status) }}
</span>
