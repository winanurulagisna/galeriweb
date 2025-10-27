<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Gallery;
use App\Models\Photo;
use App\Models\Profile;
use App\Models\Message;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class PublicController extends Controller
{
    /**
     * Display the home page with dynamic content
     */
    public function home()
    {
        // Get latest posts for news slider (only berita/terkini category)
        $latestPosts = Post::with(['category', 'petugas', 'photos'])
            ->where('status', 'published')
            ->whereHas('category', function($query) {
                $query->where('judul', 'like', '%berita%')
                      ->orWhere('judul', 'like', '%news%')
                      ->orWhere('judul', 'like', '%terkini%');
            })
            ->orderBy('created_at', 'desc')
            ->limit(6)
            ->get();

        // Get galleries for gallery section
        $galleries = Gallery::with(['photos'])
            ->where('status', 'active')
            ->orderBy('created_at', 'desc')
            ->limit(6)
            ->get();

        // Get latest messages
        $messages = Message::orderBy('created_at', 'desc')
            ->limit(6)
            ->get();

        // Get active ekstrakurikuler for home page (only ekstrakurikuler category)
        $ekstrakurikuler = Gallery::where('status', 'active')
            ->where('category', 'ekstrakurikuler')
            ->orderBy('title')
            ->limit(6)
            ->get();

        return view('public.home', compact('latestPosts', 'galleries', 'messages', 'ekstrakurikuler'));
    }

    /**
     * Display all news/posts
     */
    public function berita()
    {
        $posts = Post::with(['category', 'petugas', 'photos'])
            ->where('status', 'published')
            ->whereHas('category', function($query) {
                $query->where('judul', 'like', '%berita%')
                      ->orWhere('judul', 'like', '%news%')
                      ->orWhere('judul', 'like', '%terkini%');
            })
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        // Check if tables exist before querying
        $likedPostIds = [];
        if (\Illuminate\Support\Facades\Schema::hasTable('photo_likes')) {
            $sessionId = session()->getId();
            $likedPostIds = \App\Models\PostLike::where('session_id', $sessionId)
                ->pluck('photo_id')
                ->toArray();
        }

        // Add likes and comments count if tables exist
        if (\Illuminate\Support\Facades\Schema::hasTable('photo_likes') && 
            \Illuminate\Support\Facades\Schema::hasTable('photo_comments')) {
            $posts->load(['likes', 'comments']);
            foreach ($posts as $post) {
                $post->likes_count = $post->likes->count();
                $post->comments_count = $post->comments()->where('status', 'approved')->count();
            }
        } else {
            // Set default counts if tables don't exist
            foreach ($posts as $post) {
                $post->likes_count = 0;
                $post->comments_count = 0;
            }
        }

        $categories = Category::orderBy('judul')->get();

        return view('public.berita.index', compact('posts', 'categories', 'likedPostIds'));
    }

    /**
     * Display a specific post
     */
    public function showBerita(Post $post)
    {
        // Load photos relationship
        $post->load(['photos', 'category', 'petugas']);
        
        // Increment view count
        $post->increment('views');

        $relatedPosts = Post::with(['category', 'photos'])
            ->where('status', 'published')
            ->where('id', '!=', $post->id)
            ->where('kategori_id', $post->kategori_id)
            ->orderBy('created_at', 'desc')
            ->limit(4)
            ->get();

        return view('public.berita.show', compact('post', 'relatedPosts'));
    }

    /**
     * Download the post primary image and increment views as download counter
     */
    public function downloadBerita(Post $post)
    {
        // Increment existing 'views' column as download counter
        $post->increment('views');

        // Track download activity in photo_downloads table (using photo_id for post_id)
        if (auth()->check()) {
            \App\Models\PhotoDownload::create([
                'photo_id' => $post->id, // Menggunakan photo_id untuk menyimpan post_id
                'user_id' => auth()->id(),
            ]);
        }

        // Resolve image path stored like "/uploads/..." or null
        $relative = $post->image ?: '/images/default-berita.jpg';
        $path = public_path(ltrim($relative, '/'));
        if (!file_exists($path)) {
            $path = public_path('images/default-berita.jpg');
        }

        $ext = pathinfo($path, PATHINFO_EXTENSION) ?: 'jpg';
        $filename = 'berita-'.Str::slug($post->judul ?: 'unduhan').'.'.$ext;

        return response()->download($path, $filename);
    }

    /**
     * Display all galleries
     */
    public function gallery(Request $request)
    {
        // Get category filter from request (optional)
        $categoryFilter = $request->get('category');
        
        // Unified album list including ekstrakurikuler and acara sekolah
        // Note: 'berita' category removed from gallery - berita now has its own page at /berita
        // Support both integer (0) and string ('active', 'published') status
        $query = Gallery::with(['photos'])
            ->where(function($q) {
                $q->whereIn('status', ['active','published'])
                  ->orWhere('status', 0);
            })
            ->whereNotIn('category', ['berita'])
            // Hide unwanted/placeholder albums from public grid
            ->whereNotIn('title', ['Acara Sekolah', 'Album Acara Sekolah', 'Clasmeet', 'Classmeet']);
        
        // Apply category filter if provided (for direct URL access)
        if ($categoryFilter) {
            $categoryMap = [
                'acara' => 'acara sekolah',
                'ekstrakurikuler' => 'ekstrakurikuler',
                'berita' => 'berita'
            ];
            $dbCategory = $categoryMap[$categoryFilter] ?? $categoryFilter;
            $query->where('category', $dbCategory);
        }
        
        $albums = $query->orderBy('title')->get();

        // Cover image for synthetic 'Acara Sekolah' album card
        $acaraCover = Photo::whereHas('gallery', function($q){
                $q->where(function($q2) {
                    $q2->whereIn('status', ['active','published'])
                       ->orWhere('status', 0);
                })
                ->where('category', 'acara sekolah');
            })
            ->where('related_type', 'acara')
            ->orderBy('created_at', 'desc')
            ->value('file');

        // Find gallery to link: prefer title 'Acara Sekolah' IF it has acara photos; otherwise latest gallery with acara photos
        $acaraGallery = Gallery::where(function($q) {
                $q->whereIn('status', ['active','published'])
                  ->orWhere('status', 0);
            })
            ->where('category', 'acara sekolah')
            ->where('title', 'Acara Sekolah')
            ->whereHas('photos', function($q){ $q->where('related_type','acara'); })
            ->first();
        if (!$acaraGallery) {
            $acaraGallery = Gallery::where(function($q) {
                    $q->whereIn('status', ['active','published'])
                      ->orWhere('status', 0);
                })
                ->where('category', 'acara sekolah')
                ->whereHas('photos', function($q){ $q->where('related_type','acara'); })
                ->orderBy('created_at','desc')
                ->first();
        }

        return view('public.gallery.index', [
            'albums' => $albums,
            'acaraCover' => $acaraCover,
            'acaraGallery' => $acaraGallery,
        ]);
    }

    /**
     * Display a specific gallery
     */
    public function showGallery(Gallery $gallery)
    {
        // Check if tables exist
        $hasLikesTable = \Illuminate\Support\Facades\Schema::hasTable('photo_likes');
        $hasCommentsTable = \Illuminate\Support\Facades\Schema::hasTable('photo_comments');
        $hasDownloadsTable = \Illuminate\Support\Facades\Schema::hasTable('photo_downloads');

        // Load photos with counts from database tables
        $gallery->load([
            'photos' => function($q) use ($hasLikesTable, $hasCommentsTable, $hasDownloadsTable) {
                if ($hasLikesTable) {
                    $q->withCount('likes');
                }
                if ($hasCommentsTable) {
                    $q->with(['comments' => function($qc){
                        $qc->where('status', 'approved')->with('user')->latest()->limit(5);
                    }])->withCount(['comments' => function($qc){
                        $qc->where('status', 'approved');
                    }]);
                }
                if ($hasDownloadsTable) {
                    $q->withCount('downloads');
                }
            },
            'post'
        ]);

        // Determine which photos are liked by current session (only if table exists)
        $sessionId = session()->getId();
        $likedPhotoIds = [];
        if ($hasLikesTable && $gallery->photos && $gallery->photos->count() > 0) {
            $query = \App\Models\PhotoLike::whereIn('photo_id', $gallery->photos->pluck('id'));
            
            // Check for both authenticated users and guests
            if (auth()->check()) {
                $query->where('user_id', auth()->id());
            } else {
                $query->where('session_id', $sessionId);
            }
            
            $likedPhotoIds = $query->pluck('photo_id')->toArray();
        }

        $relatedGalleries = Gallery::with(['photos'])
            ->where('status', 'active')
            ->where('id', '!=', $gallery->id)
            ->when($gallery->category, function ($q) use ($gallery) {
                $q->where('category', $gallery->category);
            })
            ->when(isset($gallery->post_id) && $gallery->post_id, function ($q) use ($gallery) {
                $q->where('post_id', $gallery->post_id);
            })
            ->orderBy('created_at', 'desc')
            ->limit(4)
            ->get();
        // Load approved JSON comments grouped by photo_id
        $jsonCommentsByPhoto = [];
        try {
            $path = storage_path('app/komentar_temp.json');
            if (File::exists($path)) {
                $raw = File::get($path);
                $items = json_decode($raw, true) ?: [];
                foreach ($items as $it) {
                    if (($it['status'] ?? '') !== 'Disetujui') continue;
                    $pid = $it['photo_id'] ?? null;
                    if (!$pid) continue;
                    $jsonCommentsByPhoto[$pid] = $jsonCommentsByPhoto[$pid] ?? [];
                    $jsonCommentsByPhoto[$pid][] = $it;
                }
            }
        } catch (\Throwable $e) {
            $jsonCommentsByPhoto = [];
        }
        
        return view('public.gallery.show', [
            'gallery' => $gallery,
            'relatedGalleries' => $relatedGalleries,
            'likedPhotoIds' => $likedPhotoIds,
            'hasCommentsTable' => $hasCommentsTable,
            'hasDownloadsTable' => $hasDownloadsTable,
            'jsonCommentsByPhoto' => $jsonCommentsByPhoto,
        ]);
    }

    /**
     * Display aggregated 'Acara Sekolah' album (all acara photos)
     */
    public function galleryAcara(Request $request)
    {
        // Get photos that are linked to acara and belong to galleries categorized as 'acara sekolah'
        $photos = Photo::where('related_type', 'acara')
            ->whereHas('gallery', function($q){
                $q->whereIn('status', ['active','published'])
                  ->where('category', 'acara sekolah');
            })
            ->orderBy('created_at', 'desc')
            ->paginate(24);

        return view('public.gallery.acara', [
            'title' => 'Acara Sekolah',
            'photos' => $photos,
        ]);
    }

    /**
     * Display all ekstrakurikuler
     */
    public function ekstrakurikuler()
    {
        $ekstrakurikuler = Gallery::with(['photos'])
            ->where('status', 'active')
            ->where('category', 'ekstrakurikuler')
            ->orderBy('title')
            ->get();

        return view('public.ekstrakurikuler.index', compact('ekstrakurikuler'));
    }

    /**
     * Display a specific ekstrakurikuler
     */
    public function showEkstrakurikuler(Gallery $ekstrakurikuler)
    {
        $ekstrakurikuler->load(['photos']);
        
        $relatedEkstrakurikuler = Gallery::with(['photos'])
            ->where('status', 'active')
            ->where('id', '!=', $ekstrakurikuler->id)
            ->orderBy('title')
            ->limit(4)
            ->get();

        return view('public.ekstrakurikuler.show', compact('ekstrakurikuler', 'relatedEkstrakurikuler'));
    }

    /**
     * Display profile information
     */
    public function profil()
    {
        // Get profiles from database
        $profiles = Profile::orderBy('id', 'desc')->get();

        return view('public.profil.index', compact('profiles'));
    }

    /**
     * Display agenda/events
     */
    public function agenda()
    {
        // Show only posts with 'Agenda Sekolah' category
        $agenda = Post::with(['category', 'petugas', 'photos'])
            ->where('status', 'published')
            ->whereHas('category', function($query) {
                $query->where('judul', 'like', '%agenda sekolah%')
                      ->orWhere('judul', 'like', '%agenda%')
                      ->orWhere('judul', 'like', '%acara%')
                      ->orWhere('judul', 'like', '%event%');
            })
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        // Photo grid for Acara Sekolah: photos from galleries categorized as 'acara sekolah'
        $acaraGalleries = Gallery::with(['photos' => function($q){
                $q->where('related_type', 'acara');
            }])
            ->whereIn('status', ['active','published'])
            ->where('category', 'acara sekolah')
            ->whereHas('photos', function($q){ $q->where('related_type', 'acara'); })
            ->orderBy('created_at', 'desc')
            ->limit(24)
            ->get();

        $acaraPhotos = Photo::with(['gallery'])
            ->where('related_type','acara')
            ->whereHas('gallery', function($q){
                $q->whereIn('status', ['active','published'])->where('category','acara sekolah');
            })
            ->orderBy('created_at','desc')
            ->limit(16)
            ->get();

        return view('public.agenda.index', compact('agenda', 'acaraGalleries', 'acaraPhotos'));
    }

    /**
     * Display contact page
     */
    public function kontak()
    {
        return view('public.kontak.index');
    }

    /**
     * Store a message from contact form
     */
    public function storeMessage(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string|max:1000',
            'rating' => 'nullable|numeric|min:1|max:5'
        ]);

        $data = $request->only(['name','email','message']);
        // Store rating only if the column exists to avoid DB errors
        if (Schema::hasColumn('messages_new', 'rating')) {
            $data['rating'] = $request->input('rating');
        }

        Message::create($data);

        return redirect()->back()->with('success', 'Pesan Anda berhasil dikirim!');
    }

    /**
     * Search functionality
     */
    public function search(Request $request)
    {
        $query = $request->get('q');
        
        if (empty($query)) {
            return redirect()->back();
        }

        $results = [];

        // Search in posts (only berita/terkini category)
        $posts = Post::with(['category'])
            ->where('status', 'published')
            ->whereHas('category', function($query) {
                $query->where('judul', 'like', '%berita%')
                      ->orWhere('judul', 'like', '%news%')
                      ->orWhere('judul', 'like', '%terkini%');
            })
            ->where(function($q) use ($query) {
                $q->where('judul', 'like', "%{$query}%")
                  ->orWhere('isi', 'like', "%{$query}%");
            })
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Search in ekstrakurikuler (stored in galleries with ekstrakurikuler category)
        $ekstrakurikuler = Gallery::where('status', 'active')
            ->where('category', 'ekstrakurikuler')
            ->where(function($q) use ($query) {
                $q->where('title', 'like', "%{$query}%")
                  ->orWhere('description', 'like', "%{$query}%");
            })
            ->orderBy('title')
            ->limit(10)
            ->get();

        // Search in galleries
        $galleries = Gallery::with(['photos'])
            ->where('status', 'active')
            ->whereHas('photos', function($q) use ($query) {
                $q->where('judul', 'like', "%{$query}%");
            })
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('public.search.index', compact('query', 'posts', 'ekstrakurikuler', 'galleries'));
    }
}
