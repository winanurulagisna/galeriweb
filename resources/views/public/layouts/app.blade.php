<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SMKN 4 KOTA BOGOR')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <!-- Tailwind CSS (CDN) -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- GLightbox CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/mcstudios/glightbox/dist/css/glightbox.min.css">
    
    <!-- Moment.js for time formatting -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.4/moment.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.4/locale/id.min.js"></script>
    
         <!-- Custom styles -->
     <style>
         .hero-slider-container {
             height: 280px;
             position: relative;
             overflow: hidden;
         }
         .slider-image {
             transition: opacity 1s ease-in-out;
         }
         .slider-overlay {
             background: rgba(0, 0, 0, 0.4);
         }
         
         /* Dropdown styles */
         .group:hover .group-hover\:opacity-100 {
             opacity: 1;
         }
         .group:hover .group-hover\:visible {
             visibility: visible;
         }
         
         /* Mobile menu transitions */
         #mobile-menu {
             transition: all 0.3s ease;
         }
         
         /* Ensure dropdowns are above other content */
         .z-50 {
             z-index: 50;
         }
         
         /* Responsive slider */
         @media (max-width: 768px) {
             .hero-slider-container {
                 height: 220px;
             }
         }
         
         @media (max-width: 480px) {
             .hero-slider-container {
                 height: 180px;
             }
         }
         
         /* Global Search Modal Styles - Clean & Modern */
         .search-modal {
             backdrop-filter: blur(12px);
             background: rgba(0, 0, 0, 0.4);
         }
         .search-container {
             background: #ffffff;
             border: 1px solid #e5e7eb;
             box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
             border-radius: 16px;
         }
         .search-input {
             background: #f9fafb;
             border: 1px solid #d1d5db;
             transition: all 0.2s ease;
             border-radius: 12px;
         }
         .search-input:focus {
             border-color: #3b82f6;
             box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
             background: #ffffff;
         }
         .search-result {
             transition: all 0.2s ease;
             border: 1px solid #f3f4f6;
             border-radius: 12px;
             background: #ffffff;
         }
         .search-result:hover {
             transform: translateY(-1px);
             box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
             border-color: #e5e7eb;
         }
         .search-result-icon {
             transition: all 0.2s ease;
         }
         .search-result:hover .search-result-icon {
             transform: scale(1.05);
         }
         .search-loading {
             animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
         }
         .search-empty {
             animation: fadeInUp 0.4s ease-out;
         }
         @keyframes fadeInUp {
             from { opacity: 0; transform: translateY(16px); }
             to { opacity: 1; transform: translateY(0); }
         }
         .search-result-item {
             animation: slideInUp 0.3s ease-out;
             animation-fill-mode: both;
         }
         .search-result-item:nth-child(1) { animation-delay: 0.05s; }
         .search-result-item:nth-child(2) { animation-delay: 0.1s; }
         .search-result-item:nth-child(3) { animation-delay: 0.15s; }
         .search-result-item:nth-child(4) { animation-delay: 0.2s; }
         .search-result-item:nth-child(5) { animation-delay: 0.25s; }
         @keyframes slideInUp {
             from { opacity: 0; transform: translateY(20px); }
             to { opacity: 1; transform: translateY(0); }
         }
         
         /* Search highlight - subtle */
         mark {
             background: #fef3c7;
             color: #92400e;
             font-weight: 500;
             padding: 0.125rem 0.25rem;
             border-radius: 4px;
         }
         
         /* Search suggestion buttons - clean */
         .search-suggestion-btn {
             transition: all 0.2s ease;
             border-radius: 8px;
         }
         
         .search-suggestion-btn:hover {
             transform: translateY(-1px);
             box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
         }
         
         /* Clean search header */
         .search-header {
             background: #f8fafc;
             border-bottom: 1px solid #e5e7eb;
         }
         
         /* Clean search results counter */
         .search-counter {
             background: #f8fafc;
             border: 1px solid #e5e7eb;
             border-radius: 8px;
         }
         
         /* Clean category headers */
         .search-category-header {
             color: #6b7280;
             font-weight: 500;
         }
         
         /* Clean top results section */
         .search-top-results {
             background: #fefce8;
             border: 1px solid #fde047;
             border-radius: 8px;
         }
        
        /* Scoped Navbar Styles (only affect header) */
        .site-header { background: transparent; z-index: 9999; }
        .site-header .topbar { background-color: #26658c; color: #e8f4ff; }
        .site-header .topbar a { color: #e8f4ff; }
        .site-header .topbar a:hover { color: #ffffff; }
        .site-header .main-nav { background: linear-gradient(180deg, #033e66 0%, #023859 100%); backdrop-filter: saturate(120%); }
        .site-header .nav-link { position: relative; color: #ffffff; padding: 0.75rem 0.5rem; display: inline-flex; align-items: center; font-size: 0.8125rem; }
        .site-header .nav-link::after { content: ""; position: absolute; left: 0.5rem; right: 0.5rem; bottom: .6rem; height: 2px; background: linear-gradient(90deg,#aee1ff,transparent); transform: scaleX(0); transform-origin: left; transition: transform .25s ease; border-radius: 2px; }
        .site-header .nav-link:hover::after, .site-header .nav-link.active::after { transform: scaleX(1); }
        .site-header .nav-link:hover, .site-header .nav-link.active { color: #d8f1ff; }
        .site-header .dropdown-panel { box-shadow: 0 18px 36px rgba(2,56,89,0.28); border: 1px solid rgba(2,56,89,0.15); }

        /* Clean search pill */
        .site-header .search-pill { position: relative; display: inline-flex; align-items: center; border-radius: 9999px; height: 32px; padding: 0 1.5rem 0 1.3rem; background: #ffffff; border: 1px solid #dbeafe; box-shadow: 0 1px 2px rgba(15,23,42,0.06); }
        .site-header .search-pill:hover { border-color: #bfdbfe; box-shadow: 0 2px 8px rgba(2,56,89,0.12); }
        .site-header .search-icon { position: absolute; left: .5rem; top: 50%; transform: translateY(-50%); color: #64748b; font-size: 0.75rem; }
        .site-header .search-input { background: transparent; border: none; color: #0f172a; width: 8rem; font-size: 0.875rem; }
        .site-header .search-input::placeholder { color: #64748b; opacity: .9; }
        .site-header .search-input:focus { outline: none; }
        .site-header .search-kbd { position: absolute; right: .6rem; top: 50%; transform: translateY(-50%); opacity: .85; color: #475569; }

        .site-header .icon-btn { color: #ffffff; }
        .site-header .icon-btn:hover { color: #aee1ff; }
        .site-header .login-btn { background: linear-gradient(180deg,#1fb6ff,#0091d5); color: #ffffff; padding: 0.4rem 0.75rem; border-radius: 0.5rem; font-weight: 600; font-size: 0.8125rem; box-shadow: 0 4px 12px rgba(0,145,213,.2); }
        .site-header .login-btn:hover { filter: brightness(1.05); }
        .site-header .mobile-menu { background-color: #023859; }
        .site-header .mobile-link { color: #ffffff; }
        .site-header .mobile-link:hover { background-color: rgba(255,255,255,0.08); color: #aee1ff; }
     </style>
    
    @yield('styles')
</head>
<body class="bg-gray-50">
    <!-- Header -->
    <header class="site-header shadow-sm sticky top-0 z-50">
        
        
        <!-- Main Navigation -->
        <nav class="main-nav">
            <div class="container mx-auto px-4">
                <div class="flex items-center justify-between">
                    <!-- Desktop Menu -->
                    <div class="hidden md:flex items-center space-x-6">
                        <!-- Inline Logo + Text (Desktop) -->
                        <a href="/" class="flex items-center mr-2">
                            <img src="{{ asset('images/LOGO.png') }}" 
                                 alt="SMKN 4 KOTA BOGOR Logo" 
                                 class="h-8 w-8 object-cover rounded-lg mr-2"
                                 onerror="this.src='https://via.placeholder.com/32x32/26658c/FFFFFF?text=SMK4&font=bold'">
                            <div class="leading-tight">
                                <div class="text-white font-bold text-[11px]">SMKN 4 KOTA BOGOR</div>
                                <div class="text-white/80 text-[9px]">Mencetak Generasi Cerdas dan Berkarakter</div>
                            </div>
                        </a>
                        <a href="/" class="nav-link transition duration-300 {{ request()->is('/') ? 'active' : '' }}">Home</a>

                        <!-- Galeri Link -->
                        <a href="/gallery" class="nav-link transition duration-300 {{ request()->is('gallery*') ? 'active' : '' }}">Galeri</a>
                        
                        <!-- Berita Link -->
                        <a href="{{ route('berita.index') }}" class="nav-link transition duration-300 {{ request()->is('berita*') ? 'active' : '' }}">Berita Sekolah</a>

                        <!-- Agenda Link -->
                        <a href="{{ route('agenda.index') }}" class="nav-link transition duration-300 {{ request()->is('agenda*') ? 'active' : '' }}">Agenda</a>

                        <a href="/profil" class="nav-link transition duration-300 {{ request()->is('profil*') ? 'active' : '' }}">Tentang Sekolah</a>
                    </div>

                    <!-- Mobile Logo + Menu Button -->
                    <a href="/" class="md:hidden py-2 mr-2 flex items-center">
                        <img src="{{ asset('images/LOGO.png') }}" 
                             alt="SMKN 4 KOTA BOGOR Logo" 
                             class="h-8 w-8 object-cover rounded-lg"
                             onerror="this.src='https://via.placeholder.com/32x32/26658c/FFFFFF?text=SMK4&font=bold'">
                    </a>
                    <div class="md:hidden">
                        <button id="mobile-menu-button" type="button" aria-controls="mobile-menu" aria-expanded="false" class="icon-btn focus:outline-none relative z-[10000] pointer-events-auto" style="touch-action: manipulation;">
                            <i class="fas fa-bars text-2xl"></i>
                        </button>
                    </div>

                    <!-- Desktop Right Side -->
                    <div class="hidden md:flex items-center space-x-4 py-2">
                        <!-- Search Box -->
                        <div class="search-pill cursor-pointer" onclick="openSearchModal()">
                            <i class="fas fa-search search-icon"></i>
                            <input type="text" id="searchInput" placeholder="Cari..." class="search-input" readonly>
                            <div class="search-kbd hidden lg:block">
                                <kbd class="px-1 py-0.5 bg-slate-100 border border-slate-200 text-slate-600 rounded text-[10px]">⌘K</kbd>
                            </div>
                        </div>

                        <!-- User Dropdown Component -->
                        @include('components.user-dropdown')
                    </div>
                </div>

                <!-- Mobile Menu -->
                <div id="mobile-menu" class="md:hidden hidden w-full">
                    <div class="mobile-menu px-2 pt-2 pb-3 space-y-1 rounded-md mt-2 shadow-lg max-h-[70vh] overflow-y-auto">
                        <a href="/" class="mobile-link block px-3 py-2 rounded-md {{ request()->is('/') ? 'bg-white/10' : '' }}">
                            <i class="fas fa-home mr-2"></i>Home
                        </a>

                        <!-- Mobile Galeri -->
                        <a href="/gallery" class="mobile-link block px-3 py-2 rounded-md {{ request()->is('gallery*') ? 'bg-white/10' : '' }}">
                            <i class="fas fa-images mr-2"></i>Galeri
                        </a>
                        
                        <!-- Mobile Berita -->
                        <a href="{{ route('berita.index') }}" class="mobile-link block px-3 py-2 rounded-md {{ request()->is('berita*') ? 'bg-white/10' : '' }}">
                            <i class="fas fa-newspaper mr-2"></i>Berita Sekolah
                        </a>

                        <!-- Mobile Agenda -->
                        <a href="{{ route('agenda.index') }}" class="mobile-link block px-3 py-2 rounded-md {{ request()->is('agenda*') ? 'bg-white/10' : '' }}">
                            <i class="fas fa-calendar-alt mr-2"></i>Agenda
                        </a>

                        <a href="/profil" class="mobile-link block px-3 py-2 rounded-md {{ request()->is('profil*') ? 'bg-white/10' : '' }}">
                            <i class="fas fa-info-circle mr-2"></i>Tentang Sekolah
                        </a>

                        <!-- Mobile Search -->
                        <div class="px-3 py-2">
                            <div class="search-pill w-full" onclick="openSearchModal()">
                                <i class="fas fa-search search-icon"></i>
                                <input type="text" id="mobileSearchInput" placeholder="Cari..." class="search-input w-full" readonly>
                            </div>
                        </div>

                        <!-- Mobile Auth -->
                        @auth
                            <div class="px-3 py-2 border-t border-white/10 mt-2 pt-2">
                                <div class="flex items-center gap-3 mb-3">
                                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-cyan-400 to-blue-600 flex items-center justify-center text-white font-bold">
                                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                    </div>
                                    <div class="flex-1">
                                        <p class="text-white font-semibold text-sm">{{ auth()->user()->name }}</p>
                                        <p class="text-white/70 text-xs">{{ auth()->user()->email }}</p>
                                    </div>
                                </div>
                                @if(!auth()->user()->hasVerifiedEmail())
                                    <a href="{{ route('verification.notice') }}" class="mobile-link block px-3 py-2 rounded-md bg-yellow-500/20 text-yellow-300 text-sm mb-2">
                                        <i class="fas fa-exclamation-triangle mr-2"></i>Verifikasi Email
                                    </a>
                                @endif
                            </div>
                            <a href="{{ route('home') }}#my-comments" class="mobile-link block px-3 py-2 rounded-md">
                                <i class="fas fa-comment mr-2"></i>Komentar Saya
                            </a>
                            <a href="{{ route('home') }}#my-downloads" class="mobile-link block px-3 py-2 rounded-md">
                                <i class="fas fa-download mr-2"></i>Unduhan Saya
                            </a>
                            <form method="POST" action="{{ route('logout') }}" class="block">
                                @csrf
                                <button type="submit" class="mobile-link w-full text-left px-3 py-2 rounded-md text-red-300">
                                    <i class="fas fa-sign-out-alt mr-2"></i>Keluar
                                </button>
                            </form>
                        @else
                            <div class="px-3 py-2 border-t border-white/10 mt-2 pt-2 space-y-2">
                                <a href="{{ route('login') }}" class="block w-full text-center px-3 py-1.5 text-xs text-white border border-white/30 rounded-lg hover:bg-white/10 transition-all">
                                    Masuk
                                </a>
                                <a href="{{ route('register') }}" class="block w-full text-center px-3 py-1.5 text-xs text-white bg-gradient-to-r from-cyan-500 to-blue-600 rounded-lg shadow-md hover:shadow-lg transition-all">
                                    Daftar
                                </a>
                            </div>
                        @endauth
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <!-- Notification Component -->
    @include('components.notification')

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="text-white" style="background-color:#023859;">
        <div class="container mx-auto px-3 py-4 sm:px-4 sm:py-5">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-6 lg:gap-8">
                <!-- School Info -->
                <div class="space-y-3">
                    <h3 class="text-base font-bold text-white">SMKN 4 KOTA BOGOR</h3>
                    <p class="text-gray-300 text-sm leading-relaxed">
                        Jl. Raya Tajur, Kp. Buntar RT.02/RW.08, Kel. Muara sari, Kec. Bogor Selatan, RT.03/RW.08, Muarasari, Kec. Bogor Sel., Kota Bogor, Jawa Barat 16137
                    </p>
                    
                    <!-- Google Maps Embed -->
                    <div class="w-full h-24 sm:h-28 md:h-32 lg:h-36 rounded-lg overflow-hidden shadow">
                        <iframe 
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3963.04983961244!2d106.82211897499403!3d-6.640733393353795!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69c8b16ee07ef5%3A0x14ab253dd267de49!2sSMK%20Negeri%204%20Bogor%20(Nebrazka)!5e0!3m2!1sid!2sid!4v1756719144541!5m2!1sid!2sid"
                            width="100%" 
                            height="100%" 
                            style="border:0;" 
                            allowfullscreen="" 
                            loading="lazy" 
                            referrerpolicy="no-referrer-when-downgrade"
                            title="Lokasi SMKN 4 KOTA BOGOR"
                            class="w-full h-full">
                        </iframe>
                    </div>
                    
                    <!-- Social Media Links -->
                    <div class="flex space-x-2 pt-1">
                        <a href="https://www.instagram.com/smkn4kotabogor" target="_blank" rel="noopener noreferrer" class="text-gray-300 hover:text-white transition-colors duration-300" aria-label="Instagram">
                            <i class="fab fa-instagram text-base"></i>
                        </a>
                        <a href="https://www.youtube.com/@smknegeri4bogor905" target="_blank" rel="noopener noreferrer" class="text-gray-300 hover:text-white transition-colors duration-300" aria-label="YouTube">
                            <i class="fab fa-youtube text-base"></i>
                        </a>
                        <a href="https://wa.me/6289516445505" target="_blank" rel="noopener noreferrer" class="text-gray-300 hover:text-white transition-colors duration-300" aria-label="WhatsApp">
                            <i class="fab fa-whatsapp text-base"></i>
                        </a>
                        <a href="mailto:ambertheory8@gmail.com" target="_blank" rel="noopener noreferrer" class="text-gray-300 hover:text-white transition-colors duration-300" aria-label="Email">
                            <i class="fas fa-envelope text-base"></i>
                        </a>
                    </div>
                </div>

                <!-- Contact Form -->
                <div class="space-y-3">
                    <h3 class="text-base font-bold text-white">Kirim Pesan</h3>
                    <p class="text-gray-300 text-xs">Sampaikan saran, kritik, atau pertanyaan Anda kepada kami.</p>
                    
                    <form action="{{ route('message.store') }}" method="POST" class="space-y-3" @guest onsubmit="event.preventDefault(); alert('Anda harus login terlebih dahulu untuk mengirim pesan.'); return false;" @endguest>
                        @csrf
                        <div>
                            <input type="text" 
                                   name="name" 
                                   placeholder="Nama Lengkap" 
                                   value="{{ old('name', auth()->user()->name ?? '') }}"
                                   @guest readonly @endguest
                                   class="w-full px-3 py-1.5 rounded-lg text-white placeholder-gray-100 text-sm focus:outline-none focus:ring-2 focus:ring-[#26658c] focus:border-transparent @error('name') border-red-500 focus:ring-red-500 @enderror transition-all duration-300"
                                   style="background-color:#26658c;border:1px solid #1f4f6a;">
                            @error('name')
                                <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <input type="email" 
                                   name="email" 
                                   placeholder="Email" 
                                   value="{{ old('email', auth()->user()->email ?? '') }}"
                                   @guest readonly @endguest
                                   class="w-full px-3 py-1.5 rounded-lg text-white placeholder-gray-100 text-sm focus:outline-none focus:ring-2 focus:ring-[#26658c] focus:border-transparent @error('email') border-red-500 focus:ring-red-500 @enderror transition-all duration-300"
                                   style="background-color:#26658c;border:1px solid #1f4f6a;">
                            @error('email')
                                <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <textarea name="message" 
                                      placeholder="Tulis pesan Anda di sini..." 
                                      rows="3" 
                                      @guest readonly @endguest
                                      class="w-full px-3 py-1.5 rounded-lg text-white placeholder-gray-100 text-sm focus:outline-none focus:ring-2 focus:ring-[#26658c] focus:border-transparent @error('message') border-red-500 focus:ring-red-500 @enderror transition-all duration-300 resize-none" style="background-color:#26658c;border:1px solid #1f4f6a;">{{ old('message') }}</textarea>
                            @error('message')
                                <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <!-- Optional Rating -->
                        <div>
                            <label for="rating" class="block text-gray-200 text-xs mb-1">Penilaian</label>
                            <select id="rating" name="rating" @guest disabled @endguest class="w-full px-3 py-1.5 rounded-lg text-white text-sm focus:outline-none focus:ring-2 focus:ring-[#26658c] transition-all duration-300" style="background-color:#26658c;border:1px solid #1f4f6a;">
                                <option value="" {{ old('rating') === null ? 'selected' : '' }}>Tidak ada</option>
                                <option value="5" {{ old('rating') == 5 ? 'selected' : '' }}>Keren Sekali</option>
                                <option value="4" {{ old('rating') == 4 ? 'selected' : '' }}>Bagus</option>
                            </select>
                            @error('rating')
                                <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        @auth
                        <button type="submit" class="w-full bg-[#26658c] hover:bg-[#205676] text-white font-semibold py-1.5 px-3 rounded-md text-sm transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-[#26658c] focus:ring-offset-2 focus:ring-offset-gray-800">
                            <i class="fas fa-paper-plane mr-2"></i>
                            Kirim Pesan
                        </button>
                        @else
                        <div class="relative group">
                            <button type="button" class="w-full bg-gray-500 cursor-not-allowed text-white font-semibold py-1.5 px-3 rounded-md text-sm opacity-60">
                                <i class="fas fa-lock mr-2"></i>
                                Kirim Pesan
                            </button>
                            <div class="absolute bottom-full left-1/2 transform -translate-x-1/2 mb-2 px-3 py-2 bg-gray-900 text-white text-xs rounded-lg opacity-0 group-hover:opacity-100 transition-opacity duration-200 whitespace-nowrap pointer-events-none">
                                Anda harus login terlebih dahulu untuk mengirim pesan
                                <div class="absolute top-full left-1/2 transform -translate-x-1/2 -mt-1">
                                    <div class="border-4 border-transparent border-t-gray-900"></div>
                                </div>
                            </div>
                        </div>
                        @endauth
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Copyright -->
        <div class="py-3" style="background-color:#023859;">
            <div class="container mx-auto px-4">
                <div class="flex flex-col md:flex-row justify-between items-center space-y-2 md:space-y-0">
                    <div class="text-center md:text-left">
                        <p class="text-gray-400 text-xs">&copy; 2024 SMKN 4 KOTA BOGOR. All rights reserved.</p>
                    </div>
                    <div class="flex space-x-4 text-xs text-gray-400">
                        <a href="#" class="hover:text-white transition-colors duration-300 text-[10px] md:text-xs">Privacy Policy</a>
                        <a href="#" class="hover:text-white transition-colors duration-300 text-[10px] md:text-xs">Terms of Service</a>
                        <a href="#" class="hover:text-white transition-colors duration-300 text-[10px] md:text-xs">Contact</a>
                        <a href="{{ url('login.php') }}" class="hover:text-white transition-colors duration-300 text-[10px] md:text-xs">Login Admin</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- GLightbox JS -->
    <script src="https://cdn.jsdelivr.net/gh/mcstudios/glightbox/dist/js/glightbox.min.js"></script>
    <!-- Google reCAPTCHA v2 -->
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>

    @yield('scripts')
    
    <!-- Global Search Modal -->
    <div id="searchModal" class="fixed inset-0 search-modal z-50 hidden">
        <div class="flex items-start justify-center min-h-screen pt-16 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 transition-opacity" onclick="closeSearchModal()">
                <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
            </div>
            <div class="search-container inline-block align-bottom text-left overflow-hidden transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full">
                <!-- Search Header -->
                <div class="search-header px-6 py-4">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-800">Pencarian Global</h3>
                        <button onclick="closeSearchModal()" class="text-gray-400 hover:text-gray-600 transition-colors duration-200">
                            <i class="fas fa-times text-lg"></i>
                        </button>
                    </div>
                </div>

                <!-- Search Input -->
                <div class="px-6 py-5">
                    <div class="relative">
                        <input type="text" 
                               id="globalSearchInput" 
                               placeholder="Ketik kata kunci untuk mencari..." 
                               class="search-input w-full px-4 py-3 pl-12 text-gray-900 focus:outline-none"
                               autocomplete="off">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fas fa-search text-gray-400"></i>
                        </div>
                        <div id="searchClear" class="absolute inset-y-0 right-0 pr-4 flex items-center hidden">
                            <button onclick="clearSearch()" class="text-gray-400 hover:text-gray-600 transition-colors duration-200">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                    <!-- Search Tips -->
                    <div class="mt-4 flex flex-wrap gap-3 text-xs text-gray-500">
                        <span class="flex items-center">
                            <kbd class="px-2 py-1 bg-gray-100 rounded mr-2">⌘K</kbd>
                            untuk membuka pencarian
                        </span>
                        <span class="flex items-center">
                            <kbd class="px-2 py-1 bg-gray-100 rounded mr-2">ESC</kbd>
                            untuk menutup
                        </span>
                    </div>
                </div>

                <!-- Search Results -->
                <div id="searchResults" class="px-6 pb-6 max-h-96 overflow-y-auto">
                    <!-- Loading State -->
                    <div id="searchLoading" class="hidden text-center py-8">
                        <div class="search-loading inline-block w-8 h-8 border-4 border-blue-200 border-t-blue-600 rounded-full"></div>
                        <p class="mt-2 text-gray-500">Mencari...</p>
                    </div>

                    <!-- Empty State -->
                    <div id="searchEmpty" class="hidden search-empty text-center py-12">
                        <div class="w-16 h-16 mx-auto mb-6 bg-gray-50 rounded-full flex items-center justify-center">
                            <i class="fas fa-search text-gray-400 text-xl"></i>
                        </div>
                        <h4 class="text-lg font-medium text-gray-900 mb-3">Mulai Pencarian</h4>
                        <p class="text-gray-500 mb-8">Ketik kata kunci untuk mencari di seluruh website</p>
                        
                        <!-- Search Suggestions -->
                        <div class="text-left max-w-lg mx-auto">
                            <p class="text-sm text-gray-600 mb-4">Pencarian Populer:</p>
                            <div class="flex flex-wrap gap-2">
                                <button onclick="searchSuggestion('paskibra')" class="search-suggestion-btn px-3 py-2 bg-gray-50 text-gray-700 text-sm hover:bg-gray-100 transition-colors duration-200">
                                    Paskibra
                                </button>
                                <button onclick="searchSuggestion('pramuka')" class="search-suggestion-btn px-3 py-2 bg-gray-50 text-gray-700 text-sm hover:bg-gray-100 transition-colors duration-200">
                                    Pramuka
                                </button>
                                <button onclick="searchSuggestion('berita')" class="search-suggestion-btn px-3 py-2 bg-gray-50 text-gray-700 text-sm hover:bg-gray-100 transition-colors duration-200">
                                    Berita
                                </button>
                                <button onclick="searchSuggestion('galeri')" class="search-suggestion-btn px-3 py-2 bg-gray-50 text-gray-700 text-sm hover:bg-gray-100 transition-colors duration-200">
                                    Galeri
                                </button>
                                <button onclick="searchSuggestion('futsal')" class="search-suggestion-btn px-3 py-2 bg-gray-50 text-gray-700 text-sm hover:bg-gray-100 transition-colors duration-200">
                                    Futsal
                                </button>
                                <button onclick="searchSuggestion('silat')" class="search-suggestion-btn px-3 py-2 bg-gray-50 text-gray-700 text-sm hover:bg-gray-100 transition-colors duration-200">
                                    Silat
                                </button>
                            </div>
                            
                            <!-- Last Search -->
                            <div id="lastSearchSection" class="mt-6 hidden">
                                <p class="text-sm text-gray-600 mb-3">Pencarian Terakhir:</p>
                                <div class="flex flex-wrap gap-2">
                                    <button id="lastSearchBtn" onclick="searchSuggestion('')" class="search-suggestion-btn px-3 py-2 bg-gray-50 text-gray-700 text-sm hover:bg-gray-100 transition-colors duration-200">
                                        <i class="fas fa-history mr-2"></i>
                                        <span id="lastSearchText"></span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- No Results State -->
                    <div id="searchNoResults" class="hidden search-empty text-center py-12">
                        <div class="w-16 h-16 mx-auto mb-6 bg-gray-50 rounded-full flex items-center justify-center">
                            <i class="fas fa-search-minus text-gray-400 text-xl"></i>
                        </div>
                        <h4 class="text-lg font-medium text-gray-900 mb-3">Tidak Ditemukan</h4>
                        <p class="text-gray-500 mb-2">Tidak ada hasil untuk "<span id="searchQuery"></span>"</p>
                        <p class="text-sm text-gray-400">Coba gunakan kata kunci yang berbeda</p>
                    </div>

                    <!-- Results Container -->
                    <div id="searchResultsList" class="space-y-3">
                        <!-- Results will be populated here -->
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Navbar JavaScript -->
    <script>
        // Initialize everything when DOM is loaded
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize GLightbox (guarded)
            try {
                if (window.GLightbox) {
                    const lightbox = GLightbox({
                        selector: '.glightbox',
                        touchNavigation: true,
                        loop: true,
                        autoplayVideos: true
                    });
                }
            } catch (e) {
                // Fail silently to keep navbar JS working
                console && console.warn && console.warn('GLightbox init skipped:', e);
            }
            
            // Mobile menu toggle
            const mobileMenuButton = document.getElementById('mobile-menu-button');
            const mobileMenu = document.getElementById('mobile-menu');
            const mobileGaleriButton = document.getElementById('mobile-galeri-button');
            const mobileGaleriDropdown = document.getElementById('mobile-galeri-dropdown');
            
            // Toggle mobile menu (click + touch)
            function toggleMobileMenu(e) {
                if (e) e.stopPropagation();
                if (!mobileMenu) return;
                const isHidden = mobileMenu.classList.contains('hidden');
                mobileMenu.classList.toggle('hidden');
                // update aria-expanded
                if (mobileMenuButton) {
                    mobileMenuButton.setAttribute('aria-expanded', String(isHidden));
                }
            }
            if (mobileMenuButton) {
                let lastTouchTime = 0;
                mobileMenuButton.addEventListener('touchstart', function(e){
                    lastTouchTime = Date.now();
                    toggleMobileMenu(e);
                }, { passive: true });
                mobileMenuButton.addEventListener('click', function(e){
                    if (Date.now() - lastTouchTime < 500) return; // prevent double toggle after touch
                    toggleMobileMenu(e);
                }, { passive: true });
            }
            // Delegated fallback (in case button is overlapped or icon receives the event)
            (function(){
                let lastTouch = 0;
                document.addEventListener('touchstart', function(e){
                    const btn = e.target.closest && e.target.closest('#mobile-menu-button');
                    if (btn) {
                        lastTouch = Date.now();
                        toggleMobileMenu(e);
                    }
                }, { passive: true });
                document.addEventListener('click', function(e){
                    const btn = e.target.closest && e.target.closest('#mobile-menu-button');
                    if (btn) {
                        if (Date.now() - lastTouch < 500) return;
                        toggleMobileMenu(e);
                    }
                }, { passive: true });
            })();
            
            // Toggle mobile galeri dropdown (accordion)
            if (mobileGaleriButton && mobileGaleriDropdown) {
                mobileGaleriButton.addEventListener('click', function() {
                    mobileGaleriDropdown.classList.toggle('hidden');
                    const icon = this.querySelector('i');
                    if (icon) {
                        icon.classList.toggle('fa-chevron-down');
                        icon.classList.toggle('fa-chevron-up');
                    }
                });
            }
            
            // Close mobile menu when clicking outside (only if open)
            document.addEventListener('click', function(event) {
                if (!mobileMenu || mobileMenu.classList.contains('hidden')) return;
                if (!mobileMenuButton) return;
                const target = event.target;
                const clickedInsideButton = mobileMenuButton.contains(target);
                const clickedInsideMenu = mobileMenu.contains(target);
                if (!clickedInsideButton && !clickedInsideMenu) {
                    mobileMenu.classList.add('hidden');
                }
            });
            
            // Initialize Global Search
            initGlobalSearch();
        });
        
        // Global Search Functionality
        let searchTimeout;
        const searchData = {
            ekstrakurikuler: [
                { title: 'Paskibra', description: 'Pasukan Pengibar Bendera - Mengembangkan jiwa kepemimpinan dan nasionalisme', url: '/ekstrakurikuler', icon: 'fas fa-flag', category: 'Ekstrakurikuler' },
                { title: 'Pramuka', description: 'Gerakan Pramuka - Membangun karakter dan kepribadian yang baik', url: '/ekstrakurikuler', icon: 'fas fa-campfire', category: 'Ekstrakurikuler' },
                { title: 'Silat', description: 'Pencak Silat - Seni bela diri tradisional Indonesia', url: '/ekstrakurikuler', icon: 'fas fa-fist-raised', category: 'Ekstrakurikuler' },
                { title: 'Futsal', description: 'Futsal - Olahraga sepak bola dalam ruangan', url: '/ekstrakurikuler', icon: 'fas fa-futbol', category: 'Ekstrakurikuler' },
                { title: 'Basket', description: 'Basketball - Olahraga bola basket', url: '/ekstrakurikuler', icon: 'fas fa-basketball-ball', category: 'Ekstrakurikuler' },
                { title: 'Tari', description: 'Tari Tradisional - Seni tari tradisional Indonesia', url: '/ekstrakurikuler', icon: 'fas fa-music', category: 'Ekstrakurikuler' },
                { title: 'PMR', description: 'Palang Merah Remaja - Organisasi kemanusiaan', url: '/ekstrakurikuler', icon: 'fas fa-heart', category: 'Ekstrakurikuler' },
                { title: 'Paduan Suara', description: 'Paduan Suara - Seni vokal dan musik', url: '/ekstrakurikuler', icon: 'fas fa-microphone', category: 'Ekstrakurikuler' },
                { title: 'Rohis', description: 'Rohani Islam - Organisasi keagamaan Islam', url: '/ekstrakurikuler', icon: 'fas fa-mosque', category: 'Ekstrakurikuler' }
            ],
            berita: [
                { title: 'Upacara Peringatan Hari Kemerdekaan', description: 'Kegiatan upacara bendera dalam rangka memperingati Hari Kemerdekaan RI', url: '/berita', icon: 'fas fa-flag', category: 'Berita' },
                { title: 'Kegiatan TRANSFORMAKSI', description: 'Program transformasi digital untuk meningkatkan kompetensi siswa', url: '/berita', icon: 'fas fa-laptop', category: 'Berita' },
                { title: 'Masa Pengenalan Lingkungan Sekolah', description: 'MPLS tahun ajaran 2024/2025 berlangsung dengan lancar', url: '/berita', icon: 'fas fa-graduation-cap', category: 'Berita' },
                { title: 'Peringatan Maulid Nabi Muhammad SAW', description: 'Kegiatan peringatan Maulid Nabi dengan berbagai kegiatan keagamaan', url: '/berita', icon: 'fas fa-mosque', category: 'Berita' },
                { title: 'Festival Adat (FESDA)', description: 'Festival budaya menampilkan kesenian dan adat istiadat Indonesia', url: '/berita', icon: 'fas fa-theater-masks', category: 'Berita' },
                { title: 'Kunjungan Industri', description: 'Siswa melakukan kunjungan industri untuk mengenal dunia kerja', url: '/berita', icon: 'fas fa-industry', category: 'Berita' }
            ],
            galeri: [
                { title: 'Bela Negara', description: 'Kegiatan bela negara untuk membangun semangat patriotisme', url: '/gallery', icon: 'fas fa-shield-alt', category: 'Galeri' },
                { title: 'Kompetisi Pramuka', description: 'Kompetisi kepramukaan tingkat kabupaten', url: '/gallery', icon: 'fas fa-trophy', category: 'Galeri' },
                { title: 'Musyawarah Besar', description: 'Kegiatan musyawarah besar organisasi siswa', url: '/gallery', icon: 'fas fa-users', category: 'Galeri' },
                { title: 'P5 Solat Duha', description: 'Program Penguatan Profil Pelajar Pancasila', url: '/gallery', icon: 'fas fa-pray', category: 'Galeri' },
                { title: 'Praktik Mapel', description: 'Kegiatan praktik mata pelajaran', url: '/gallery', icon: 'fas fa-flask', category: 'Galeri' },
                { title: 'Upacara Rutin', description: 'Kegiatan upacara bendera rutin', url: '/gallery', icon: 'fas fa-flag', category: 'Galeri' }
            ],
            profil: [
                { title: 'Visi Misi Sekolah', description: 'Visi dan misi SMKN 4 KOTA BOGOR', url: '/profil', icon: 'fas fa-eye', category: 'Profil' },
                { title: 'Sejarah Sekolah', description: 'Sejarah berdirinya SMKN 4 KOTA BOGOR', url: '/profil', icon: 'fas fa-history', category: 'Profil' },
                { title: 'Struktur Organisasi', description: 'Struktur organisasi dan kepemimpinan sekolah', url: '/profil', icon: 'fas fa-sitemap', category: 'Profil' },
                { title: 'Fasilitas Sekolah', description: 'Fasilitas dan sarana prasarana yang tersedia', url: '/profil', icon: 'fas fa-building', category: 'Profil' },
                { title: 'Prestasi Sekolah', description: 'Prestasi dan pencapaian yang diraih sekolah', url: '/profil', icon: 'fas fa-trophy', category: 'Profil' }
            ]
        };

        function initGlobalSearch() {
            const searchInput = document.getElementById('globalSearchInput');
            if (searchInput) {
                searchInput.addEventListener('input', handleSearch);
                searchInput.addEventListener('keydown', handleKeyDown);
            }
        }

        function openSearchModal() {
            const modal = document.getElementById('searchModal');
            const searchInput = document.getElementById('globalSearchInput');
            
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
            
            // Focus on search input after modal animation
            setTimeout(() => {
                searchInput.focus();
            }, 100);
            
            // Show empty state initially
            showEmptyState();
            
            // Load last search if exists
            const lastSearch = localStorage.getItem('lastSearch');
            if (lastSearch) {
                searchInput.value = lastSearch;
                searchInput.focus();
                // Trigger search
                const event = new Event('input', { bubbles: true });
                searchInput.dispatchEvent(event);
            }
        }

        function closeSearchModal() {
            const modal = document.getElementById('searchModal');
            const searchInput = document.getElementById('globalSearchInput');
            
            modal.classList.add('hidden');
            document.body.style.overflow = 'auto';
            
            // Clear search input
            if (searchInput) {
                searchInput.value = '';
            }
            
            // Clear timeout
            if (searchTimeout) {
                clearTimeout(searchTimeout);
            }
        }

        function clearSearch() {
            const searchInput = document.getElementById('globalSearchInput');
            if (searchInput) {
                searchInput.value = '';
                searchInput.focus();
                showEmptyState();
                hideClearButton();
            }
        }

        function handleKeyDown(e) {
            if (e.key === 'Escape') {
                closeSearchModal();
            }
        }

        function handleSearch(e) {
            const query = e.target.value.trim();
            
            if (query.length === 0) {
                showEmptyState();
                hideClearButton();
                return;
            }
            
            showClearButton();
            
            // Clear previous timeout
            if (searchTimeout) {
                clearTimeout(searchTimeout);
            }
            
            // Show loading state
            showLoadingState();
            
            // Debounce search
            searchTimeout = setTimeout(() => {
                performSearch(query);
            }, 300);
        }

        function performSearch(query) {
            const results = searchInData(query);
            
            // Save search query to localStorage
            if (query.trim()) {
                localStorage.setItem('lastSearch', query.trim());
            }
            
            if (results.length === 0) {
                showNoResultsState(query);
            } else {
                showResults(results);
            }
        }

        function searchInData(query) {
            const allData = [
                ...searchData.ekstrakurikuler,
                ...searchData.berita,
                ...searchData.galeri,
                ...searchData.profil
            ];
            
            const lowerQuery = query.toLowerCase();
            
            // Filter and score results
            const results = allData.map(item => {
                let score = 0;
                const title = item.title.toLowerCase();
                const description = item.description.toLowerCase();
                const category = item.category.toLowerCase();
                
                // Exact match in title gets highest score
                if (title === lowerQuery) score += 100;
                else if (title.startsWith(lowerQuery)) score += 50;
                else if (title.includes(lowerQuery)) score += 30;
                
                // Exact match in description gets medium score
                if (description.includes(lowerQuery)) score += 20;
                
                // Category match gets low score
                if (category.includes(lowerQuery)) score += 10;
                
                return { ...item, score };
            }).filter(item => item.score > 0);
            
            // Sort by score (highest first)
            return results.sort((a, b) => b.score - a.score);
        }

        function showEmptyState() {
            hideAllStates();
            document.getElementById('searchEmpty').classList.remove('hidden');
            
            // Clear any existing popular searches
            const existingPopular = document.querySelector('.popular-searches');
            if (existingPopular) {
                existingPopular.remove();
            }
            
            // Show last search if exists
            const lastSearch = localStorage.getItem('lastSearch');
            if (lastSearch) {
                const lastSearchSection = document.getElementById('lastSearchSection');
                const lastSearchText = document.getElementById('lastSearchText');
                const lastSearchBtn = document.getElementById('lastSearchBtn');
                
                lastSearchText.textContent = lastSearch;
                lastSearchBtn.onclick = () => searchSuggestion(lastSearch);
                lastSearchSection.classList.remove('hidden');
            }
            
            // Show popular searches
            showPopularSearches();
        }

        function showPopularSearches() {
            const popularSearches = [
                { term: 'paskibra', count: 45 },
                { term: 'pramuka', count: 38 },
                { term: 'berita', count: 32 },
                { term: 'galeri', count: 28 },
                { term: 'futsal', count: 25 },
                { term: 'silat', count: 22 }
            ];
            
            const popularSection = document.createElement('div');
            popularSection.className = 'popular-searches mt-6 text-left max-w-lg mx-auto';
            popularSection.innerHTML = `
                <p class="text-sm text-gray-600 mb-4">Pencarian Populer:</p>
                <div class="space-y-2">
                    ${popularSearches.map(search => `
                        <button onclick="searchSuggestion('${search.term}')" class="w-full flex items-center justify-between p-3 bg-gray-50 hover:bg-gray-100 rounded-lg transition-colors duration-200">
                            <span class="text-sm text-gray-700 font-medium">${search.term}</span>
                            <span class="text-xs text-gray-500">${search.count} pencarian</span>
                        </button>
                    `).join('')}
                </div>
            `;
            
            const emptyState = document.getElementById('searchEmpty');
            emptyState.appendChild(popularSection);
        }

        function showLoadingState() {
            hideAllStates();
            document.getElementById('searchLoading').classList.remove('hidden');
        }

        function showNoResultsState(query) {
            hideAllStates();
            document.getElementById('searchQuery').textContent = query;
            document.getElementById('searchNoResults').classList.remove('hidden');
        }

        function showResults(results) {
            hideAllStates();
            
            const resultsContainer = document.getElementById('searchResultsList');
            resultsContainer.innerHTML = '';
            
            // Add results counter - clean design
            const searchInput = document.getElementById('globalSearchInput');
            const query = searchInput ? searchInput.value.trim() : '';
            const counter = document.createElement('div');
            counter.className = 'search-counter mb-6 p-4';
            counter.innerHTML = `
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-700">
                        <i class="fas fa-search mr-2"></i>
                        Ditemukan <strong>${results.length}</strong> hasil untuk "<strong>${query}</strong>"
                    </span>
                    <span class="text-xs text-gray-500">
                        ${results.length} dari ${getTotalDataCount()} konten
                    </span>
                </div>
            `;
            resultsContainer.appendChild(counter);
            
            // Show top results first
            const topResults = results.slice(0, 3);
            if (topResults.length > 0) {
                const topSection = document.createElement('div');
                topSection.className = 'search-top-results mb-6 p-4';
                topSection.innerHTML = `
                    <div class="search-category-header flex items-center text-sm mb-4">
                        <i class="fas fa-star mr-2"></i>
                        Hasil Teratas (${topResults.length})
                    </div>
                `;
                resultsContainer.appendChild(topSection);
                
                topResults.forEach((result, index) => {
                    const resultElement = createResultElement(result, index);
                    resultsContainer.appendChild(resultElement);
                });
            }
            
            // Group remaining results by category
            const remainingResults = results.slice(3);
            const groupedResults = groupResultsByCategory(remainingResults);
            
            // Show remaining results by category
            Object.keys(groupedResults).forEach(category => {
                const categoryResults = groupedResults[category];
                const categoryHeader = document.createElement('div');
                categoryHeader.className = 'mt-6 mb-4';
                categoryHeader.innerHTML = `
                    <div class="search-category-header flex items-center text-sm mb-3">
                        <i class="fas fa-folder mr-2"></i>
                        ${category} (${categoryResults.length})
                    </div>
                `;
                resultsContainer.appendChild(categoryHeader);
                
                categoryResults.forEach((result, index) => {
                    const resultElement = createResultElement(result, index + 3);
                    resultsContainer.appendChild(resultElement);
                });
            });
        }

        function groupResultsByCategory(results) {
            const grouped = {};
            results.forEach(result => {
                if (!grouped[result.category]) {
                    grouped[result.category] = [];
                }
                grouped[result.category].push(result);
            });
            return grouped;
        }

        function getTotalDataCount() {
            return searchData.ekstrakurikuler.length + 
                   searchData.berita.length + 
                   searchData.galeri.length + 
                   searchData.profil.length;
        }

        function createResultElement(result, index) {
            const div = document.createElement('div');
            div.className = 'search-result-item search-result bg-white p-5 cursor-pointer mb-3';
            div.style.animationDelay = `${index * 0.05}s`;
            
            // Get current search query for highlighting
            const searchInput = document.getElementById('globalSearchInput');
            const query = searchInput ? searchInput.value.trim() : '';
            
            // Highlight function
            function highlightText(text, query) {
                if (!query) return text;
                const regex = new RegExp(`(${query})`, 'gi');
                return text.replace(regex, '<mark>$1</mark>');
            }
            
            // Relevance indicator - simplified
            function getRelevanceIndicator(score) {
                if (score >= 80) return '<span class="text-green-600 text-xs font-medium">Sangat Relevan</span>';
                if (score >= 50) return '<span class="text-blue-600 text-xs font-medium">Relevan</span>';
                if (score >= 20) return '<span class="text-yellow-600 text-xs font-medium">Cukup Relevan</span>';
                return '<span class="text-gray-500 text-xs font-medium">Kurang Relevan</span>';
            }
            
            div.innerHTML = `
                <div class="flex items-start space-x-4">
                    <div class="search-result-icon flex-shrink-0 w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center">
                        <i class="${result.icon} text-gray-600 text-sm"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-start justify-between mb-2">
                            <h4 class="text-base font-semibold text-gray-900 leading-tight">${highlightText(result.title, query)}</h4>
                            <div class="flex items-center space-x-2 ml-3">
                                <span class="px-2 py-1 text-xs font-medium text-gray-600 bg-gray-100 rounded">${result.category}</span>
                                ${getRelevanceIndicator(result.score)}
                            </div>
                        </div>
                        <p class="text-gray-600 text-sm leading-relaxed mb-3">${highlightText(result.description, query)}</p>
                        <div class="flex items-center text-xs text-gray-400">
                            <i class="fas fa-external-link-alt mr-1"></i>
                            <span>Klik untuk membuka</span>
                        </div>
                    </div>
                </div>
            `;
            
            div.addEventListener('click', () => {
                window.location.href = result.url;
            });
            
            return div;
        }

        function hideAllStates() {
            document.getElementById('searchEmpty').classList.add('hidden');
            document.getElementById('searchLoading').classList.add('hidden');
            document.getElementById('searchNoResults').classList.add('hidden');
        }

        function showClearButton() {
            document.getElementById('searchClear').classList.remove('hidden');
        }

        function hideClearButton() {
            document.getElementById('searchClear').classList.add('hidden');
        }

        // Search suggestion function
        function searchSuggestion(query) {
            const searchInput = document.getElementById('globalSearchInput');
            searchInput.value = query;
            searchInput.focus();
            
            // Trigger search
            const event = new Event('input', { bubbles: true });
            searchInput.dispatchEvent(event);
        }

        // Close modal when clicking outside
        document.addEventListener('click', function(e) {
            const modal = document.getElementById('searchModal');
            if (e.target === modal) {
                closeSearchModal();
            }
        });

        // Keyboard shortcut for search (Ctrl+K or Cmd+K)
        document.addEventListener('keydown', function(e) {
            if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
                e.preventDefault();
                openSearchModal();
            }
        });
    </script>
    
    <!-- Image URL Encoder for handling special characters in filenames -->
    <script src="{{ asset('js/image-url-encoder.js') }}"></script>
</body>
</html>
