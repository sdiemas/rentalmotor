@extends('layouts.penyewa')

@section('title','Pesan Motor')
@section('page_title','Pesan Motor')
@section('page_description','Ajukan pemesanan rental motor sesuai kebutuhan Anda')

@section('content')
  @if ($errors->any())
    <div class="mb-4 bg-red-50 text-red-700 p-3 rounded text-sm">
      <ul class="list-disc list-inside">
        @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
      </ul>
    </div>
  @endif

  <form method="POST" action="{{ route('penyewa.penyewaan.store') }}" class="space-y-6">
    @csrf

    {{-- MOTOR + TARIF --}}
    @php
      $selected = $selectedMotorId ?? request('motor_id');
      $mTerpilih = $selected ? $motors->firstWhere('motor_id', (int)$selected) : null;
      $t = $mTerpilih?->tarif;
    @endphp

    <div class="bg-white/90 rounded-2xl border border-gray-200/50 shadow-lg p-6">
      <div class="flex items-center justify-between mb-4">
        <div>
          <h3 class="font-semibold text-gray-900">Pilih Motor</h3>
          <p class="text-sm text-gray-600">Pilih motor yang ingin Anda sewa</p>
        </div>
      </div>

      @if($selected && $mTerpilih)
        {{-- dikunci dari katalog --}}
        <input type="hidden" name="motor_id" value="{{ $mTerpilih->motor_id }}">
        <input type="text" class="w-full border rounded-xl p-4 bg-gray-50" disabled
               value="{{ $mTerpilih->merk }} — {{ $mTerpilih->no_polisi }}">
        <p class="text-xs text-gray-500 mt-2">
          Motor dikunci dari katalog. <a href="{{ route('penyewa.motor.index') }}" class="text-indigo-600 underline">Kembali ke katalog</a> jika ingin ganti.
        </p>
      @else
        <select name="motor_id" id="motor_id" class="w-full border rounded-xl p-4" required>
          <option value="">-- Pilih Motor --</option>
          @foreach($motors as $m)
            <option value="{{ $m->motor_id }}"
                    data-harian="{{ (int)optional($m->tarif)->tarif_harian }}"
                    data-mingguan="{{ (int)optional($m->tarif)->tarif_mingguan }}"
                    data-bulanan="{{ (int)optional($m->tarif)->tarif_bulanan }}">
              {{ $m->merk }} {{ $m->model }} — {{ $m->no_polisi }}
              @if($m->tarif) (Rp {{ number_format($m->tarif->tarif_harian,0,',','.') }}/hari) @endif
            </option>
          @endforeach
        </select>
      @endif

      {{-- kartu tarif --}}
      <div class="grid md:grid-cols-3 gap-3 mt-4">
        <div class="rounded-xl border p-3 bg-indigo-50">
          <div class="text-xs text-gray-500 mb-1">Harian</div>
          <div id="tarif-harian" class="text-indigo-700 font-bold">
            Rp {{ number_format((int)($t->tarif_harian ?? 0),0,',','.') }}
          </div>
        </div>
        <div class="rounded-xl border p-3 bg-indigo-50">
          <div class="text-xs text-gray-500 mb-1">Mingguan</div>
          <div id="tarif-mingguan" class="text-indigo-700 font-bold">
            Rp {{ number_format((int)($t->tarif_mingguan ?? 0),0,',','.') }}
          </div>
        </div>
        <div class="rounded-xl border p-3 bg-indigo-50">
          <div class="text-xs text-gray-500 mb-1">Bulanan</div>
          <div id="tarif-bulanan" class="text-indigo-700 font-bold">
            Rp {{ number_format((int)($t->tarif_bulanan ?? 0),0,',','.') }}
          </div>
        </div>
      </div>
    </div>

    {{-- Tanggal & Durasi --}}
    <div class="grid md:grid-cols-3 gap-6">
      <div class="bg-white/90 rounded-2xl border border-gray-200/50 shadow-lg p-6 md:col-span-1">
        <label class="block text-sm font-semibold text-gray-900 mb-3">Tanggal Mulai</label>
        <input type="date" name="tanggal_mulai" value="{{ old('tanggal_mulai') }}"
               class="w-full border rounded-xl p-4" required>
      </div>

      <div class="bg-white/90 rounded-2xl border border-gray-200/50 shadow-lg p-6 md:col-span-1">
        <label class="block text-sm font-semibold text-gray-900 mb-3">Durasi (hari)</label>
        <input type="number" min="1" name="durasi_hari" id="durasi_hari" value="{{ old('durasi_hari',1) }}"
               class="w-full border rounded-xl p-4" required>
        <p class="text-xs text-gray-500 mt-2">Tanggal selesai dihitung otomatis dari durasi.</p>
      </div>

      <div class="bg-white/90 rounded-2xl border border-gray-200/50 shadow-lg p-6 md:col-span-1">
        <label class="block text-sm font-semibold text-gray-900 mb-3">Skema Harga</label>
        <select name="plan" id="plan" class="w-full border rounded-xl p-4">
          <option value="auto" {{ old('plan')==='auto'?'selected':'' }}>Otomatis (termurah)</option>
          <option value="harian" {{ old('plan')==='harian'?'selected':'' }}>Harian</option>
          <option value="mingguan" {{ old('plan')==='mingguan'?'selected':'' }}>Mingguan (per 7 hari)</option>
          <option value="bulanan" {{ old('plan')==='bulanan'?'selected':'' }}>Bulanan (per 30 hari)</option>
        </select>
      </div>
    </div>

    {{-- Total Preview --}}
    <div class="bg-gradient-to-br from-indigo-50 to-blue-50 rounded-2xl border border-indigo-200/50 p-6">
      <div class="flex items-center justify-between">
        <div>
          <h3 class="font-semibold text-gray-900 mb-1">Perkiraan Total Biaya</h3>
          <p id="breakdown" class="text-xs text-gray-600">—</p>
        </div>
        <div class="text-right">
          <div id="total-preview" class="text-3xl font-bold gradient-text">Rp 0</div>
          <p class="text-xs text-gray-500">Total final akan diverifikasi oleh admin</p>
        </div>
      </div>
    </div>

    {{-- Actions --}}
    <div class="flex gap-4">
      <button type="submit" class="flex-1 btn-primary px-6 py-4 text-white rounded-xl font-semibold">
        + Ajukan Booking
      </button>
      <a href="{{ route('penyewa.motor.index') }}" class="px-6 py-4 bg-gray-200 rounded-xl font-semibold">
        Lihat Katalog
      </a>
    </div>
  </form>

  <script>
    (function(){
      const selMotor  = document.getElementById('motor_id');
      const durasiEl  = document.getElementById('durasi_hari');
      const planEl    = document.getElementById('plan');
      const totalEl   = document.getElementById('total-preview');
      const breakdown = document.getElementById('breakdown');

      function currentTarif() {
        // ambil tarif dari motor terpilih (kalau dikunci, ambil dari elemen kartu)
        let harian  = {{ (int)($t->tarif_harian ?? 0) }};
        let minggu  = {{ (int)($t->tarif_mingguan ?? 0) }};
        let bulan   = {{ (int)($t->tarif_bulanan ?? 0) }};

        if (selMotor) {
          const opt = selMotor.selectedOptions[0];
          if (opt) {
            const dH = parseInt(opt.dataset.harian || '0', 10);
            const dW = parseInt(opt.dataset.mingguan || '0', 10);
            const dM = parseInt(opt.dataset.bulanan || '0', 10);
            if (dH) harian = dH; if (dW) minggu = dW; if (dM) bulan = dM;
            // update kartu tampilan
            document.getElementById('tarif-harian').textContent   = 'Rp ' + (harian||0).toLocaleString('id-ID');
            document.getElementById('tarif-mingguan').textContent = 'Rp ' + (minggu||0).toLocaleString('id-ID');
            document.getElementById('tarif-bulanan').textContent  = 'Rp ' + (bulan||0).toLocaleString('id-ID');
          }
        }
        return {harian, minggu, bulan};
      }

      function calcAuto(days, t) {
        // greedy: 30-hari dulu, lalu 7-hari, sisa harian
        let d = days, b=0, w=0, h=0;
        if (t.bulan)  { b = Math.floor(d / 30); d -= b*30; }
        if (t.minggu) { w = Math.floor(d / 7);  d -= w*7;  }
        h = d;
        const total = b*t.bulan + w*t.minggu + h*t.harian;
        const text  = `${b} bln × Rp ${t.bulan.toLocaleString('id-ID')}  +  ${w} mgg × Rp ${t.minggu.toLocaleString('id-ID')}  +  ${h} hr × Rp ${t.harian.toLocaleString('id-ID')}`;
        return {total, text};
      }

      function calcTotal() {
        const t = currentTarif();
        const days = Math.max(1, parseInt(durasiEl.value || '1', 10));
        const plan = planEl.value;

        let total = 0, text='';

        if (plan === 'harian') {
          total = days * (t.harian||0);
          text  = `${days} hari × Rp ${ (t.harian||0).toLocaleString('id-ID') }`;
        } else if (plan === 'mingguan') {
          const weeks = Math.ceil(days / 7);
          total = weeks * (t.minggu||0);
          text  = `${weeks} minggu (≈${days} hari) × Rp ${ (t.minggu||0).toLocaleString('id-ID') }`;
        } else if (plan === 'bulanan') {
          const months = Math.ceil(days / 30);
          total = months * (t.bulan||0);
          text  = `${months} bulan (≈${days} hari) × Rp ${ (t.bulan||0).toLocaleString('id-ID') }`;
        } else {
          const r = calcAuto(days, t);
          total = r.total; text = 'Otomatis: ' + r.text;
        }

        totalEl.textContent = 'Rp ' + (total||0).toLocaleString('id-ID');
        breakdown.textContent = text;
      }

      selMotor?.addEventListener('change', calcTotal);
      durasiEl?.addEventListener('input', calcTotal);
      planEl?.addEventListener('change', calcTotal);
      calcTotal();
    })();
  </script>
@endsection
