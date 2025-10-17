<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Laporan Data Motor</title>
  <style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
    h1 { font-size: 18px; margin: 0 0 6px; }
    p { margin: 0 0 6px; }
    table { width: 100%; border-collapse: collapse; margin-top: 10px; }
    th, td { border: 1px solid #ccc; padding: 6px; }
    th { background: #f2f2f2; }
  </style>
</head>
<body>
  <h1>Laporan Data Motor</h1>
  <p>Dibuat: {{ $generated_at->format('d/m/Y H:i') }}</p>

  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>Merk</th>
        <th>Model</th>
        <th>No Polisi</th>
        <th>Pemilik</th>
        <th>Status</th>
        <th>Verified</th>
        <th>Dibuat</th>
      </tr>
    </thead>
    <tbody>
      @foreach($rows as $m)
        <tr>
          <td>{{ $m->motor_id }}</td>
          <td>{{ $m->merk }}</td>
          <td>{{ $m->model }}</td>
          <td>{{ $m->no_polisi }}</td>
          <td>{{ optional($m->pemilik)->name }}</td>
          <td>{{ $m->status }}</td>
          <td>{{ $m->verified ? 'Ya' : 'Tidak' }}</td>
          <td>{{ optional($m->created_at)->format('d/m/Y H:i') }}</td>
        </tr>
      @endforeach
    </tbody>
  </table>
</body>
</html>
