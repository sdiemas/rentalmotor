<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Laporan Penyewaan</title>
  <style>
    body{ font-family: DejaVu Sans, sans-serif; font-size: 12px; }
    table{ width:100%; border-collapse: collapse; }
    th, td{ border:1px solid #999; padding:6px; }
    th{ background:#eee; }
    h2{ margin:0 0 10px }
  </style>
</head>
<body>
  <h2>Laporan Penyewaan</h2>
  <table>
    <thead>
      <tr>
        <th>Sewa</th><th>Penyewa</th><th>Motor</th>
        <th>Mulai</th><th>Selesai</th><th>Durasi</th>
        <th>Harga/Hari</th><th>Total</th><th>Status</th>
      </tr>
    </thead>
    <tbody>
      @foreach($data as $s)
        <tr>
          <td>#{{ $s->sewa_id }}</td>
          <td>{{ optional($s->penyewa)->name }}</td>
          <td>{{ optional($s->motor)->merk }} {{ optional($s->motor)->model }}</td>
          <td>{{ $s->tanggal_mulai }}</td>
          <td>{{ $s->tanggal_selesai }}</td>
          <td>{{ $s->lama_hari }} hari</td>
          <td>Rp {{ number_format($s->harga_harian,0,',','.') }}</td>
          <td>Rp {{ number_format($s->total_biaya,0,',','.') }}</td>
          <td>{{ $s->status }}</td>
        </tr>
      @endforeach
    </tbody>
  </table>
</body>
</html>
