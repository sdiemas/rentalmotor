<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Riwayat Bagi Hasil</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: DejaVu Sans, sans-serif;
      font-size: 11px;
      color: #333;
      padding: 20px;
    }

    /* Header */
    .header {
      border-bottom: 2px solid #10b981;
      padding-bottom: 12px;
      margin-bottom: 20px;
    }

    .header h1 {
      font-size: 20px;
      color: #059669;
      margin-bottom: 5px;
    }

    .header p {
      font-size: 10px;
      color: #6b7280;
    }

    /* Summary */
    .summary {
      background: #f9fafb;
      padding: 10px;
      margin-bottom: 15px;
      border-left: 3px solid #10b981;
    }

    .summary-grid {
      display: table;
      width: 100%;
    }

    .summary-item {
      display: table-cell;
      padding: 5px 10px;
      text-align: center;
    }

    .summary-value {
      font-size: 14px;
      font-weight: bold;
      color: #059669;
      display: block;
    }

    .summary-label {
      font-size: 9px;
      color: #6b7280;
    }

    /* Table */
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 10px;
    }

    thead {
      background: #10b981;
    }

    th {
      color: #fff;
      font-weight: bold;
      text-align: left;
      padding: 8px;
      font-size: 10px;
    }

    tbody tr {
      border-bottom: 1px solid #e5e7eb;
    }

    tbody tr:nth-child(even) {
      background-color: #f9fafb;
    }

    td {
      padding: 7px 8px;
      font-size: 10px;
      color: #374151;
    }

    .right {
      text-align: right;
    }

    .center {
      text-align: center;
    }

    /* Empty State */
    .empty-state {
      text-align: center;
      padding: 30px;
      color: #9ca3af;
      font-style: italic;
    }

    /* Footer */
    .footer {
      margin-top: 25px;
      padding-top: 12px;
      border-top: 1px solid #e5e7eb;
      font-size: 9px;
      color: #6b7280;
      text-align: center;
    }

    /* Print Optimization */
    @media print {
      thead {
        display: table-header-group;
      }
      tr {
        page-break-inside: avoid;
      }
    }
  </style>
</head>
<body>
  <!-- Header -->
  <div class="header">
    <h1>Riwayat Bagi Hasil</h1>
    <p>Dibuat: {{ $generated_at->format('d/m/Y H:i') }} | Total: {{ count($rows) }} transaksi</p>
  </div>

  <!-- Summary -->
  @if(count($rows) > 0)
  <div class="summary">
    <div class="summary-grid">
      <div class="summary-item">
        <span class="summary-value">Rp {{ number_format(collect($rows)->sum('amount'), 0, ',', '.') }}</span>
        <span class="summary-label">Total Pembayaran</span>
      </div>
      <div class="summary-item">
        <span class="summary-value">Rp {{ number_format(collect($rows)->sum('admin_share'), 0, ',', '.') }}</span>
        <span class="summary-label">Admin (30%)</span>
      </div>
      <div class="summary-item">
        <span class="summary-value">Rp {{ number_format(collect($rows)->sum('pemilik_share'), 0, ',', '.') }}</span>
        <span class="summary-label">Pemilik (70%)</span>
      </div>
    </div>
  </div>
  @endif

  <!-- Table -->
  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>Motor</th>
        <th>Pemilik</th>
        <th class="right">Total Pembayaran</th>
        <th class="right">Admin (30%)</th>
        <th class="right">Pemilik (70%)</th>
        <th class="center">Tanggal Dibayar</th>
      </tr>
    </thead>
    <tbody>
      @forelse($rows as $r)
        <tr>
          <td>#{{ $r->pembayaran_id }}</td>
          <td>{{ optional($r->penyewaan->motor)->merk }} {{ optional($r->penyewaan->motor)->model }}</td>
          <td>{{ optional($r->penyewaan->motor->pemilik)->name ?? '-' }}</td>
          <td class="right">Rp {{ number_format($r->amount, 0, ',', '.') }}</td>
          <td class="right">Rp {{ number_format($r->admin_share, 0, ',', '.') }}</td>
          <td class="right">Rp {{ number_format($r->pemilik_share, 0, ',', '.') }}</td>
          <td class="center">{{ optional($r->paid_at)->format('d/m/Y H:i') ?? '-' }}</td>
        </tr>
      @empty
        <tr>
          <td colspan="7" class="empty-state">Tidak ada data bagi hasil</td>
        </tr>
      @endforelse
    </tbody>
  </table>

  <!-- Footer -->
  <div class="footer">
    <p>Sistem Manajemen Rental Motor - Pembagian: Admin 30% | Pemilik 70%</p>
  </div>
</body>
</html>