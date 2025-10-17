<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login — RajaRental</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    /* Animation Classes */
    .fade-in-up {
      opacity: 0;
      transform: translateY(30px);
      transition: all 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94);
    }
    
    .fade-in-left {
      opacity: 0;
      transform: translateX(-30px);
      transition: all 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94);
    }
    
    .scale-in {
      opacity: 0;
      transform: scale(0.95);
      transition: all 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94);
    }
    
    .animate-visible {
      opacity: 1;
      transform: translateY(0) translateX(0) scale(1);
    }
    
    /* Input Focus Effects */
    .input-focus:focus {
      outline: none;
      border-color: #6366f1;
      box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
      transform: translateY(-1px);
    }
    
    /* Floating Animation */
    .float-animation {
      animation: float 6s ease-in-out infinite;
    }
    
    @keyframes float {
      0%, 100% { transform: translateY(0px); }
      50% { transform: translateY(-10px); }
    }
    
    /* Grid background */
    .bg-grid {
      background-image: radial-gradient(circle at 1px 1px, rgba(99, 102, 241, 0.15) 1px, transparent 0);
      background-size: 20px 20px;
    }
  </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-gray-50 to-blue-50 relative">
  
  <!-- Background Pattern -->
  <div class="absolute inset-0 bg-grid opacity-50"></div>
  <div class="absolute top-10 right-10 w-72 h-72 bg-indigo-200/30 rounded-full blur-3xl float-animation"></div>
  <div class="absolute bottom-10 left-10 w-96 h-96 bg-blue-200/20 rounded-full blur-3xl float-animation" style="animation-delay: -3s;"></div>

  <!-- Main Container -->
  <div class="relative z-10 min-h-screen flex">
    <!-- Left Side - Branding -->
    <div class="hidden lg:flex lg:w-1/2 bg-gradient-to-br from-indigo-600 to-blue-700 p-12 items-center justify-center relative overflow-hidden">
      <div class="absolute inset-0 bg-grid opacity-10"></div>
      <div class="relative z-10 text-white max-w-md">
        <div class="flex items-center gap-3 mb-8">
          <span class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-white/20 text-white font-bold text-lg backdrop-blur-sm">
            RR
          </span>
          <span class="text-2xl font-bold">RajaRental</span>
        </div>
        
        <h2 class="text-4xl font-bold mb-6 leading-tight">
          Selamat Datang di Masa Depan Sewa Motor
        </h2>
        
        <p class="text-lg text-indigo-100 mb-8 leading-relaxed">
          Bergabunglah dengan ribuan pengguna yang telah merasakan kemudahan dan kenyamanan layanan RajaRental.
        </p>
        
        <div class="space-y-4">
          <div class="flex items-center gap-3">
            <div class="w-8 h-8 rounded-lg bg-white/20 flex items-center justify-center">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
              </svg>
            </div>
            <span>Booking dalam hitungan detik</span>
          </div>
          <div class="flex items-center gap-3">
            <div class="w-8 h-8 rounded-lg bg-white/20 flex items-center justify-center">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
              </svg>
            </div>
            <span>Harga transparan, tanpa biaya tersembunyi</span>
          </div>
          <div class="flex items-center gap-3">
            <div class="w-8 h-8 rounded-lg bg-white/20 flex items-center justify-center">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
              </svg>
            </div>
            <span>Dukungan customer service 24/7</span>
          </div>
        </div>
      </div>
    </div>

    <!-- Right Side - Login Form -->
    <div class="flex-1 flex items-center justify-center p-6 lg:p-12">
      <div class="w-full max-w-md">
        <!-- Mobile Logo -->
        <div class="lg:hidden text-center mb-8 fade-in-up">
          <div class="inline-flex items-center gap-3 mb-4">
            <span class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-600 to-blue-700 text-white font-bold text-lg">
              RR
            </span>
            <span class="text-2xl font-bold text-gray-900">RajaRental</span>
          </div>
          <p class="text-gray-600">Masuk ke akun Anda</p>
        </div>

        <!-- Login Form -->
        <div class="bg-white rounded-3xl shadow-2xl border border-gray-100 p-8 scale-in" style="animation-delay: 0.2s;">
          <div class="hidden lg:block mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Masuk</h1>
            <p class="text-gray-600">Masukkan kredensial Anda untuk melanjutkan</p>
          </div>

          {{-- Error Messages --}}
          @if ($errors->any())
            <div class="mb-6 rounded-xl bg-red-50 border border-red-200 p-4">
              <div class="flex items-center gap-2 text-red-700 mb-2">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                </svg>
                <span class="font-medium">Terjadi kesalahan:</span>
              </div>
              <ul class="text-red-600 text-sm space-y-1">
                @foreach ($errors->all() as $error)
                  <li>• {{ $error }}</li>
                @endforeach
              </ul>
            </div>
          @endif

          <!-- Login Form -->
          <form action="{{ route('login.store') }}" method="POST" class="space-y-6">
            @csrf
            
            <!-- Email Field -->
            <div class="space-y-2">
              <label class="text-sm font-semibold text-gray-700">Email</label>
              <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                  <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/>
                  </svg>
                </div>
                <input name="email" 
                       type="email" 
                       value="{{ old('email') }}"
                       class="w-full pl-10 pr-4 py-3 rounded-xl border-2 border-gray-200 text-gray-900 placeholder-gray-500 transition-all duration-300 input-focus hover:border-gray-300" 
                       placeholder="nama@email.com" 
                       required>
              </div>
            </div>

            <!-- Password Field -->
            <div class="space-y-2">
              <label class="text-sm font-semibold text-gray-700">Password</label>
              <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                  <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                  </svg>
                </div>
                <input name="password" 
                       type="password"
                       class="w-full pl-10 pr-4 py-3 rounded-xl border-2 border-gray-200 text-gray-900 placeholder-gray-500 transition-all duration-300 input-focus hover:border-gray-300" 
                       placeholder="••••••••" 
                       required>
              </div>
            </div>

            <!-- Remember Me & Forgot Password -->
            <div class="flex items-center justify-between">
              <label class="flex items-center">
                <input type="checkbox" name="remember" class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500 focus:ring-offset-0">
                <span class="ml-2 text-sm text-gray-600">Ingat saya</span>
              </label>
              <a href="#" class="text-sm text-indigo-600 hover:text-indigo-700 font-medium">
                Lupa password?
              </a>
            </div>

            <!-- Login Button -->
            <button type="submit"
                    class="w-full bg-gradient-to-r from-indigo-600 to-blue-600 hover:from-indigo-700 hover:to-blue-700 text-white font-semibold py-3 px-6 rounded-xl transition-all duration-300 transform hover:scale-[1.02] focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 shadow-lg">
              Masuk ke Akun
            </button>
          </form>

          <!-- Divider -->
          <div class="my-8 relative">
            <div class="absolute inset-0 flex items-center">
              <div class="w-full border-t border-gray-200"></div>
            </div>
            <div class="relative flex justify-center text-sm">
              <span class="px-2 bg-white text-gray-500">atau</span>
            </div>
          </div>

          <!-- Register Link -->
          <div class="text-center space-y-4">
            <p class="text-sm text-gray-600">
              Belum punya akun RajaRental?
            </p>
            <a href="{{ route('register') }}" 
               class="w-full inline-flex items-center justify-center px-6 py-3 border-2 border-indigo-600 text-indigo-600 font-semibold rounded-xl hover:bg-indigo-50 transition-all duration-300 transform hover:scale-[1.02]">
              Daftar Sekarang
            </a>
          </div>

          <!-- Back to Home -->
          <div class="mt-8 pt-6 border-t border-gray-200 text-center">
            <a href="{{ route('home') }}" 
               class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-indigo-600 transition-colors">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
              </svg>
              Kembali ke Beranda
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      // Animate elements on load
      setTimeout(() => {
        document.querySelectorAll('.fade-in-up, .fade-in-left, .scale-in').forEach(el => {
          el.classList.add('animate-visible');
        });
      }, 100);

      // Enhanced input focus effects
      const inputs = document.querySelectorAll('input[type="email"], input[type="password"]');
      inputs.forEach(input => {
        input.addEventListener('focus', function() {
          this.closest('div').classList.add('transform', 'scale-[1.02]');
        });
        
        input.addEventListener('blur', function() {
          this.closest('div').classList.remove('transform', 'scale-[1.02]');
        });
      });

      // Auto-hide error messages after 10 seconds
      const errorDiv = document.querySelector('.bg-red-50');
      if (errorDiv) {
        setTimeout(() => {
          errorDiv.style.transition = 'opacity 0.5s ease-out';
          errorDiv.style.opacity = '0';
          setTimeout(() => errorDiv.remove(), 500);
        }, 10000);
      }
    });
  </script>

</body>
</html>