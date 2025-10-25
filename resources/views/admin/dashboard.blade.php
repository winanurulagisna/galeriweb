@extends('admin.layouts.app')

@section('title', 'Dashboard - Admin SMKN 4 KOTA BOGOR')
@section('page-title', 'Dashboard')

@section('content')
<div class="space-y-6">
    <!-- Welcome / Header -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200/70 p-6">
        <div class="flex items-center justify-between flex-wrap gap-4">
            <div>
                <h2 class="text-xl md:text-2xl font-extrabold text-[#023859]">Selamat Datang di Dashboard</h2>
                <p class="text-gray-600">Ringkasan cepat kondisi situs dan tindakan yang bisa Anda lakukan.</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.berita.index') }}" class="px-4 py-2 rounded-lg bg-[#023859] text-white hover:bg-[#01304b] font-medium">Kelola Berita</a>
                <a href="{{ route('admin.agenda.index') }}" class="px-4 py-2 rounded-lg bg-white border border-gray-300 text-[#023859] hover:bg-gray-50 font-medium">Kelola Agenda</a>
            </div>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200/70 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs uppercase tracking-wider text-gray-500 font-semibold">Pengunjung Hari Ini</p>
                    <div class="mt-1 flex items-end gap-2">
                        <span class="text-2xl md:text-3xl font-extrabold text-[#023859]">123</span>
                        <span class="text-xs text-green-600 bg-green-50 px-2 py-0.5 rounded-full">+5%</span>
                    </div>
                </div>
                <div class="w-11 h-11 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                    <i class="fas fa-users"></i>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200/70 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs uppercase tracking-wider text-gray-500 font-semibold">Admin Aktif</p>
                    <div class="mt-1 flex items-end gap-2">
                        <span class="text-2xl md:text-3xl font-extrabold text-[#023859]">3</span>
                        <span class="text-xs text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full">OK</span>
                    </div>
                </div>
                <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <i class="fas fa-user-shield"></i>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200/70 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs uppercase tracking-wider text-gray-500 font-semibold">Komentar Baru</p>
                    <div class="mt-1 flex items-end gap-2">
                        <span class="text-2xl md:text-3xl font-extrabold text-[#023859]">7</span>
                        <span class="text-xs text-blue-600 bg-blue-50 px-2 py-0.5 rounded-full">24h</span>
                    </div>
                </div>
                <div class="w-11 h-11 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                    <i class="fas fa-comments"></i>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200/70 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs uppercase tracking-wider text-gray-500 font-semibold">Status Server</p>
                    <div class="mt-1 flex items-end gap-2">
                        <span class="text-2xl md:text-3xl font-extrabold text-[#023859]">Online</span>
                        <span class="text-xs text-green-600 bg-green-50 px-2 py-0.5 rounded-full">Normal</span>
                    </div>
                </div>
                <div class="w-11 h-11 rounded-xl bg-green-50 text-green-600 flex items-center justify-center">
                    <i class="fas fa-server"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Content Row: Quick Actions + Recent Activity -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        <!-- Quick Actions -->
        <div class="lg:col-span-1 space-y-4">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200/70 p-5">
                <h3 class="font-bold text-[#023859] mb-3">Tindakan Cepat</h3>
                <div class="grid grid-cols-2 gap-3">
                    <a href="{{ route('admin.posts.create') }}" class="flex items-center gap-2 p-3 rounded-lg border border-gray-200 hover:border-[#023859] hover:bg-gray-50">
                        <i class="fas fa-plus text-[#023859]"></i>
                        <span class="text-sm font-medium">Tambah Berita</span>
                    </a>
                    <a href="{{ route('admin.agenda.index') }}" class="flex items-center gap-2 p-3 rounded-lg border border-gray-200 hover:border-[#023859] hover:bg-gray-50">
                        <i class="fas fa-calendar-plus text-[#023859]"></i>
                        <span class="text-sm font-medium">Tambah Agenda</span>
                    </a>
                    <a href="{{ route('admin.galeri.index') }}" class="flex items-center gap-2 p-3 rounded-lg border border-gray-200 hover:border-[#023859] hover:bg-gray-50">
                        <i class="fas fa-images text-[#023859]"></i>
                        <span class="text-sm font-medium">Kelola Galeri</span>
                    </a>
                    <a href="{{ route('admin.kategori.index') ?? route('admin.categories.index') }}" class="flex items-center gap-2 p-3 rounded-lg border border-gray-200 hover:border-[#023859] hover:bg-gray-50">
                        <i class="fas fa-tags text-[#023859]"></i>
                        <span class="text-sm font-medium">Kelola Kategori</span>
                    </a>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200/70 p-5">
                <h3 class="font-bold text-[#023859] mb-3">Sistem</h3>
                <ul class="text-sm text-gray-700 space-y-2">
                    <li class="flex items-center justify-between"><span>Versi Aplikasi</span><span class="font-semibold">v1.0.0</span></li>
                    <li class="flex items-center justify-between"><span>PHP</span><span class="font-semibold">{{ PHP_VERSION }}</span></li>
                    <li class="flex items-center justify-between"><span>Timezone</span><span class="font-semibold">{{ config('app.timezone') }}</span></li>
                </ul>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200/70 p-5">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="font-bold text-[#023859]">Aktivitas Terbaru</h3>
                    <a href="{{ route('admin.berita.index') }}" class="text-sm text-[#023859] hover:underline">Lihat semua</a>
                </div>
                <div class="divide-y divide-gray-100">
                    <div class="py-3 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <span class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center"><i class="fas fa-newspaper"></i></span>
                            <div>
                                <p class="font-medium text-gray-900">Berita baru dipublikasikan</p>
                                <p class="text-xs text-gray-500">Upacara Peringatan 17 Agustus • Hari ini</p>
                            </div>
                        </div>
                        <span class="text-xs text-gray-500">Admin</span>
                    </div>
                    <div class="py-3 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <span class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center"><i class="fas fa-calendar-plus"></i></span>
                            <div>
                                <p class="font-medium text-gray-900">Agenda ditambahkan</p>
                                <p class="text-xs text-gray-500">Rapat Guru • Kemarin</p>
                            </div>
                        </div>
                        <span class="text-xs text-gray-500">Wina</span>
                    </div>
                    <div class="py-3 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <span class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center"><i class="fas fa-comments"></i></span>
                            <div>
                                <p class="font-medium text-gray-900">Komentar baru masuk</p>
                                <p class="text-xs text-gray-500">7 komentar belum dibaca</p>
                            </div>
                        </div>
                        <span class="text-xs text-gray-500">Sistem</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
