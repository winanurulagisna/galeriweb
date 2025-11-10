@extends('public.layouts.app')

@section('title', 'Berita Sekolah - SMKN 4 KOTA BOGOR')

@section('content')
<div class="container mx-auto px-4 py-8">
    

    <div class="text-center mb-6">
        <h1 class="text-xl md:text-2xl font-bold text-gray-800">Berita Sekolah</h1>
        <p class="text-xs md:text-sm text-gray-600 max-w-2xl mx-auto">Informasi terbaru dan berita penting dari SMKN 4 KOTA BOGOR</p>
    </div>

    @if(isset($posts) && $posts->count() > 0)
        <!-- Responsive card grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-5">
            @foreach($posts as $post)
            <div class="bg-white border border-gray-100 shadow-sm hover:shadow-md rounded-xl overflow-hidden transition h-full flex flex-col">
                <a href="{{ route('berita.show', $post) }}" class="block group">
                    <div class="aspect-[16/9] bg-gray-200 overflow-hidden">
                        @php $img = $post->image ? 'http://localhost:8000'.$post->image : 'http://localhost:8000/images/default-berita.jpg'; @endphp
                        <img src="{{ $img }}" alt="{{ $post->judul }}" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105">
                    </div>
                </a>
                <div class="p-3 md:p-4 flex-1 flex flex-col">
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
                                    $isLiked = auth()->check() && \App\Models\PostLike::where('photo_id', $post->id)->where('user_id', auth()->id())->exists();
                                    $likesCount = \App\Models\PostLike::where('photo_id', $post->id)->count();
                                @endphp
                                <form method="POST" action="{{ route('post.like', $post) }}" class="inline like-form" data-post-id="{{ $post->id }}" onclick="event.stopPropagation();">
                                    @csrf
                                    <button type="submit" class="like-btn group flex items-center gap-1 transition-colors {{ $isLiked ? 'text-pink-500' : 'text-gray-500 hover:text-pink-500' }}" data-liked="{{ $isLiked ? 'true' : 'false' }}">
                                        <i class="{{ $isLiked ? 'fas' : 'far' }} fa-heart group-hover:fas text-sm like-icon"></i>
                                        <span class="text-xs like-count">{{ $likesCount }}</span>
                                    </button>
                                </form>
                                
                                <!-- Comment Button -->
                                @php
                                    $commentsCount = \App\Models\PostComment::where('photo_id', $post->id)->where('comment_type', 'post')->where('status', 'approved')->count();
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
    
    // Like Button Handler with improved error handling and UI feedback
    document.querySelectorAll('.like-form').forEach(form => {
        form.addEventListener('submit', async function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            const btn = this.querySelector('.like-btn');
            const icon = btn.querySelector('.like-icon');
            const counter = btn.querySelector('.like-count');
            const postId = this.dataset.postId;
            
            // Disable button during request
            btn.disabled = true;
            btn.style.opacity = '0.6';
            
            try {
                const response = await fetch(this.action, {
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
                        // Liked state
                        icon.classList.remove('far');
                        icon.classList.add('fas');
                        btn.classList.add('text-pink-500');
                        btn.classList.remove('text-gray-500');
                        btn.dataset.liked = 'true';
                    } else {
                        // Unliked state
                        icon.classList.remove('fas');
                        icon.classList.add('far');
                        btn.classList.remove('text-pink-500');
                        btn.classList.add('text-gray-500');
                        btn.dataset.liked = 'false';
                    }
                    
                    // Update counter with server data
                    counter.textContent = data.total_likes;
                    
                    // Show success message briefly
                    if (data.message) {
                        showToast(data.message, 'success');
                    }
                } else {
                    // Handle error response
                    showToast(data.message || 'Gagal memproses like', 'error');
                    
                    // Redirect to login if unauthorized
                    if (response.status === 401) {
                        setTimeout(() => {
                            window.location.href = '/login';
                        }, 2000);
                    }
                }
            } catch (error) {
                console.error('Error toggling like:', error);
                showToast('Terjadi kesalahan. Silakan coba lagi.', 'error');
            } finally {
                // Re-enable button
                btn.disabled = false;
                btn.style.opacity = '1';
            }
        });
    });
    
    // Simple toast notification function
    function showToast(message, type = 'info') {
        const toast = document.createElement('div');
        toast.className = `fixed top-4 right-4 z-50 px-4 py-2 rounded-lg text-white text-sm transition-all duration-300 ${
            type === 'success' ? 'bg-green-500' : 
            type === 'error' ? 'bg-red-500' : 'bg-blue-500'
        }`;
        toast.textContent = message;
        
        document.body.appendChild(toast);
        
        // Show toast
        setTimeout(() => toast.classList.add('opacity-100'), 100);
        
        // Hide and remove toast
        setTimeout(() => {
            toast.classList.add('opacity-0');
            setTimeout(() => document.body.removeChild(toast), 300);
        }, 3000);
    }
    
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
