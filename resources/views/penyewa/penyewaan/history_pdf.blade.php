<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Riwayat Penyewaan - {{ $user->name }}</title>
  <style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
    h1 { font-size: 18px; margin: 0 0 4px; }
    .muted { color: #666; font-size: 11px; }
    table { width: 100%; border-collapse: collapse; margin-top: 12px; }
    th, td { border: 1px solid #ccc; padding: 6px; text-align: left; }
    th { background: #f2f2f2; }
    .right { text-align: right; }
  </style>
</head>
<body>
  <h1>Riwayat Penyewaan</h1>
  <div class="muted">
    Penyewa: <strong>{{ $user->name }}</strong><br>
    Dibuat: {{ $generated_at->format('d/m/Y H:i') }}
  </div>

  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>Motor</th>
        <th>No Polisi</th>
        <th>Mulai</th>
        <th>Selesai</th>
        <th>Durasi</th>
        <th class="right">Total</th>
        <th>Status</th>
      </tr>
    </thead>
    <tbody>
      @forelse($items as $r)
        <tr>
          <td>#{{ $r->sewa_id }}</td>
          <td>{{ $r->motor->merk ?? '-' }} {{ $r->motor->model ?? '' }}</td>
          <td>{{ $r->motor->no_polisi ?? '-' }}</td>
          <td>{{ optional($r->tanggal_mulai)->format('d/m/Y') }}</td>
          <td>{{ optional($r->tanggal_selesai)->format('d/m/Y') }}</td>
          <td>{{ $r->lama_hari }} hari</td>
          <td class="right">Rp {{ number_format($r->total_biaya,0,',','.') }}</td>
          <td>{{ str_replace('_',' ', $r->status) }}</td>
        </tr>
      @empty
        <tr><td colspan="8" class="right">Tidak ada data</td></tr>
      @endforelse
    </tbody>
  </table>
</body>
</html>
