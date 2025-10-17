<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Laporan Pembayaran</title>
  <style>
    body{ font-family: DejaVu Sans, sans-serif; font-size: 12px; }
    table{ width:100%; border-collapse: collapse; }
    th, td{ border:1px solid #999; padding:6px; }
    th{ background:#eee; }
    h2{ margin:0 0 10px }
  </style>
</head>
<body>
  <h2>Laporan Pembayaran</h2>
  <table>
    <thead>
      <tr>
        <th>ID</th><th>Sewa</th><th>Penyewa</th><th>Motor</th>
        <th>Metode</th><th>Nominal</th><th>Status</th><th>Paid At</th>
        <th>Admin 30%</th><th>Pemilik 70%</th>
      </tr>
    </thead>
    <tbody>
      @foreach($data as $p)
        <tr>
          <td>{{ $p->pembayaran_id }}</td>
          <td>#{{ $p->sewa_id }}</td>
          <td>{{ optional(optional($p->penyewaan)->penyewa)->name }}</td>
          <td>{{ optional(optional($p->penyewaan)->motor)->merk }} {{ optional(optional($p->penyewaan)->motor)->model }}</td>
          <td>{{ $p->method }}</td>
          <td>Rp {{ number_format($p->amount,0,',','.') }}</td>
          <td>{{ $p->status }}</td>
          <td>{{ optional($p->paid_at)->format('d/m/Y H:i') }}</td>
          <td>Rp {{ number_format($p->admin_share,0,',','.') }}</td>
          <td>Rp {{ number_format($p->pemilik_share,0,',','.') }}</td>
        </tr>
      @endforeach
    </tbody>
  </table>
</body>
</html>
