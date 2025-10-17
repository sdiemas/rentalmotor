<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>RajaRental — Sewa Motor Terpercaya</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    /* Scroll Animation Classes */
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
    
    .fade-in-right {
      opacity: 0;
      transform: translateX(30px);
      transition: all 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94);
    }
    
    .scale-in {
      opacity: 0;
      transform: scale(0.9);
      transition: all 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94);
    }
    
    .animate-visible {
      opacity: 1;
      transform: translateY(0) translateX(0) scale(1);
    }
    
    /* Staggered animation delays */
    .animate-delay-200 { transition-delay: 0.2s; }
    .animate-delay-400 { transition-delay: 0.4s; }
    .animate-delay-600 { transition-delay: 0.6s; }
    
    /* Smooth scroll behavior */
    html {
      scroll-behavior: smooth;
    }
    
    /* Grid background animation */
    @keyframes grid-move {
      0% { transform: translate(0, 0); }
      100% { transform: translate(20px, 20px); }
    }
    
    .bg-grid-animated {
      animation: grid-move 20s linear infinite;
    }
    
    /* Header scroll effect */
    .header-scrolled {
      backdrop-filter: blur(20px);
      background: rgba(255, 255, 255, 0.95);
    }
  </style>
</head>
<body class="bg-gray-50 text-gray-900">
  
  <!-- NAVIGATION -->
  <header id="header" class="sticky top-0 z-30 bg-white/90 backdrop-blur-md border-b border-gray-200 shadow-sm transition-all duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex items-center justify-between h-16">
        <a href="{{ route('home') }}" class="flex items-center gap-3 font-bold text-lg">
          <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-600 to-purple-600 text-white font-bold text-sm">
            RR
          </span>
          <span class="text-gray-900">RajaRental</span>
        </a>
        
        <nav class="hidden md:flex items-center gap-8">
          <a href="#fitur" class="text-sm font-medium text-gray-700 hover:text-indigo-600 transition-colors">Fitur</a>
          <a href="#harga" class="text-sm font-medium text-gray-700 hover:text-indigo-600 transition-colors">Harga</a>
          <a href="#kontak" class="text-sm font-medium text-gray-700 hover:text-indigo-600 transition-colors">Kontak</a>
          <a href="{{ route('login') }}"
             class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-5 py-2.5 text-white text-sm font-semibold hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition-all transform hover:scale-105">
            Masuk
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
            </svg>
          </a>
        </nav>
      </div>
    </div>
  </header>

  <!-- HERO SECTION -->
  <section class="relative overflow-hidden bg-gradient-to-b from-white to-gray-50">
    <div class="absolute inset-0 bg-grid-gray-100/50 bg-[size:20px_20px] opacity-30 bg-grid-animated"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="pt-20 pb-16 lg:pt-24 lg:pb-20">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
          
          <!-- Hero Content -->
          <div class="space-y-8 fade-in-left animate-visible">
            <div class="space-y-4">
              <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold leading-tight">
                Sewa Motor 
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-purple-600">
                  Mudah & Cepat
                </span>
              </h1>
              <p class="text-lg md:text-xl text-gray-600 leading-relaxed max-w-lg">
                Pilih motor favorit, booking dalam hitungan detik, dan nikmati perjalananmu. 
                Tanpa ribet, harga transparan, kualitas terjamin.
              </p>
            </div>
            
            <!-- CTA Buttons -->
            <div class="flex flex-col sm:flex-row gap-4">
              <a href="{{ route('login') }}"
                 class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-8 py-4 text-white font-semibold text-lg hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition-all transform hover:scale-105">
                Mulai Sewa Sekarang
              </a>
              <a href="#fitur" 
                 class="inline-flex items-center justify-center rounded-xl border-2 border-gray-300 px-8 py-4 font-semibold text-lg hover:bg-gray-50 hover:border-gray-400 transition-all">
                Lihat Fitur
              </a>
            </div>
            
            <!-- Stats -->
            <div class="grid grid-cols-3 gap-4 pt-4">
              <div class="rounded-2xl bg-white p-6 shadow-lg border border-gray-100 scale-in animate-visible animate-delay-200">
                <dt class="text-sm font-medium text-gray-500 uppercase tracking-wide">Armada</dt>
                <dd class="text-3xl font-bold text-gray-900 mt-1">50+</dd>
              </div>
              <div class="rounded-2xl bg-white p-6 shadow-lg border border-gray-100 scale-in animate-visible animate-delay-400">
                <dt class="text-sm font-medium text-gray-500 uppercase tracking-wide">Kota</dt>
                <dd class="text-3xl font-bold text-gray-900 mt-1">10</dd>
              </div>
              <div class="rounded-2xl bg-white p-6 shadow-lg border border-gray-100 scale-in animate-visible animate-delay-600">
                <dt class="text-sm font-medium text-gray-500 uppercase tracking-wide">Rating</dt>
                <dd class="text-3xl font-bold text-gray-900 mt-1">4.9/5</dd>
              </div>
            </div>
          </div>

          <!-- Hero Image -->
          <div class="relative fade-in-right animate-visible">
            <div class="absolute inset-0 bg-gradient-to-br from-indigo-600/20 to-purple-600/20 rounded-3xl blur-3xl"></div>
            <div class="relative rounded-3xl bg-white p-8 shadow-2xl border border-gray-200">
              <img src="{{ asset ('images/hero-image.png') }}"
                   alt="Motor RajaRental" 
                   class="rounded-2xl object-cover w-full h-80 lg:h-96">
              
              <!-- Motor Types -->
              <div class="mt-6 grid grid-cols-3 gap-4">
                <div class="rounded-xl bg-gradient-to-br from-gray-50 to-gray-100 p-4 text-center fade-in-up animate-visible animate-delay-200">
                  <div class="font-bold text-gray-900">Matic</div>
                  <div class="text-sm text-gray-600 mt-1">Hemat & Lincah</div>
                </div>
                <div class="rounded-xl bg-gradient-to-br from-gray-50 to-gray-100 p-4 text-center fade-in-up animate-visible animate-delay-400">
                  <div class="font-bold text-gray-900">Sport</div>
                  <div class="text-sm text-gray-600 mt-1">Bertenaga</div>
                </div>
                <div class="rounded-xl bg-gradient-to-br from-gray-50 to-gray-100 p-4 text-center fade-in-up animate-visible animate-delay-600">
                  <div class="font-bold text-gray-900">Manual</div>
                  <div class="text-sm text-gray-600 mt-1">Tangguh</div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- FEATURES SECTION -->
  <section id="fitur" class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center mb-16 fade-in-up">
        <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
          Kenapa Pilih RajaRental?
        </h2>
        <p class="text-xl text-gray-600 max-w-3xl mx-auto">
          Kecepatan pemesanan, harga jujur, dukungan real-time. 
          Kami hadir untuk membuat perjalanan Anda lebih mudah.
        </p>
      </div>

      <div class="grid md:grid-cols-3 gap-8">
        <div class="group rounded-3xl border-2 border-gray-200 p-8 hover:border-indigo-300 hover:shadow-xl transition-all duration-300 fade-in-up animate-delay-200">
          <div class="w-12 h-12 rounded-xl bg-indigo-100 flex items-center justify-center mb-6 transform group-hover:scale-110 transition-transform">
            <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
            </svg>
          </div>
          <h3 class="text-xl font-bold text-gray-900 mb-3">Booking Kilat</h3>
          <p class="text-gray-600 leading-relaxed">
            Pilih, jadwalkan, beres—tanpa telepon-teleponan. 
            Sistem otomatis yang memudahkan Anda.
          </p>
        </div>

        <div class="group rounded-3xl border-2 border-gray-200 p-8 hover:border-indigo-300 hover:shadow-xl transition-all duration-300 fade-in-up animate-delay-400">
          <div class="w-12 h-12 rounded-xl bg-green-100 flex items-center justify-center mb-6 transform group-hover:scale-110 transition-transform">
            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/>
            </svg>
          </div>
          <h3 class="text-xl font-bold text-gray-900 mb-3">Harga Transparan</h3>
          <p class="text-gray-600 leading-relaxed">
            Struk jelas, tanpa biaya tersembunyi. 
            Semua biaya tertera dengan jelas di awal.
          </p>
        </div>

        <div class="group rounded-3xl border-2 border-gray-200 p-8 hover:border-indigo-300 hover:shadow-xl transition-all duration-300 fade-in-up animate-delay-600">
          <div class="w-12 h-12 rounded-xl bg-purple-100 flex items-center justify-center mb-6 transform group-hover:scale-110 transition-transform">
            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192L5.636 18.364M12 2.25a9.75 9.75 0 100 19.5 9.75 9.75 0 000-19.5z"/>
            </svg>
          </div>
          <h3 class="text-xl font-bold text-gray-900 mb-3">Dukungan 24/7</h3>
          <p class="text-gray-600 leading-relaxed">
            Tim siap bantu kapan pun kamu butuh. 
            Customer service yang responsif dan profesional.
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- PRICING SECTION -->
  <section id="harga" class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center mb-16 fade-in-up">
        <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
          Paket Sewa Terbaik
        </h2>
        <p class="text-xl text-gray-600 max-w-3xl mx-auto">
          Pilih paket yang sesuai dengan kebutuhan perjalanan Anda. 
          Semua paket sudah termasuk layanan premium.
        </p>
      </div>

      <div class="grid md:grid-cols-3 gap-8">
        <!-- Basic Plan -->
        <div class="rounded-3xl border-2 border-gray-200 bg-white p-8 hover:shadow-xl transition-all duration-300 fade-in-up animate-delay-200 hover:scale-105">
          <div class="text-center mb-8">
            <h3 class="text-2xl font-bold text-gray-900 mb-2">Harian</h3>
            <div class="text-4xl font-extrabold text-gray-900 mb-1">Rp 75.000</div>
            <p class="text-gray-600">per hari</p>
          </div>
          <ul class="space-y-4 mb-8">
            <li class="flex items-center gap-3">
              <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
              </svg>
              <span class="text-gray-700">Free 1 helm standar</span>
            </li>
            <li class="flex items-center gap-3">
              <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
              </svg>
              <span class="text-gray-700">Jarak tempuh 100 km/hari</span>
            </li>
            <li class="flex items-center gap-3">
              <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
              </svg>
              <span class="text-gray-700">Customer service 24/7</span>
            </li>
          </ul>
        </div>

        <!-- Popular Plan -->
        <div class="rounded-3xl border-2 border-indigo-500 bg-white p-8 relative hover:shadow-xl transition-all duration-300 scale-105 fade-in-up animate-delay-400">
          <div class="absolute -top-4 left-1/2 transform -translate-x-1/2">
            <span class="bg-indigo-500 text-white px-6 py-2 rounded-full text-sm font-semibold animate-pulse">
              PALING POPULER
            </span>
          </div>
          <div class="text-center mb-8">
            <h3 class="text-2xl font-bold text-gray-900 mb-2">Mingguan</h3>
            <div class="text-4xl font-extrabold text-gray-900 mb-1">Rp 420.000</div>
            <p class="text-gray-600">per minggu</p>
          </div>
          <ul class="space-y-4 mb-8">
            <li class="flex items-center gap-3">
              <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
              </svg>
              <span class="text-gray-700">Free 2 helm premium</span>
            </li>
            <li class="flex items-center gap-3">
              <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
              </svg>
              <span class="text-gray-700">Jarak tempuh 800 km/minggu</span>
            </li>
            <li class="flex items-center gap-3">
              <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
              </svg>
              <span class="text-gray-700">Layanan antar-jemput</span>
            </li>
          </ul>
        </div>

        <!-- Premium Plan -->
        <div class="rounded-3xl border-2 border-gray-200 bg-white p-8 hover:shadow-xl transition-all duration-300 fade-in-up animate-delay-600 hover:scale-105">
          <div class="text-center mb-8">
            <h3 class="text-2xl font-bold text-gray-900 mb-2">Bulanan</h3>
            <div class="text-4xl font-extrabold text-gray-900 mb-1">Rp 1.500.000</div>
            <p class="text-gray-600">per bulan</p>
          </div>
          <ul class="space-y-4 mb-8">
            <li class="flex items-center gap-3">
              <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
              </svg>
              <span class="text-gray-700">Free 2 helm premium</span>
            </li>
            <li class="flex items-center gap-3">
              <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7-293a1 1 0 011.414 0z" clip-rule="evenodd"/>
              </svg>
              <span class="text-gray-700">Service rutin included</span>
            </li>
            <li class="flex items-center gap-3">
              <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
              </svg>
              <span class="text-gray-700">Asuransi comprehensive</span>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <!-- CALL TO ACTION -->
  <section class="py-20 bg-gradient-to-r from-indigo-600 to-purple-600 text-white fade-in-up">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
      <h3 class="text-3xl md:text-4xl font-bold mb-4">
        Siap Memulai Perjalanan?
      </h3>
      <p class="text-xl text-indigo-100 mb-8 max-w-2xl mx-auto">
        Login sekarang untuk melakukan pemesanan pertama Anda. 
        Nikmati kemudahan sewa motor dengan RajaRental.
      </p>
      <a href="{{ route('login') }}"
         class="inline-flex items-center justify-center rounded-xl bg-white px-8 py-4 font-bold text-lg text-indigo-700 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-indigo-600 transition-all transform hover:scale-105">
        Login Sekarang
      </a>
    </div>
  </section>

  <!-- FOOTER -->
  <footer id="kontak" class="bg-white border-t border-gray-200 fade-in-up">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
      <div class="grid md:grid-cols-4 gap-8">
        <!-- Company Info -->
        <div class="col-span-2">
          <div class="flex items-center gap-3 mb-4">
            <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-600 to-purple-600 text-white font-bold text-sm">
              RR
            </span>
            <span class="text-xl font-bold text-gray-900">RajaRental</span>
          </div>
          <p class="text-gray-600 leading-relaxed max-w-md">
            RajaRental adalah layanan sewa motor terpercaya yang mengutamakan kemudahan, 
            kenyamanan, dan kepuasan pelanggan. Perjalanan Anda adalah prioritas kami.
          </p>
        </div>

        <!-- Contact Info -->
        <div>
          <h4 class="text-lg font-semibold text-gray-900 mb-4">Hubungi Kami</h4>
          <div class="space-y-3 text-gray-600">
            <p>Email: support@rajarental.com</p>
            <p>WhatsApp: +62 812-0000-0000</p>
            <p>Telepon: (021) 123-4567</p>
          </div>
        </div>

        <!-- Address -->
        <div>
          <h4 class="text-lg font-semibold text-gray-900 mb-4">Alamat</h4>
          <p class="text-gray-600 leading-relaxed">
            Jl. Merdeka Raya No. 123<br>
            Jakarta Pusat, DKI Jakarta<br>
            Indonesia 10110
          </p>
        </div>
      </div>
      
      <!-- Bottom Footer -->
      <div class="mt-12 pt-8 border-t border-gray-200">
        <div class="flex flex-col md:flex-row justify-between items-center gap-4">
          <p class="text-gray-600 text-sm">
            © 2024 RajaRental. Semua hak dilindungi undang-undang.
          </p>
          <div class="flex gap-6 text-sm text-gray-600">
            <a href="#" class="hover:text-indigo-600 transition-colors">Syarat & Ketentuan</a>
            <a href="#" class="hover:text-indigo-600 transition-colors">Kebijakan Privasi</a>
            <a href="#" class="hover:text-indigo-600 transition-colors">FAQ</a>
          </div>
        </div>
      </div>
    </div>
  </footer>

  <!-- JavaScript untuk Scroll Animations -->
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      // Intersection Observer untuk animasi scroll
      const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
      };

      const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.classList.add('animate-visible');
          }
        });
      }, observerOptions);

      // Observe semua elemen yang memiliki class animasi
      const animatedElements = document.querySelectorAll('.fade-in-up, .fade-in-left, .fade-in-right, .scale-in');
      animatedElements.forEach(el => {
        observer.observe(el);
      });

      // Header scroll effect
      const header = document.getElementById('header');
      let lastScrollY = window.scrollY;
      
      window.addEventListener('scroll', () => {
        const currentScrollY = window.scrollY;
        
        if (currentScrollY > 100) {
          header.classList.add('header-scrolled');
        } else {
          header.classList.remove('header-scrolled');
        }
        
        lastScrollY = currentScrollY;
      });

      // Smooth scroll untuk navigation links
      document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
          e.preventDefault();
          const target = document.querySelector(this.getAttribute('href'));
          if (target) {
            const headerHeight = header.offsetHeight;
            const targetPosition = target.offsetTop - headerHeight - 20;
            
            window.scrollTo({
              top: targetPosition,
              behavior: 'smooth'
            });
          }
        });
      });

      // Parallax effect untuk hero background
      const heroSection = document.querySelector('section');
      window.addEventListener('scroll', () => {
        const scrolled = window.pageYOffset;
        const parallaxSpeed = 0.5;
        
        if (heroSection) {
          const yPos = -(scrolled * parallaxSpeed);
          heroSection.style.transform = `translateY(${yPos}px)`;
        }
      });

      // Counter animation untuk stats
      const stats = document.querySelectorAll('dd');
      const statsObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            const target = entry.target;
            const text = target.textContent;
            const number = parseInt(text.replace(/[^0-9]/g, ''));
            
            if (number) {
              animateCounter(target, 0, number, 1500);
            }
          }
        });
      }, { threshold: 0.5 });

      stats.forEach(stat => {
        statsObserver.observe(stat);
      });

      // Function untuk animate counter
      function animateCounter(element, start, end, duration) {
        let startTimestamp = null;
        const step = (timestamp) => {
          if (!startTimestamp) startTimestamp = timestamp;
          const progress = Math.min((timestamp - startTimestamp) / duration, 1);
          const current = Math.floor(progress * (end - start) + start);
          
          if (element.textContent.includes('/5')) {
            element.textContent = `${current/10}/5`;
          } else if (element.textContent.includes('+')) {
            element.textContent = `${current}+`;
          } else {
            element.textContent = current;
          }
          
          if (progress < 1) {
            window.requestAnimationFrame(step);
          }
        };
        window.requestAnimationFrame(step);
      }

      // Loading animation
      window.addEventListener('load', () => {
        document.body.classList.add('loaded');
      });

      // Mobile menu toggle (jika diperlukan di masa depan)
      const mobileMenuBtn = document.getElementById('mobile-menu-btn');
      const mobileMenu = document.getElementById('mobile-menu');
      
      if (mobileMenuBtn && mobileMenu) {
        mobileMenuBtn.addEventListener('click', () => {
          mobileMenu.classList.toggle('hidden');
        });
      }

      // Scroll progress indicator
      const scrollProgress = document.createElement('div');
      scrollProgress.className = 'fixed top-0 left-0 h-1 bg-gradient-to-r from-indigo-500 to-purple-500 z-50 transition-all duration-300';
      document.body.appendChild(scrollProgress);

      window.addEventListener('scroll', () => {
        const scrollPercent = (window.scrollY / (document.documentElement.scrollHeight - window.innerHeight)) * 100;
        scrollProgress.style.width = scrollPercent + '%';
      });

      // Typing effect untuk hero title (opsional)
      const heroTitle = document.querySelector('h1 span');
      if (heroTitle) {
        const text = heroTitle.textContent;
        heroTitle.textContent = '';
        let i = 0;
        
        const typeWriter = () => {
          if (i < text.length) {
            heroTitle.textContent += text.charAt(i);
            i++;
            setTimeout(typeWriter, 100);
          }
        };
        
        setTimeout(typeWriter, 1000);
      }
    });
  </script>

</body>
</html>