<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>@yield('title','Pemilik Panel')</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    /* Animations */
    .fade-in { opacity: 0; animation: fadeIn .8s ease forwards; }
    @keyframes fadeIn { to { opacity:1 } }
    .slide-in-left { transform: translateX(-100%); animation: slideInLeft .6s ease forwards; }
    @keyframes slideInLeft { to { transform: translateX(0) } }
    .scale-in { transform: scale(0.95); animation: scaleIn .4s ease forwards; }
    @keyframes scaleIn { to { transform: scale(1) } }

    /* Hover effects */
    .nav-item { transition: all .3s; position: relative; overflow: hidden; }
    .nav-item::before {
      content:''; position:absolute; left:0; top:0; height:100%; width:0;
      background: linear-gradient(90deg, rgba(99,102,241,.1), rgba(147,51,234,.1));
      transition: width .3s ease; z-index:-1;
    }
    .nav-item:hover::before { width:100%; }

    .shadow-elegant { box-shadow: 0 10px 25px -5px rgba(0,0,0,.1), 0 4px 6px -2px rgba(0,0,0,.05); }
    .btn-hover { transition: all .3s; }
    .btn-hover:hover { transform: translateY(-2px); box-shadow: 0 20px 25px -5px rgba(0,0,0,.1), 0 10px 10px -5px rgba(0,0,0,.04); }
  </style>
</head>
<body class="min-h-screen flex bg-gradient-to-br from-gray-50 to-gray-100">

  <!-- Sidebar -->
  <aside class="w-64 bg-white shadow-elegant min-h-screen slide-in-left border-r border-gray-200">
    <div class="p-6 border-b border-gray-200">
      <div class="flex items-center gap-3">
        <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-600 to-purple-600 text-white font-bold text-sm">
          PP
        </span>
        <div class="text-xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-purple-600">
          Pemilik Panel
        </div>
      </div>
    </div>
    <nav class="p-4 space-y-3 text-sm">
      <!-- Dashboard -->
      <a href="{{ route('pemilik.dashboard') }}"
         class="nav-item flex items-center gap-3 px-4 py-3 rounded-xl font-medium {{ request()->routeIs('pemilik.dashboard') ? 'bg-gradient-to-r from-indigo-500 to-purple-500 text-white shadow-lg' : 'text-gray-700 hover:text-indigo-600 hover:bg-gray-50' }}">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
        </svg>
        Dashboard
      </a>

      <!-- Motor -->
      <a href="{{ route('pemilik.motors.index') }}"
         class="nav-item flex items-center gap-3 px-4 py-3 rounded-xl font-medium {{ request()->routeIs('pemilik.motors.*') ? 'bg-gradient-to-r from-indigo-500 to-purple-500 text-white shadow-lg' : 'text-gray-700 hover:text-indigo-600 hover:bg-gray-50' }}">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
        </svg>
        Motor Saya
      </a>

      <!-- Riwayat Bagi Hasil -->
      <a href="{{ route('pemilik.reports.bagi-hasil') }}"
         class="nav-item flex items-center gap-3 px-4 py-3 rounded-xl font-medium {{ request()->routeIs('pemilik.reports*') ? 'bg-gradient-to-r from-indigo-500 to-purple-500 text-white shadow-lg' : 'text-gray-700 hover:text-indigo-600 hover:bg-gray-50' }}">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M9 17v-6h13M9 5h13M5 5v14"/>
        </svg>
        Riwayat Bagi Hasil
      </a>

      
    </nav>
  </aside>

  <!-- Main -->
  <main class="flex-1 p-8 fade-in">
    <div class="mb-8">
      <div class="flex justify-between items-center mb-6 scale-in">
        <div class="space-y-1">
          <h2 class="text-3xl font-bold text-gray-900">@yield('title')</h2>
          <div class="h-1 w-20 bg-gradient-to-r from-indigo-600 to-purple-600 rounded-full"></div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button
            class="btn-hover flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-red-500 to-red-600 text-white rounded-xl font-semibold shadow-lg hover:from-red-600 hover:to-red-700">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
            </svg>
            Logout
          </button>
        </form>
      </div>
    </div>

    <div class="bg-white rounded-2xl shadow-elegant border border-gray-200 min-h-[600px] fade-in" style="animation-delay: .2s;">
      <div class="p-8">
        @yield('content')
      </div>
    </div>
  </main>
</body>
</html>
