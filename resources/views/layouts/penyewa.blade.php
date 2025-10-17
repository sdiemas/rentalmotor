<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'Dashboard Penyewa')</title>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    .fade-in-up{opacity:0;transform:translateY(20px);transition:all .6s cubic-bezier(.25,.46,.45,.94)}
    .fade-in-left{opacity:0;transform:translateX(-20px);transition:all .6s cubic-bezier(.25,.46,.45,.94)}
    .scale-in{opacity:0;transform:scale(.95);transition:all .6s cubic-bezier(.25,.46,.45,.94)}
    .animate-visible{opacity:1;transform:translateY(0) translateX(0) scale(1)}
    .header-scrolled{backdrop-filter:blur(20px);background:rgba(255,255,255,.95)}
    .gradient-bg{background:linear-gradient(135deg,#4f46e5,#3b82f6)}
    .gradient-text{background:linear-gradient(135deg,#4f46e5,#3b82f6);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text}
    @keyframes grid-move{0%{transform:translate(0,0)}100%{transform:translate(20px,20px)}}
    .bg-grid-animated{background-image:radial-gradient(circle at 1px 1px, rgba(79,70,229,.15) 1px, transparent 0);background-size:20px 20px;animation:grid-move 20s linear infinite}
    .card-hover{transition:all .3s cubic-bezier(.4,0,.2,1)}
    .card-hover:hover{transform:translateY(-4px);box-shadow:0 20px 25px -5px rgba(0,0,0,.1),0 10px 10px -5px rgba(0,0,0,.04)}
    .btn-primary{background:linear-gradient(135deg,#4f46e5,#3b82f6);transition:all .3s ease}
    .btn-primary:hover{transform:translateY(-2px);box-shadow:0 10px 20px rgba(79,70,229,.3)}
    .sidebar-active{background:linear-gradient(135deg,rgba(79,70,229,.1),rgba(59,130,246,.1));border-color:#4f46e5;color:#4f46e5;font-weight:600}
    ::-webkit-scrollbar{width:6px}::-webkit-scrollbar-track{background:#f1f5f9}::-webkit-scrollbar-thumb{background:linear-gradient(135deg,#4f46e5,#3b82f6);border-radius:3px}
    .loading-spinner{animation:spin 1s linear infinite}@keyframes spin{from{transform:rotate(0)}to{transform:rotate(360deg)}}
  </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-gray-50 via-blue-50 to-indigo-50 relative">
  <div class="fixed inset-0 bg-grid-animated opacity-30 pointer-events-none"></div>
  <div class="fixed top-10 right-10 w-72 h-72 bg-indigo-200/20 rounded-full blur-3xl animate-pulse"></div>
  <div class="fixed bottom-10 left-10 w-96 h-96 bg-blue-200/20 rounded-full blur-3xl animate-pulse" style="animation-delay:-3s"></div>

  <!-- Header -->
  <header id="header" class="sticky top-0 z-30 bg-white/90 backdrop-blur-md border-b border-gray-200/50 shadow-sm transition-all duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex items-center justify-between h-16">
        <a href="{{ route('penyewa.dashboard') }}" class="flex items-center gap-3 font-bold text-lg group">
          <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl gradient-bg text-white font-bold text-sm group-hover:scale-110 transition-transform duration-300">RR</span>
          <span class="text-gray-900 group-hover:text-indigo-600 transition-colors">RajaRental <span class="text-sm font-normal text-gray-500">— Dashboard</span></span>
        </a>

        <nav class="hidden md:flex items-center gap-2">
          <a href="{{ route('penyewa.dashboard') }}" class="px-4 py-2 rounded-xl text-sm font-medium transition-all duration-300 {{ request()->routeIs('penyewa.dashboard') ? 'sidebar-active' : 'hover:bg-gray-100 hover:text-indigo-600' }}">Dashboard</a>
          <a href="{{ route('penyewa.penyewaan.index') }}" class="px-4 py-2 rounded-xl text-sm font-medium transition-all duration-300 {{ request()->routeIs('penyewa.penyewaan.*') ? 'sidebar-active' : 'hover:bg-gray-100 hover:text-indigo-600' }}">Penyewaan Saya</a>
          <a href="{{ route('penyewa.motor.index') }}" class="px-4 py-2 rounded-xl text-sm font-medium transition-all duration-300 {{ request()->routeIs('penyewa.motor.*') ? 'sidebar-active' : 'hover:bg-gray-100 hover:text-indigo-600' }}">Katalog Motor</a>
        </nav>

        <div class="flex items-center gap-3">
          <div class="hidden sm:block text-right">
            <div class="text-sm font-medium text-gray-900">{{ auth()->user()->name ?? 'Pengguna' }}</div>
            <div class="text-xs text-gray-500">Penyewa</div>
          </div>
          <div class="w-10 h-10 rounded-xl gradient-bg flex items-center justify-center text-white font-semibold">
            {{ substr(auth()->user()->name ?? 'P',0,1) }}
          </div>
          <form action="{{ route('logout') }}" method="POST">@csrf
            <button type="submit" class="px-4 py-2 text-sm rounded-xl bg-red-500 text-white hover:bg-red-600 transition-colors duration-300 font-medium">Logout</button>
          </form>
        </div>
      </div>
    </div>
  </header>

  <!-- Main -->
  <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
      <!-- Sidebar -->
      <aside class="lg:col-span-3">
        <div class="bg-white/80 backdrop-blur-sm rounded-2xl border border-gray-200/50 shadow-lg p-6 card-hover fade-in-left">
          <h2 class="font-bold text-lg gradient-text mb-6">Menu Navigasi</h2>
          <nav class="space-y-2">
            <a href="{{ route('penyewa.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-all duration-300 {{ request()->routeIs('penyewa.dashboard') ? 'sidebar-active' : 'hover:bg-gray-100 hover:text-indigo-600' }}">Dashboard</a>
            <a href="{{ route('penyewa.penyewaan.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-all duration-300 {{ request()->routeIs('penyewa.penyewaan.*') ? 'sidebar-active' : 'hover:bg-gray-100 hover:text-indigo-600' }}">Penyewaan Saya</a>
            <a href="{{ route('penyewa.motor.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-all duration-300 {{ request()->routeIs('penyewa.motor.*') ? 'sidebar-active' : 'hover:bg-gray-100 hover:text-indigo-600' }}">Katalog Motor</a>
          </nav>

          <div class="mt-8 p-4 bg-gradient-to-br from-indigo-50 to-blue-50 rounded-xl border border-indigo-200/50">
            <div class="flex items-center gap-3 mb-3">
              <div class="w-12 h-12 rounded-xl gradient-bg flex items-center justify-center text-white font-bold">
                {{ substr(auth()->user()->name ?? 'P',0,1) }}
              </div>
              <div>
                <div class="font-semibold text-gray-900">{{ auth()->user()->name ?? 'Pengguna' }}</div>
                <div class="text-xs text-gray-500">Member Penyewa</div>
              </div>
            </div>
            <div class="text-xs text-gray-600">
              Bergabung sejak: {{ optional(auth()->user()->created_at)->format('M Y') ?? 'N/A' }}
            </div>
          </div>
        </div>

        @if(session('success'))
          <div class="mt-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl shadow-sm fade-in-up">
            <div class="flex items-center gap-2">
              <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
              <span class="font-medium">{{ session('success') }}</span>
            </div>
          </div>
        @endif

        @if($errors->any())
          <div class="mt-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl shadow-sm fade-in-up">
            <div class="flex items-start gap-2">
              <svg class="w-5 h-5 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
              <div>
                <div class="font-medium mb-2">Terjadi kesalahan:</div>
                <ul class="text-sm space-y-1">@foreach($errors->all() as $error)<li>• {{ $error }}</li>@endforeach</ul>
              </div>
            </div>
          </div>
        @endif
      </aside>

      <!-- Content -->
      <main class="lg:col-span-9">
        <div class="bg-white/80 backdrop-blur-sm rounded-2xl border border-gray-200/50 shadow-lg p-6 mb-8 card-hover scale-in">
          <div class="flex items-center justify-between">
            <div>
              <h1 class="text-2xl font-bold gradient-text mb-2">@yield('page_title','Dashboard Penyewa')</h1>
              <p class="text-gray-600">@yield('page_description','Kelola aktivitas penyewaan motor Anda dengan mudah')</p>
            </div>
            <div class="hidden md:flex items-center gap-3">
              <div class="text-right">
                <div class="text-sm font-semibold text-gray-900">{{ now()->format('l') }}</div>
                <div class="text-xs text-gray-500">{{ now()->format('d M Y') }}</div>
              </div>
              <div class="w-12 h-12 rounded-xl gradient-bg flex items-center justify-center text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2z"/></svg>
              </div>
            </div>
          </div>
        </div>

        <div class="bg-white/80 backdrop-blur-sm rounded-2xl border border-gray-200/50 shadow-lg p-6 card-hover fade-in-up">
          @yield('content')
        </div>

        @hasSection('quick_actions')
          <div class="mt-8">
            <h3 class="text-lg font-semibold gradient-text mb-4">Aksi Cepat</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">@yield('quick_actions')</div>
          </div>
        @endif
      </main>
    </div>
  </div>

  <!-- Footer -->
  <footer class="relative z-10 mt-16 bg-white/80 backdrop-blur-sm border-t border-gray-200/50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <div class="grid md:grid-cols-3 gap-8">
        <div>
          <div class="flex items-center gap-3 mb-4">
            <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg gradient-bg text-white font-bold text-sm">RR</span>
            <span class="font-bold text-gray-900">RajaRental</span>
          </div>
          <p class="text-sm text-gray-600">Solusi rental motor terpercaya dengan layanan terbaik dan harga kompetitif.</p>
        </div>
        <div>
          <h4 class="font-semibold text-gray-900 mb-3">Menu Utama</h4>
          <div class="space-y-2 text-sm">
            <a href="{{ route('penyewa.dashboard') }}" class="block text-gray-600 hover:text-indigo-600">Dashboard</a>
            <a href="{{ route('penyewa.penyewaan.index') }}" class="block text-gray-600 hover:text-indigo-600">Penyewaan Saya</a>
            <a href="{{ route('penyewa.motor.index') }}" class="block text-gray-600 hover:text-indigo-600">Katalog Motor</a>
          </div>
        </div>
        <div>
          <h4 class="font-semibold text-gray-900 mb-3">Butuh Bantuan?</h4>
          <div class="space-y-2 text-sm text-gray-600">
            <p>Email: support@rajarental.com</p>
            <p>WhatsApp: +62 812-0000-0000</p>
            <p>Jam Layanan: 24/7</p>
          </div>
        </div>
      </div>
      <div class="mt-8 pt-6 border-top border-gray-200/50">
        <div class="flex flex-col md:flex-row justify-between items-center gap-4 text-sm text-gray-600">
          <p>© 2024 RajaRental. Semua hak dilindungi undang-undang.</p>
          <div class="flex gap-4">
            <a href="#" class="hover:text-indigo-600">Syarat & Ketentuan</a>
            <a href="#" class="hover:text-indigo-600">Privasi</a>
            <a href="#" class="hover:text-indigo-600">FAQ</a>
          </div>
        </div>
      </div>
    </div>
  </footer>

  <!-- Scripts -->
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      // animasi on-load
      setTimeout(() => {
        document.querySelectorAll('.fade-in-up, .fade-in-left, .scale-in')
          .forEach(el => el.classList.add('animate-visible'));
      }, 100);

      // header blur on scroll
      const header = document.getElementById('header');
      window.addEventListener('scroll', () => {
        header.classList.toggle('header-scrolled', window.scrollY > 50);
      });

      // ====== FIX: loading button hanya saat form submit sukses ======
      document.querySelectorAll('form').forEach(form => {
        form.addEventListener('submit', function () {
          const btn = this.querySelector('button[type="submit"]');
          if (btn && !btn.disabled) {
            btn.dataset.original = btn.innerHTML;
            btn.innerHTML =
              '<svg class="loading-spinner w-4 h-4 mr-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">' +
              '<circle cx="12" cy="12" r="10" stroke-width="4" class="opacity-25"></circle>' +
              '<path d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z" class="opacity-75"></path>' +
              '</svg>Memuat...';
            btn.disabled = true;
          }
        });
      });

      // kembalikan tombol jika ada navigasi back (mis. validasi gagal)
      window.addEventListener('pageshow', function (e) {
        if (e.persisted) {
          document.querySelectorAll('button[disabled]').forEach(b => {
            if (b.dataset.original) b.innerHTML = b.dataset.original;
            b.disabled = false;
          });
        }
      });
    });
  </script>

  @stack('scripts')
</body>
</html>
