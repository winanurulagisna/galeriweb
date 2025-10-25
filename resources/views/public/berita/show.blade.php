@extends('public.layouts.app')

@section('title', $post->judul . ' - SMKN 4 KOTA BOGOR')

@section('content')
<div class="container mx-auto px-4 py-8">
    

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Content -->
        <div class="lg:col-span-2">
            <article class="bg-white rounded-xl shadow-lg overflow-hidden">
                <!-- Featured Image -->
                @if($post->image)
                <div class="aspect-video bg-gray-200">
                    <img src="{{ $post->image ?: '/images/default-berita.jpg' }}" 
                         alt="{{ $post->judul }}" 
                         class="w-full h-full object-cover">
                </div>
                @endif
                
                <div class="p-8">
                    <!-- Meta Information -->
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center space-x-4">
                            <span class="px-3 py-1 bg-blue-600 text-white rounded-full text-sm">
                                {{ $post->category ? $post->category->judul : 'Umum' }}
                            </span>
                            <span class="text-gray-500 text-sm">
                                <i class="fas fa-calendar mr-1"></i>
                                {{ $post->created_at->format('d M Y') }}
                            </span>
                            <span class="text-gray-500 text-sm">
                                <i class="fas fa-eye mr-1"></i>
                                {{ $post->views }} views
                            </span>
                        </div>
                    </div>

                    <!-- Title -->
                    <h1 class="text-3xl font-bold text-gray-800 mb-6 leading-tight">
                        {{ $post->judul }}
                    </h1>

                    <!-- Content -->
                    @php
                        // Utamakan kolom url; fallback ke parsing dari isi bila kosong
                        $externalUrl = $post->url ?? null;
                        $cleanContent = $post->isi;
                        if (!empty($externalUrl)) {
                            // hapus hanya kemunculan pertama dari isi bila ada
                            $cleanContent = preg_replace('/'.preg_quote($externalUrl, '/').'/', '', (string)$post->isi, 1);
                        } elseif (!empty($post->isi)) {
                            if (preg_match('/https?:\/\/[^\s"\']+/i', $post->isi, $m)) {
                                $externalUrl = $m[0];
                                $cleanContent = preg_replace('/'.preg_quote($externalUrl, '/').'/', '', $post->isi, 1);
                            }
                        }
                    @endphp
                    <div class="prose prose-lg max-w-none text-gray-700">
                        {!! $cleanContent !!}
                    </div>

                    @if($externalUrl)
                    <div class="mt-6">
                        <a href="{{ $externalUrl }}" target="_blank" rel="noopener nofollow" class="inline-flex items-center px-4 py-2 bg-[#023859] text-white rounded-lg hover:bg-[#012d46] transition-colors">
                            <i class="fas fa-link mr-2"></i>
                            Buka Sumber
                        </a>
                    </div>
                    @endif

                    <!-- Tags (if any) -->
                    @if($post->tags)
                    <div class="mt-8 pt-6 border-t border-gray-200">
                        <h3 class="text-sm font-semibold text-gray-800 mb-3">Tags:</h3>
                        <div class="flex flex-wrap gap-2">
                            @foreach(explode(',', $post->tags) as $tag)
                            <span class="px-3 py-1 bg-gray-100 text-gray-700 rounded-full text-sm">
                                {{ trim($tag) }}
                            </span>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <!-- Share Buttons -->
                    <div class="mt-8 pt-6 border-t border-gray-200">
                        <h3 class="text-sm font-semibold text-gray-800 mb-3">Bagikan:</h3>
                        <div class="flex space-x-4">
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}" 
                               target="_blank"
                               class="flex items-center space-x-2 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                                <i class="fab fa-facebook"></i>
                                <span>Facebook</span>
                            </a>
                            <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->url()) }}&text={{ urlencode($post->judul) }}" 
                               target="_blank"
                               class="flex items-center space-x-2 px-4 py-2 bg-blue-400 text-white rounded-lg hover:bg-blue-500 transition-colors">
                                <i class="fab fa-twitter"></i>
                                <span>Twitter</span>
                            </a>
                            <a href="https://wa.me/?text={{ urlencode($post->judul . ' - ' . request()->url()) }}" 
                               target="_blank"
                               class="flex items-center space-x-2 px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">
                                <i class="fab fa-whatsapp"></i>
                                <span>WhatsApp</span>
                            </a>
                        </div>
                    </div>
                </div>
            </article>
        </div>

        <!-- Sidebar -->
        <div class="space-y-8">
            <!-- Related Posts -->
            @if($relatedPosts && $relatedPosts->count() > 0)
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h2 class="text-xl font-bold text-gray-800 mb-6">Berita Terkait</h2>
                <div class="space-y-4">
                    @foreach($relatedPosts as $relatedPost)
                    <div class="flex space-x-4">
                        <div class="flex-shrink-0">
                            <div class="w-20 h-20 bg-gray-200 rounded-lg overflow-hidden">
                                <img src="{{ $relatedPost->image ?: '/images/default-berita.jpg' }}" 
                                     alt="{{ $relatedPost->judul }}" 
                                     class="w-full h-full object-cover">
                            </div>
                        </div>
                        <div class="flex-1">
                            <h3 class="font-semibold text-gray-800 mb-2 line-clamp-2">
                                <a href="{{ route('berita.show', $relatedPost) }}" 
                                   class="hover:text-blue-600 transition-colors">
                                    {{ $relatedPost->judul }}
                                </a>
                            </h3>
                            <p class="text-sm text-gray-500">
                                {{ $relatedPost->created_at->format('d M Y') }}
                            </p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Categories -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h2 class="text-xl font-bold text-gray-800 mb-6">Kategori</h2>
                <div class="space-y-2">
                    @php
                        $categories = \App\Models\Category::has('posts')->get();
                    @endphp
                    @foreach($categories as $category)
                    <a href="{{ route('berita.index', ['category' => $category->id]) }}" 
                       class="flex items-center justify-between p-3 bg-gray-50 rounded-lg hover:bg-blue-50 transition-colors">
                        <span class="text-gray-700">{{ $category->judul }}</span>
                        <span class="text-sm text-gray-500">{{ $category->posts->count() }}</span>
                    </a>
                    @endforeach
                </div>
            </div>

            

            <!-- Back to News -->
            <div class="bg-blue-50 rounded-xl p-6">
                <h3 class="text-lg font-semibold text-blue-800 mb-3">Ingin membaca berita lainnya?</h3>
                <p class="text-blue-700 mb-4">Jelajahi koleksi berita terbaru dari SMKN 4 KOTA BOGOR</p>
                <a href="{{ route('berita.index') }}" 
                   class="inline-flex items-center bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                    <i class="fas fa-newspaper mr-2"></i>
                    Lihat Semua Berita
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
.prose {
    line-height: 1.7;
}

.prose h1, .prose h2, .prose h3, .prose h4, .prose h5, .prose h6 {
    color: #1f2937;
    font-weight: 600;
    margin-top: 2rem;
    margin-bottom: 1rem;
}

.prose p {
    margin-bottom: 1.5rem;
}

.prose ul, .prose ol {
    margin-bottom: 1.5rem;
}

.prose li {
    margin-bottom: 0.5rem;
}

.prose img {
    border-radius: 0.5rem;
    margin: 1.5rem 0;
}

.prose blockquote {
    border-left: 4px solid #3b82f6;
    padding-left: 1rem;
    margin: 1.5rem 0;
    font-style: italic;
    color: #6b7280;
}

.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
@endsection