<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Struk Pembayaran #{{ $p->pembayaran_id }} - RajaRental</title>
  <style>
    * { 
      font-family: 'Courier New', monospace;
      box-sizing: border-box;
    }
    
    body { 
      margin: 0;
      padding: 20px;
      background: #f8f9fa;
      font-size: 12px;
      color: #333;
      line-height: 1.4;
    }
    
    .receipt {
      max-width: 350px;
      margin: 0 auto;
      background: white;
      border: 2px dashed #ddd;
      padding: 0;
      box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }
    
    .header {
      text-align: center;
      padding: 20px 15px 15px;
      background: linear-gradient(135deg, #4f46e5, #3b82f6);
      color: white;
      position: relative;
    }
    
    .header::after {
      content: '';
      position: absolute;
      bottom: -10px;
      left: 50%;
      transform: translateX(-50%);
      width: 0;
      height: 0;
      border-left: 10px solid transparent;
      border-right: 10px solid transparent;
      border-top: 10px solid #3b82f6;
    }
    
    .logo {
      font-size: 20px;
      font-weight: bold;
      margin-bottom: 5px;
      letter-spacing: 1px;
    }
    
    .tagline {
      font-size: 10px;
      opacity: 0.9;
      margin-bottom: 10px;
    }
    
    .contact-info {
      font-size: 9px;
      opacity: 0.8;
    }
    
    .body {
      padding: 20px 15px 15px;
    }
    
    .receipt-title {
      text-align: center;
      font-size: 14px;
      font-weight: bold;
      margin-bottom: 15px;
      text-transform: uppercase;
      letter-spacing: 1px;
      border-bottom: 1px solid #eee;
      padding-bottom: 10px;
    }
    
    .receipt-id {
      text-align: center;
      font-size: 11px;
      color: #666;
      margin-bottom: 15px;
    }
    
    .status-badge {
      display: inline-block;
      padding: 4px 12px;
      border-radius: 15px;
      font-size: 10px;
      font-weight: bold;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      margin-left: 10px;
    }
    
    .paid { background: #d1fae5; color: #065f46; }
    .pending { background: #fef3c7; color: #92400e; }
    .failed { background: #fee2e2; color: #991b1b; }
    
    .section {
      margin-bottom: 15px;
    }
    
    .section-title {
      font-size: 11px;
      color: #666;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      margin-bottom: 8px;
      border-bottom: 1px dotted #ccc;
      padding-bottom: 3px;
    }
    
    .item-row {
      display: flex;
      justify-content: space-between;
      margin-bottom: 5px;
      padding: 2px 0;
    }
    
    .item-row.bold {
      font-weight: bold;
      border-top: 1px solid #eee;
      padding-top: 8px;
      margin-top: 10px;
    }
    
    .item-row.total {
      font-size: 14px;
      font-weight: bold;
      border-top: 2px solid #333;
      border-bottom: 1px solid #333;
      padding: 8px 0;
      margin: 15px 0 10px;
    }
    
    .label {
      flex: 1;
      color: #555;
    }
    
    .value {
      font-weight: bold;
      text-align: right;
    }
    
    .period-info {
      background: #f8f9fa;
      padding: 10px;
      border-radius: 5px;
      border-left: 4px solid #4f46e5;
      margin: 10px 0;
    }
    
    .period-info .item-row {
      margin-bottom: 3px;
    }
    
    .divider {
      text-align: center;
      margin: 15px 0;
      position: relative;
    }
    
    .divider::before {
      content: '';
      position: absolute;
      top: 50%;
      left: 0;
      right: 0;
      height: 1px;
      background: repeating-linear-gradient(to right, #ddd 0, #ddd 5px, transparent 5px, transparent 10px);
    }
    
    .divider span {
      background: white;
      padding: 0 10px;
      color: #666;
      font-size: 10px;
      text-transform: uppercase;
    }
    
    .footer {
      text-align: center;
      padding: 15px;
      background: #f8f9fa;
      border-top: 1px dashed #ddd;
      font-size: 10px;
      color: #666;
    }
    
    .footer-title {
      font-weight: bold;
      margin-bottom: 5px;
    }
    
    .btn {
      display: inline-block;
      padding: 10px 20px;
      background: linear-gradient(135deg, #4f46e5, #3b82f6);
      color: white;
      text-decoration: none;
      border-radius: 25px;
      font-size: 11px;
      font-weight: bold;
      margin-top: 15px;
      transition: all 0.3s;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }
    
    .btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
    }
    
    .notes {
      background: #fff9c4;
      border: 1px solid #fbbf24;
      border-radius: 5px;
      padding: 10px;
      margin: 15px 0;
      font-style: italic;
    }
    
    .watermark {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%) rotate(-45deg);
      font-size: 60px;
      color: rgba(79, 70, 229, 0.05);
      font-weight: bold;
      z-index: 0;
      pointer-events: none;
    }
    
    .receipt-content {
      position: relative;
      z-index: 1;
    }
    
    @page { 
      margin: 10mm;
      size: A5;
    }
    
    @media print {
      body {
        background: white;
        padding: 0;
      }
      .receipt {
        box-shadow: none;
        border: 1px solid #333;
        max-width: none;
      }
      .btn {
        display: none;
      }
    }
  </style>
</head>
<body>
  <div class="receipt">
    <div class="watermark">RAJARENTAL</div>
    
    <div class="receipt-content">
      <!-- Header -->
      <div class="header">
        <div class="logo">🏍️ RAJARENTAL</div>
        <div class="tagline">Solusi Rental Motor Terpercaya</div>
        <div class="contact-info">
          📞 0812-3456-7890 | 📧 info@rajarental.com<br>
          📍 Jl. Merdeka No. 123, Jakarta Pusat
        </div>
      </div>
      
      <!-- Body -->
      <div class="body">
        <div class="receipt-title">Bukti Pembayaran</div>
        
        <div class="receipt-id">
          No. Pembayaran: <strong>#{{ $p->pembayaran_id }}</strong>
          @php
            $class = $p->status === 'paid' ? 'paid' : ($p->status === 'failed' ? 'failed' : 'pending');
            $statusText = $p->status === 'paid' ? 'LUNAS' : ($p->status === 'failed' ? 'GAGAL' : 'PENDING');
          @endphp
          <span class="status-badge {{ $class }}">{{ $statusText }}</span>
        </div>
        
        <!-- Customer Info -->
        <div class="section">
          <div class="section-title">Informasi Pelanggan</div>
          <div class="item-row">
            <span class="label">Nama Penyewa:</span>
            <span class="value">{{ $sewa->penyewa->name ?? 'N/A' }}</span>
          </div>
          <div class="item-row">
            <span class="label">ID Penyewaan:</span>
            <span class="value">#{{ $sewa->sewa_id }}</span>
          </div>
          <div class="item-row">
            <span class="label">Tanggal Transaksi:</span>
            <span class="value">{{ $p->created_at ? \Carbon\Carbon::parse($p->created_at)->format('d/m/Y H:i') : '-' }}</span>
          </div>
        </div>
        
        <div class="divider"><span>Detail Sewa</span></div>
        
        <!-- Rental Details -->
        <div class="section">
          <div class="item-row">
            <span class="label">Kendaraan:</span>
            <span class="value">{{ $motor->merk ?? 'N/A' }} {{ $motor->model ?? '' }}</span>
          </div>
          <div class="item-row">
            <span class="label">Plat Nomor:</span>
            <span class="value">{{ $motor->plat_nomor ?? 'N/A' }}</span>
          </div>
        </div>
        
        <!-- Rental Period -->
        <div class="period-info">
          <div class="item-row">
            <span class="label">Tanggal Mulai:</span>
            <span class="value">{{ \Carbon\Carbon::parse($sewa->tanggal_mulai)->format('d/m/Y') }}</span>
          </div>
          <div class="item-row">
            <span class="label">Tanggal Selesai:</span>
            <span class="value">{{ \Carbon\Carbon::parse($sewa->tanggal_selesai)->format('d/m/Y') }}</span>
          </div>
          <div class="item-row bold">
            <span class="label">Durasi Sewa:</span>
            <span class="value">{{ $sewa->lama_hari }} Hari</span>
          </div>
        </div>
        
        <div class="divider"><span>Rincian Pembayaran</span></div>
        
        <!-- Payment Details -->
        <div class="section">
          <div class="item-row">
            <span class="label">Metode Pembayaran:</span>
            <span class="value">{{ strtoupper($p->method) }}{{ $p->channel ? ' - '.$p->channel : '' }}</span>
          </div>
          @if($p->paid_at)
          <div class="item-row">
            <span class="label">Dibayar Pada:</span>
            <span class="value">{{ \Carbon\Carbon::parse($p->paid_at)->format('d/m/Y H:i') }}</span>
          </div>
          @endif
          <div class="item-row">
            <span class="label">Harga Per Hari:</span>
            <span class="value">Rp {{ number_format($p->amount / $sewa->lama_hari, 0, ',', '.') }}</span>
          </div>
          <div class="item-row">
            <span class="label">Subtotal ({{ $sewa->lama_hari }} hari):</span>
            <span class="value">Rp {{ number_format($p->amount, 0, ',', '.') }}</span>
          </div>
          
          <div class="item-row total">
            <span class="label">TOTAL DIBAYAR:</span>
            <span class="value">Rp {{ number_format($p->amount, 0, ',', '.') }}</span>
          </div>
        </div>
        
        @if($p->notes)
        <div class="notes">
          <strong>Catatan:</strong><br>
          {{ $p->notes }}
        </div>
        @endif
        
        @unless(isset($pdf) && $pdf)
        <div style="text-align: center;">
          <a class="btn" href="{{ route('penyewa.pembayaran.receipt.pdf', $p->pembayaran_id) }}">
            📄 Unduh PDF
          </a>
        </div>
        @endunless
      </div>
      
      <!-- Footer -->
      <div class="footer">
        <div class="footer-title">Terima Kasih Telah Menggunakan RajaRental!</div>
        <div>Simpan struk ini sebagai bukti pembayaran yang sah</div>
        <div style="margin-top: 8px; font-size: 9px;">
          Dicetak pada: {{ now()->format('d/m/Y H:i:s') }} WIB
        </div>
        <div style="margin-top: 5px; font-size: 9px;">
          🌐 www.rajarental.com | Follow us: @rajarental
        </div>
      </div>
    </div>
  </div>
</body>
</html>