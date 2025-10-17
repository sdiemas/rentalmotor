<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Riwayat Bagi Hasil</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      padding: 20px;
      background: #f5f5f5;
      color: #333;
    }

    .container {
      max-width: 1200px;
      margin: 0 auto;
      background: white;
      padding: 30px;
      border-radius: 8px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    h2 {
      color: #2c3e50;
      margin-bottom: 20px;
      font-size: 24px;
      border-bottom: 3px solid #3498db;
      padding-bottom: 10px;
    }

    .info-section {
      margin-bottom: 20px;
      padding: 15px;
      background: #ecf0f1;
      border-radius: 5px;
      font-size: 13px;
      line-height: 1.6;
    }

    .info-section strong {
      color: #2c3e50;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      font-size: 12px;
      margin-top: 10px;
    }

    thead {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
    }

    th {
      padding: 12px 8px;
      text-align: left;
      font-weight: 600;
      text-transform: uppercase;
      font-size: 11px;
      letter-spacing: 0.5px;
    }

    td {
      padding: 10px 8px;
      border-bottom: 1px solid #e0e0e0;
    }

    tbody tr {
      transition: background-color 0.2s ease;
    }

    tbody tr:hover {
      background-color: #f8f9fa;
    }

    tbody tr:nth-child(even) {
      background-color: #fafafa;
    }

    tfoot {
      background: #2c3e50;
      color: white;
      font-weight: bold;
    }

    tfoot th {
      padding: 12px 8px;
      font-size: 13px;
    }

    .right {
      text-align: right;
    }

    .center {
      text-align: center;
    }

    .status-badge {
      display: inline-block;
      padding: 4px 10px;
      border-radius: 12px;
      font-size: 10px;
      font-weight: 600;
      text-transform: uppercase;
    }

    /* Print styles */
    @media print {
      body {
        background: white;
        padding: 0;
      }

      .container {
        box-shadow: none;
        padding: 0;
      }

      tbody tr:hover {
        background-color: transparent;
      }
    }

    @page {
      margin: 20mm;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Riwayat Bagi Hasil</h2>
    
    <div class="info-section">
      <div>
        <strong>Periode:</strong> {{ $from ?: '-' }} s/d {{ $to ?: '-' }}
      </div>
      <div style="margin-top: 5px;">
        <strong>Dicetak:</strong> {{ now()->format('d/m/Y H:i') }}
      </div>
    </div>

    <table>
      <thead>
        <tr>
          <th>Tanggal</th>
          <th>Sewa</th>
          <th>Motor</th>
          <th>No. Polisi</th>
          <th>Metode</th>
          <th class="right">Total</th>
          <th class="right">Pemilik</th>
          <th class="right">Admin</th>
          <th class="center">Status</th>
        </tr>
      </thead>
      <tbody>
        @foreach($riwayat as $r)
          <tr>
            <td>{{ $r->created_at->format('d/m/Y') }}</td>
            <td>#{{ $r->sewa_id }}</td>
            <td>{{ $r->penyewaan->motor->merk ?? '-' }} {{ $r->penyewaan->motor->model ?? '' }}</td>
            <td>{{ $r->penyewaan->motor->no_polisi ?? '-' }}</td>
            <td>{{ strtoupper($r->method) }}</td>
            <td class="right">Rp {{ number_format($r->amount,0,',','.') }}</td>
            <td class="right">Rp {{ number_format($r->pemilik_share,0,',','.') }}</td>
            <td class="right">Rp {{ number_format($r->admin_share,0,',','.') }}</td>
            <td class="center">
              <span class="status-badge">{{ strtoupper($r->status) }}</span>
            </td>
          </tr>
        @endforeach
      </tbody>
      <tfoot>
        <tr>
          <th colspan="5" class="right">TOTAL</th>
          <th class="right">Rp {{ number_format($grandTotal,0,',','.') }}</th>
          <th class="right">Rp {{ number_format($totalPemilik,0,',','.') }}</th>
          <th class="right">Rp {{ number_format($totalAdmin,0,',','.') }}</th>
          <th></th>
        </tr>
      </tfoot>
    </table>
  </div>
</body>
</html>