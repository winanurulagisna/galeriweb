<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard - SMKN 4 KOTA BOGOR')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Alpine.js for interactivity -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <style>
        .sidebar-transition {
            transition: all 0.3s ease-in-out;
        }
        
        .content-transition {
            transition: margin-left 0.3s ease-in-out;
        }
        
        @media (max-width: 768px) {
            .sidebar-mobile {
                transform: translateX(-100%);
            }
            
            .sidebar-mobile.open {
                transform: translateX(0);
            }
        }
    </style>
</head>
<body class="bg-gray-50" x-data="{ sidebarOpen: false }">
    <!-- Sidebar -->
    <div class="fixed inset-y-0 left-0 z-50 w-64 bg-white shadow-lg sidebar-transition md:translate-x-0 sidebar-mobile" 
         :class="{ 'open': sidebarOpen }">
        
        <!-- Logo & Header -->
        <div class="flex items-center justify-center h-16 bg-blue-600 text-white">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 hover:text-white/90">
                <i class="fas fa-school text-2xl"></i>
                <span class="text-lg font-bold">SMKN 4 BOGOR</span>
            </a>
        </div>
        
        <!-- Navigation Menu -->
        <nav class="mt-6 px-4">
            <div class="space-y-2">
                <!-- Dashboard -->
                <a href="{{ route('admin.dashboard') }}" 
                   class="flex items-center px-4 py-3 text-gray-700 rounded-lg hover:bg-blue-50 hover:text-blue-600 transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-blue-50 text-blue-600' : '' }}">
                    <i class="fas fa-tachometer-alt w-5 h-5 mr-3"></i>
                    <span>Dashboard</span>
                </a>

                <!-- Section: Konten -->
                <div class="px-4 pt-4">
                    <div class="text-[11px] font-semibold tracking-widest text-gray-400 uppercase">KONTEN</div>
                </div>

                <!-- Halaman Berita Terkini -->
                <a href="{{ route('admin.berita.index') }}" 
                   class="flex items-center px-4 py-3 text-gray-700 rounded-lg hover:bg-blue-50 hover:text-blue-600 transition-colors {{ request()->routeIs('admin.berita*') ? 'bg-blue-50 text-blue-600' : '' }}">
                    <i class="fas fa-newspaper w-5 h-5 mr-3"></i>
                    <span>Halaman Berita Terkini</span>
                </a>

                <!-- Agenda -->
                <a href="{{ route('admin.agenda.index') }}" 
                   class="flex items-center px-4 py-3 text-gray-700 rounded-lg hover:bg-blue-50 hover:text-blue-600 transition-colors {{ request()->routeIs('admin.agenda*') ? 'bg-blue-50 text-blue-600' : '' }}">
                    <i class="fas fa-calendar-alt w-5 h-5 mr-3"></i>
                    <span>Agenda</span>
                </a>

                <!-- Section: Media -->
                <div class="px-4 pt-4">
                    <div class="text-[11px] font-semibold tracking-widest text-gray-400 uppercase">MEDIA</div>
                </div>

                <!-- Halaman Galeri -->
                <a href="{{ route('admin.galeri.index') }}" 
                   class="flex items-center px-4 py-3 text-gray-700 rounded-lg hover:bg-blue-50 hover:text-blue-600 transition-colors {{ request()->routeIs('admin.galeri*') ? 'bg-blue-50 text-blue-600' : '' }}">
                    <i class="fas fa-images w-5 h-5 mr-3"></i>
                    <span>Halaman Galeri</span>
                </a>

                <!-- Section: Manajemen -->
                <div class="px-4 pt-4">
                    <div class="text-[11px] font-semibold tracking-widest text-gray-400 uppercase">MANAJEMEN</div>
                </div>

                <!-- Pesan -->
                <a href="{{ route('admin.pesan.index') }}" 
                   class="flex items-center px-4 py-3 text-gray-700 rounded-lg hover:bg-blue-50 hover:text-blue-600 transition-colors {{ request()->routeIs('admin.pesan*') ? 'bg-blue-50 text-blue-600' : '' }}">
                    <i class="fas fa-envelope w-5 h-5 mr-3"></i>
                    <span>Pesan</span>
                </a>

                <!-- Komentar Foto -->
                <a href="{{ route('admin.komentar.index') }}" 
                   class="flex items-center px-4 py-3 text-gray-700 rounded-lg hover:bg-blue-50 hover:text-blue-600 transition-colors {{ request()->routeIs('admin.komentar*') ? 'bg-blue-50 text-blue-600' : '' }}">
                    <i class="fas fa-comments w-5 h-5 mr-3"></i>
                    <span>Komentar Foto</span>
                </a>

                <!-- Pengaturan Akun -->
                <a href="{{ route('admin.profile.index') }}" 
                   class="flex items-center px-4 py-3 text-gray-700 rounded-lg hover:bg-blue-50 hover:text-blue-600 transition-colors {{ request()->routeIs('admin.profile*') ? 'bg-blue-50 text-blue-600' : '' }}">
                    <i class="fas fa-user-cog w-5 h-5 mr-3"></i>
                    <span>Pengaturan Akun</span>
                </a>

                <!-- Logout -->
                <form method="POST" action="{{ route('admin.logout') }}" class="mt-4">
                    @csrf
                    <button type="submit" 
                            class="w-full flex items-center px-4 py-3 text-red-600 rounded-lg hover:bg-red-50 transition-colors">
                        <i class="fas fa-sign-out-alt w-5 h-5 mr-3"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </nav>
    </div>
    
    <!-- Main Content -->
    <div class="md:ml-64 content-transition">
        <!-- Top Navigation -->
        <header class="bg-white shadow-sm border-b border-gray-200">
            <div class="flex items-center justify-between px-6 py-4">
                <!-- Mobile Menu Button -->
                <button @click="sidebarOpen = !sidebarOpen" 
                        class="md:hidden p-2 rounded-md text-gray-600 hover:text-gray-900 hover:bg-gray-100">
                    <i class="fas fa-bars text-xl"></i>
                </button>
                
                <!-- Page Title (clickable to Dashboard) -->
                <div class="flex items-center">
                    <a href="{{ route('admin.dashboard') }}" class="text-2xl font-bold text-gray-900 hover:text-blue-600 transition-colors">
                        @yield('page-title', 'Dashboard')
                    </a>
                </div>
                
                <!-- User Info -->
                <div class="flex items-center space-x-4">
                    <div class="hidden md:block text-right">
                        <p class="text-sm font-medium text-gray-900">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-gray-500">Administrator</p>
                    </div>
                    <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center">
                        <i class="fas fa-user text-white text-sm"></i>
                    </div>
                </div>
            </div>
        </header>
        
        <!-- Page Content -->
        <main class="p-6">
            <!-- Success/Error Messages -->
            @if(session('success'))
                <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg flex items-center">
                    <i class="fas fa-check-circle mr-2"></i>
                    {{ session('success') }}
                </div>
            @endif
            
            @if(session('error'))
                <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg flex items-center">
                    <i class="fas fa-exclamation-circle mr-2"></i>
                    {{ session('error') }}
                </div>
            @endif
            
            @if($errors->any())
                <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg">
                    <div class="flex items-center mb-2">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        <span class="font-medium">Terjadi kesalahan:</span>
                    </div>
                    <ul class="list-disc list-inside text-sm">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            
            <!-- Page Content -->
            @yield('content')
        </main>
    </div>
    
    <!-- Mobile Overlay -->
    <div x-show="sidebarOpen" 
         @click="sidebarOpen = false"
         class="fixed inset-0 z-40 bg-black bg-opacity-50 md:hidden"
         x-transition:enter="transition-opacity ease-linear duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity ease-linear duration-300"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0">
    </div>
    
    @yield('scripts')
</body>
</html>
