@extends('admin.layouts.app')

@section('title', 'Kelola Galeri - Admin SMKN 4 KOTA BOGOR')
@section('page-title', 'Kelola Galeri')

@section('content')
<div class="space-y-6">
    <!-- Header Actions -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center space-y-3 sm:space-y-0">
        <div>
            <h2 class="text-xl font-semibold text-gray-900">Kelola Galeri</h2>
            <p class="text-gray-600">Kelola semua foto dan dokumentasi kegiatan sekolah</p>
        </div>
        <a href="{{ route('admin.galeri.create') }}" 
           class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg transition-colors">
            <i class="fas fa-plus mr-2"></i>
            + Upload Foto
        </a>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-green-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Total Foto</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $totalGaleri }}</p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-images text-green-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Foto Terbaru</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $recentGaleri }}</p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-clock text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-purple-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Total Views</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $totalViews }}</p>
                </div>
                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-eye text-purple-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Galeri Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($galeri as $item)
        <div class="bg-white rounded-xl shadow-sm overflow-hidden hover:shadow-lg transition-shadow group">
            <!-- Image -->
            <div class="relative h-48 bg-cover bg-center" 
                 style="background-image: url('{{ asset($item->image) }}')">
                <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
                <div class="absolute top-4 right-4">
                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                        <i class="fas fa-image mr-1"></i>
                        Galeri
                    </span>
                </div>
                <div class="absolute bottom-4 left-4 right-4">
                    <h3 class="text-white text-lg font-bold mb-1 line-clamp-2">{{ $item->title }}</h3>
                    <div class="flex items-center space-x-2 text-white/80 text-sm">
                        <span>
                            <i class="fas fa-eye mr-1"></i>
                            {{ rand(50, 300) }} views
                        </span>
                        <span>
                            <i class="fas fa-calendar mr-1"></i>
                            {{ $item->created_at ? $item->created_at->format('d M Y') : 'N/A' }}
                        </span>
                    </div>
                </div>
            </div>
            
            <!-- Content -->
            <div class="p-6">
                <p class="text-gray-600 mb-4 leading-relaxed line-clamp-3">
                    {{ $item->description }}
                </p>
                
                <!-- Actions -->
                <div class="flex items-center justify-between">
                    <div class="flex space-x-2">
                        <a href="{{ asset($item->image) }}" 
                           target="_blank"
                           class="px-3 py-1 bg-blue-100 text-blue-600 rounded-lg text-sm font-medium hover:bg-blue-200 transition-colors">
                            <i class="fas fa-eye mr-1"></i>
                            Lihat
                        </a>
                        <a href="#" 
                           class="px-3 py-1 bg-green-100 text-green-600 rounded-lg text-sm font-medium hover:bg-green-200 transition-colors">
                            <i class="fas fa-edit mr-1"></i>
                            Edit
                        </a>
                    </div>
                    <form method="POST" action="{{ route('admin.galeri.destroy', $item->id) }}" 
                          class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus foto ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="px-3 py-1 bg-red-100 text-red-600 rounded-lg text-sm font-medium hover:bg-red-200 transition-colors">
                            <i class="fas fa-trash mr-1"></i>
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full bg-white rounded-xl shadow-sm p-12 text-center">
            <div class="text-gray-500">
                <i class="fas fa-images text-6xl mb-4"></i>
                <h3 class="text-xl font-medium text-gray-900 mb-2">Belum ada foto di galeri</h3>
                <p class="text-gray-600 mb-6">Mulai dengan mengupload foto pertama ke galeri sekolah</p>
                <a href="{{ route('admin.galeri.create') }}" 
                   class="inline-flex items-center px-6 py-3 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg transition-colors">
                    <i class="fas fa-upload mr-2"></i>
                    Upload Foto Pertama
                </a>
            </div>
        </div>
        @endforelse
    </div>
    
    <!-- Pagination -->
    @if($galeri->hasPages())
    <div class="bg-white rounded-xl shadow-sm p-6">
        {{ $galeri->links() }}
    </div>
    @endif
</div>
@endsection

@section('styles')
<style>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.line-clamp-3 {
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

/* Card hover effects */
.group:hover .group-hover\:scale-105 {
    transform: scale(1.05);
}

/* Action button hover effects */
.transition-colors {
    transition: all 0.2s ease-in-out;
}

.hover\:bg-blue-200:hover {
    background-color: #dbeafe;
}

.hover\:bg-green-200:hover {
    background-color: #bbf7d0;
}

.hover\:bg-red-200:hover {
    background-color: #fecaca;
}
</style>
@endsection
