@extends('public.layouts.app')

@section('title', 'Informasi Sekolah - SMKN 4 KOTA BOGOR')

@section('content')
<div class="container mx-auto px-4 py-8">
    

    <div class="text-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Informasi Sekolah</h1>
        <p class="text-sm text-gray-600 max-w-2xl mx-auto">Informasi terbaru dan berita penting dari SMKN 4 KOTA BOGOR</p>
    </div>

    @if(isset($posts) && $posts->count() > 0)
        <!-- Responsive card grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 md:gap-6">
            @foreach($posts as $post)
            <div class="bg-white border border-gray-100 shadow-sm hover:shadow-md rounded-2xl overflow-hidden transition h-full flex flex-col">
                <a href="{{ route('berita.show', $post) }}" class="block group">
                    <div class="aspect-[16/9] bg-gray-200 overflow-hidden">
                        @php $img = $post->image ? 'http://localhost:8000'.$post->image : 'http://localhost:8000/images/default-berita.jpg'; @endphp
                        <img src="{{ $img }}" alt="{{ $post->judul }}" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105">
                    </div>
                </a>
                <div class="p-4 md:p-5 flex-1 flex flex-col">
                    @php
                        // Ambil URL sumber dari kolom khusus; fallback ke parsing isi jika kosong
                        $externalUrl = $post->url ?? null;
                        if (empty($externalUrl) && !empty($post->isi)) {
                            if (preg_match('/https?:\/\/[^\s"\']+/i', $post->isi, $m)) {
                                $externalUrl = $m[0];
                            }
                        }
                    @endphp
                    <div class="flex items-start justify-between gap-3 mb-2">
                        <h3 class="text-[#023859] font-semibold line-clamp-2 flex-1">{{ $post->judul }}</h3>
                        @if($externalUrl)
                            <a href="{{ $externalUrl }}" target="_blank" rel="noopener noreferrer"
                               class="shrink-0 inline-flex items-center text-[12px] px-2 py-1 border border-blue-600 text-blue-600 rounded-full hover:bg-blue-50"
                               onclick="event.stopPropagation();">
                                <i class="fas fa-link mr-1"></i>
                                Buka Sumber
                            </a>
                        @else
                            <span aria-disabled="true" class="shrink-0 inline-flex items-center text-[12px] px-2 py-1 border border-gray-300 text-gray-400 rounded-full opacity-60 cursor-not-allowed pointer-events-none" title="Sumber belum tersedia">
                                <i class="fas fa-link mr-1"></i>
                                Buka Sumber
                            </span>
                        @endif
                    </div>
                    <p class="text-sm text-gray-600 line-clamp-3 mb-3">{!! strip_tags($post->isi) !!}</p>
                    
                    <!-- Interaction Buttons (Like, Comment, Download) -->
                    <div class="mt-auto pt-3 border-t border-gray-100">
                        <div class="flex items-center justify-between">
                            <!-- Left: Date -->
                            <div class="text-xs text-gray-500 flex items-center gap-1">
                                <i class="fas fa-calendar text-gray-400"></i>
                                <span>{{ optional($post->created_at)->format('d M Y') }}</span>
                            </div>
                            
                            <!-- Right: Actions -->
                            <div class="flex items-center gap-3">
                                <!-- Like Button -->
                                @php
                                    $isLiked = isset($likedPostIds) && in_array($post->id, $likedPostIds);
                                    $likesCount = \App\Models\PostLike::where('photo_id', $post->id)->count();
                                @endphp
                                <form method="POST" action="{{ route('post.like', $post) }}" class="inline" onclick="event.stopPropagation();">
                                    @csrf
                                    <button type="submit" class="like-btn group flex items-center gap-1 transition-colors {{ $isLiked ? 'text-pink-500' : 'text-gray-500 hover:text-pink-500' }}">
                                        <i class="{{ $isLiked ? 'fas' : 'far' }} fa-heart group-hover:fas text-sm"></i>
                                        <span class="text-xs">{{ $likesCount }}</span>
                                    </button>
                                </form>
                                
                                <!-- Comment Button -->
                                @php
                                    $commentsCount = \App\Models\PostComment::where('photo_id', $post->id)->where('status', 'approved')->count();
                                @endphp
                                <a href="{{ route('berita.show', $post) }}#comments" 
                                   class="comment-btn group flex items-center gap-1 text-gray-500 hover:text-blue-500 transition-colors"
                                   onclick="event.stopPropagation();">
                                    <i class="far fa-comment text-sm"></i>
                                    <span class="text-xs">{{ $commentsCount }}</span>
                                </a>
                                
                                <!-- Download Button -->
                                <a href="{{ route('berita.download', $post) }}" 
                                   class="download-btn group flex items-center gap-1 text-gray-500 hover:text-green-500 transition-colors" 
                                   onclick="event.stopPropagation();">
                                    <i class="fas fa-download text-sm"></i>
                                    <span class="text-xs download-count">{{ $post->views ?? 0 }}</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
    <div class="mt-8">
        {{ $posts->links() }}
    </div>
    @else
        <!-- No News -->
        <div class="text-center py-16">
            <div class="max-w-md mx-auto">
                <i class="fas fa-newspaper text-gray-400 text-6xl mb-6"></i>
                <p class="text-gray-600 mb-8">Berita akan ditampilkan di sini setelah ditambahkan melalui admin panel.</p>
                
                <!-- Sample News Categories -->
                <div class="bg-gray-50 rounded-lg p-6">
                    <h4 class="font-semibold text-gray-800 mb-4">Kategori Berita</h4>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="bg-white rounded-lg p-4 text-center">
                            <i class="fas fa-graduation-cap text-blue-600 text-2xl mb-2"></i>
                            <p class="text-sm text-gray-600">Pendidikan</p>
                        </div>
                        <div class="bg-white rounded-lg p-4 text-center">
                            <i class="fas fa-trophy text-yellow-600 text-2xl mb-2"></i>
                            <p class="text-sm text-gray-600">Prestasi</p>
                        </div>
                        <div class="bg-white rounded-lg p-4 text-center">
                            <i class="fas fa-calendar text-green-600 text-2xl mb-2"></i>
                            <p class="text-sm text-gray-600">Kegiatan</p>
                        </div>
                        <div class="bg-white rounded-lg p-4 text-center">
                            <i class="fas fa-bullhorn text-red-600 text-2xl mb-2"></i>
                            <p class="text-sm text-gray-600">Pengumuman</p>
                        </div>
                    </div>
                </div>
            </div>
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

.download-count {
    min-width: 20px;
    text-align: center;
}

.download-btn, .like-btn, .comment-btn {
    transition: all 0.2s ease;
    cursor: pointer;
}

.download-btn:hover, .like-btn:hover, .comment-btn:hover {
    transform: translateY(-2px);
}

.like-btn:hover i {
    animation: heartBeat 0.3s ease;
}

.comment-btn:hover i {
    animation: bounce 0.3s ease;
}

@keyframes heartBeat {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.2); }
}

@keyframes bounce {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-3px); }
}
 </style>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Download Button Handler
    document.querySelectorAll('.download-btn').forEach(btn => {
        btn.addEventListener('click', function(e){
            e.preventDefault();
            e.stopPropagation();
            
            const postId = this.dataset.postId;
            const countEl = this.querySelector('.download-count');
            
            if (countEl) {
                const currentCount = parseInt(countEl.textContent) || 0;
                countEl.textContent = currentCount + 1;
            }
            
            // Trigger download
            const downloadUrl = this.getAttribute('href');
            window.location.href = downloadUrl;
        });
    });
    
    // Like Button Handler
    document.querySelectorAll('.like-btn').forEach(btn => {
        btn.addEventListener('click', async function(e){
            e.preventDefault();
            e.stopPropagation();
            
            const postId = this.dataset.postId;
            const icon = this.querySelector('i');
            const counter = this.querySelector('span');
            
            try {
                // Send AJAX request
                const response = await fetch(`/posts/${postId}/like`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    }
                });
                
                const data = await response.json();
                
                if (data.success) {
                    // Update UI based on server response
                    if (data.liked) {
                        // Liked
                        icon.classList.remove('far');
                        icon.classList.add('fas');
                        this.classList.add('text-pink-500');
                        this.classList.remove('text-gray-500');
                    } else {
                        // Unliked
                        icon.classList.remove('fas');
                        icon.classList.add('far');
                        this.classList.remove('text-pink-500');
                        this.classList.add('text-gray-500');
                    }
                    
                    // Update counter with server data
                    counter.textContent = data.total_likes;
                }
            } catch (error) {
                console.error('Error toggling like:', error);
                alert('Gagal memproses like. Silakan coba lagi.');
            }
        });
    });
    
    // Comment Button Handler
    document.querySelectorAll('.comment-btn').forEach(btn => {
        btn.addEventListener('click', function(e){
            e.preventDefault();
            e.stopPropagation();
            
            // Get the post detail link
            const card = this.closest('.bg-white');
            const detailLink = card.querySelector('a[href*="berita"]');
            
            if (detailLink) {
                // Redirect to detail page where user can comment
                window.location.href = detailLink.href + '#comments';
            } else {
                alert('Halaman detail berita tidak ditemukan.');
            }
        });
    });
});
</script>
@endpush
