# 📥 Dokumentasi Sistem Download Foto Berita
## Web Galeri Sekolah SMKN 4 Bogor

---

## 🎯 Overview

Sistem download foto berita memungkinkan user untuk:
- 📥 **Download foto pertama** dari setiap berita
- 📊 **Track aktivitas download** ke tabel `photo_downloads`
- 👤 **Melihat riwayat download** di profil user
- 📈 **Counter download otomatis** bertambah di halaman berita

---

## 🔄 Alur Kerja Sistem

### **Flow Download Foto Berita:**

```
User klik tombol Download di halaman berita
    ↓
Controller: downloadBerita(Post $post)
    ↓
1. Ambil foto PERTAMA dari post (bukan random dari gallery)
    ↓
2. Track ke tabel photo_downloads:
   - photo_id (ID foto yang didownload)
   - user_id (ID user jika login, null jika guest)
   - session_id (untuk tracking guest)
   - ip (IP address user)
   - user_agent (Browser info)
   - downloaded_at (timestamp)
    ↓
3. Increment downloads_count di tabel posts_new
    ↓
4. Return file download ke browser
    ↓
User mendapat file foto
```

---

## 📊 Struktur Database

### **Tabel `posts_new`**
```sql
CREATE TABLE posts_new (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    judul VARCHAR(255),
    isi TEXT,
    kategori_id BIGINT,
    petugas_id BIGINT,
    status VARCHAR(50),
    views INT DEFAULT 0,
    downloads_count BIGINT DEFAULT 0,  -- ← Counter download
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
```

### **Tabel `photos`**
```sql
CREATE TABLE photos (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    gallery_id BIGINT,
    file_path VARCHAR(255),
    caption TEXT,
    related_type VARCHAR(50),  -- 'berita', 'photo', 'acara'
    related_id BIGINT,         -- ID dari posts_new jika related_type = 'berita'
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
```

### **Tabel `photo_downloads`**
```sql
CREATE TABLE photo_downloads (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    photo_id BIGINT,           -- FK ke photos.id
    user_id BIGINT NULL,       -- FK ke users.id (null jika guest)
    session_id VARCHAR(255),   -- Session ID untuk guest tracking
    ip VARCHAR(45),            -- IP address
    user_agent TEXT,           -- Browser info
    downloaded_at TIMESTAMP,   -- Waktu download
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    
    FOREIGN KEY (photo_id) REFERENCES photos(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
```

---

## 🔗 Relasi Model

### **Model `Post`**
```php
class Post extends Model
{
    protected $table = 'posts_new';
    
    protected $fillable = [
        'judul', 'isi', 'kategori_id', 'petugas_id', 
        'status', 'views', 'downloads_count'
    ];
    
    // Relasi ke photos (One-to-Many)
    public function photos()
    {
        return $this->hasMany(Photo::class, 'related_id')
            ->where('related_type', 'berita')
            ->orderBy('created_at', 'desc');
    }
    
    // Accessor untuk get foto pertama
    public function getImageAttribute()
    {
        $firstPhoto = $this->photos()->first();
        return $firstPhoto ? $firstPhoto->file_path : '/images/default-news.jpg';
    }
    
    // Get download count
    public function getDownloadsCountAttribute($value)
    {
        return $value ?? 0;
    }
}
```

### **Model `Photo`**
```php
class Photo extends Model
{
    protected $fillable = [
        'gallery_id', 'file_path', 'caption', 
        'related_type', 'related_id'
    ];
    
    // Relasi ke downloads (One-to-Many)
    public function downloads()
    {
        return $this->hasMany(PhotoDownload::class, 'photo_id');
    }
    
    // Get total downloads
    public function downloadsCount()
    {
        return $this->downloads()->count();
    }
}
```

### **Model `PhotoDownload`**
```php
class PhotoDownload extends Model
{
    protected $fillable = [
        'photo_id', 'user_id', 'session_id', 
        'ip', 'user_agent', 'downloaded_at'
    ];
    
    protected $dates = [
        'downloaded_at', 'created_at', 'updated_at'
    ];
    
    // Relasi ke Photo
    public function photo()
    {
        return $this->belongsTo(Photo::class);
    }
    
    // Relasi ke User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
```

### **Model `User`**
```php
class User extends Authenticatable
{
    // Relasi ke photo downloads (One-to-Many)
    public function photoDownloads()
    {
        return $this->hasMany(PhotoDownload::class);
    }
    
    // Get downloaded photos (Many-to-Many through photo_downloads)
    public function downloadedPhotos()
    {
        return $this->belongsToMany(Photo::class, 'photo_downloads')
            ->withTimestamps()
            ->orderBy('photo_downloads.created_at', 'desc');
    }
}
```

---

## 💻 Controller Implementation

### **PublicController.php**

```php
/**
 * Download the post primary image and increment download counter
 * Downloads the FIRST PHOTO of the post (not random from gallery)
 */
public function downloadBerita(Post $post)
{
    // Get the FIRST photo from THIS specific post
    $photo = $post->photos()->first();

    // If no photo found, use default image
    if (!$photo) {
        $imagePath = '/images/default-berita.jpg';
        $filePath = public_path($imagePath);
        $filename = 'berita-' . Str::slug($post->judul ?: 'unduhan') . '.jpg';
        return response()->download($filePath, $filename);
    }

    // Track download activity in photo_downloads table
    try {
        \App\Models\PhotoDownload::create([
            'photo_id' => $photo->id,
            'user_id' => auth()->id(), // null if guest
            'session_id' => session()->getId(),
            'ip' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'downloaded_at' => now(),
        ]);
    } catch (\Exception $e) {
        // Log error but don't stop the download
        \Log::warning('Failed to log photo download for berita', [
            'post_id' => $post->id,
            'photo_id' => $photo->id,
            'error' => $e->getMessage()
        ]);
    }

    // Increment download counter on post
    $post->increment('downloads_count');

    // Prepare file for download
    $filePath = public_path(ltrim($photo->file_path, '/'));
    
    // Fallback to default if file not found
    if (!file_exists($filePath)) {
        $filePath = public_path('images/default-berita.jpg');
    }

    $filename = 'berita-' . Str::slug($post->judul ?: 'unduhan') . '-' . $photo->id . '.' . pathinfo($filePath, PATHINFO_EXTENSION);

    return response()->download($filePath, $filename);
}
```

---

## 👤 Profil User - Tab Downloads

### **UserActivityController.php**

```php
/**
 * Get user's downloaded photos and posts (berita)
 */
public function getDownloadedPhotos(Request $request)
{
    $user = Auth::user();
    $page = $request->get('page', 1);
    $perPage = 12;
    
    // Get ALL photo downloads
    $allDownloads = PhotoDownload::where('user_id', $user->id)
        ->with(['photo.gallery'])
        ->orderBy('created_at', 'desc')
        ->get();

    // Filter only photos that exist
    $photoDownloads = $allDownloads->filter(function($download) {
        return $download->photo !== null;
    })->unique('photo_id');
    
    $downloadedPhotos = $photoDownloads->values();
    
    if ($request->ajax()) {
        $offset = ($page - 1) * $perPage;
        $photos = $downloadedPhotos->slice($offset, $perPage);
        
        // Transform photos to include berita info
        $transformedPhotos = $photos->map(function($download) {
            $photo = $download->photo;
            if ($photo) {
                // Check if this is a berita photo
                $isBeritaPhoto = ($photo->related_type ?? null) === 'berita';
                
                // Add berita info if applicable
                if ($isBeritaPhoto && $photo->related_id) {
                    $photo->is_berita = true;
                    $photo->berita_url = '/berita/' . $photo->related_id;
                    
                    // Get berita title
                    $post = \App\Models\Post::find($photo->related_id);
                    if ($post) {
                        $photo->judul = $post->judul;
                        $photo->berita_title = $post->judul;
                    }
                }
            }
            return $download;
        });
        
        return response()->json([
            'success' => true,
            'photos' => $transformedPhotos->values(),
            'hasMore' => $downloadedPhotos->count() > ($offset + $perPage)
        ]);
    }
    
    return $downloadedPhotos;
}
```

---

## 🎨 Frontend View

### **Halaman Berita (show.blade.php)**

```blade
<!-- Download Button -->
@auth
    @if(auth()->user()->hasVerifiedEmail())
        <a href="{{ route('berita.download', $post) }}" 
           class="flex items-center gap-2 px-4 py-2 bg-green-50 text-green-600 rounded-lg transition-all duration-200 hover:scale-105 hover:bg-green-100">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                <polyline points="7 10 12 15 17 10"></polyline>
                <line x1="12" y1="15" x2="12" y2="3"></line>
            </svg>
            <span class="font-semibold">{{ $post->downloads_count ?? 0 }}</span>
            <span class="text-sm">Unduh</span>
        </a>
    @else
        <!-- User belum verifikasi email -->
        <div class="flex items-center gap-2 px-4 py-2 bg-yellow-50 text-yellow-600 rounded-lg">
            <span class="text-sm">Verifikasi email untuk download</span>
        </div>
    @endif
@else
    <!-- Guest user - harus login -->
    <div class="flex items-center gap-2 px-4 py-2 bg-gray-100 text-gray-500 rounded-lg">
        <span class="text-sm">Login untuk download</span>
    </div>
@endauth
```

### **Profil User - Tab Downloads**

```blade
<div class="tab-content" id="downloads">
    <div class="photo-grid grid grid-cols-1 md:grid-cols-3 gap-4">
        @foreach($downloads as $download)
            @php
                $photo = $download->photo;
                $isBerita = ($photo->related_type ?? null) === 'berita';
            @endphp
            
            <div class="photo-card">
                @if($isBerita)
                    <!-- Link ke halaman berita -->
                    <a href="/berita/{{ $photo->related_id }}">
                        <img src="{{ $photo->optimal_url }}" alt="{{ $photo->caption }}">
                        <div class="photo-info">
                            <p class="font-semibold">{{ $photo->berita_title ?? 'Berita' }}</p>
                            <small>{{ $download->created_at->diffForHumans() }}</small>
                        </div>
                    </a>
                @else
                    <!-- Link ke galeri -->
                    <a href="/gallery/{{ $photo->gallery_id }}">
                        <img src="{{ $photo->optimal_url }}" alt="{{ $photo->caption }}">
                        <div class="photo-info">
                            <p>{{ $photo->caption }}</p>
                            <small>{{ $download->created_at->diffForHumans() }}</small>
                        </div>
                    </a>
                @endif
            </div>
        @endforeach
    </div>
</div>
```

---

## 🔐 Routes

```php
// routes/web.php

// Public Routes
Route::get('/berita', [PublicController::class, 'berita'])->name('berita.index');
Route::get('/berita/{post}', [PublicController::class, 'showBerita'])->name('berita.show');
Route::get('/berita/{post}/download', [PublicController::class, 'downloadBerita'])->name('berita.download');

// User Routes (Authenticated)
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/user/downloads', [UserActivityController::class, 'downloads'])->name('user.downloads');
    Route::get('/user/activity/downloads', [UserActivityController::class, 'getDownloadedPhotos'])->name('user.activity.downloads');
});
```

---

## 📈 Query untuk Statistik

### **Total Download per Berita**
```sql
SELECT 
    p.id,
    p.judul,
    p.downloads_count,
    COUNT(DISTINCT pd.id) as actual_downloads
FROM posts_new p
LEFT JOIN photos ph ON ph.related_id = p.id AND ph.related_type = 'berita'
LEFT JOIN photo_downloads pd ON pd.photo_id = ph.id
WHERE p.status = 'published'
GROUP BY p.id
ORDER BY p.downloads_count DESC;
```

### **User dengan Download Terbanyak**
```sql
SELECT 
    u.id,
    u.name,
    u.email,
    COUNT(pd.id) as total_downloads
FROM users u
JOIN photo_downloads pd ON pd.user_id = u.id
GROUP BY u.id
ORDER BY total_downloads DESC
LIMIT 10;
```

### **Foto Berita Paling Banyak Didownload**
```sql
SELECT 
    ph.id,
    p.judul as berita_title,
    ph.file_path,
    COUNT(pd.id) as download_count
FROM photos ph
JOIN posts_new p ON p.id = ph.related_id
LEFT JOIN photo_downloads pd ON pd.photo_id = ph.id
WHERE ph.related_type = 'berita'
GROUP BY ph.id
ORDER BY download_count DESC
LIMIT 10;
```

---

## 🎯 Fitur Utama

### ✅ **Yang Sudah Diimplementasi:**

1. **Download Foto Spesifik**
   - Download foto PERTAMA dari berita (bukan random)
   - Fallback ke default image jika tidak ada foto

2. **Tracking Lengkap**
   - Simpan ke `photo_downloads` dengan semua field:
     - `photo_id` - ID foto yang didownload
     - `user_id` - ID user (null jika guest)
     - `session_id` - Session ID untuk guest tracking
     - `ip` - IP address user
     - `user_agent` - Browser info
     - `downloaded_at` - Timestamp download

3. **Counter Otomatis**
   - `downloads_count` di tabel `posts_new` auto increment
   - Tampil di halaman berita

4. **Profil User**
   - Tab "Downloads" menampilkan semua foto yang pernah didownload
   - Support foto galeri DAN foto berita
   - Link langsung ke halaman berita/galeri

5. **Security**
   - Guest user bisa download (tracked via session_id)
   - Logged user tracked via user_id
   - Error handling tidak menghentikan download

---

## 🐛 Troubleshooting

### **Error: Column 'downloads_count' not found**

**Solusi:**
```bash
php artisan migrate
```

Atau manual:
```sql
ALTER TABLE posts_new ADD COLUMN downloads_count BIGINT DEFAULT 0 AFTER views;
```

---

### **Error: Photo not found**

**Penyebab:** Berita tidak punya foto

**Solusi:** Sistem otomatis fallback ke `default-berita.jpg`

---

### **Download count tidak bertambah**

**Cek:**
1. Apakah migration `downloads_count` sudah dijalankan?
2. Apakah ada error di log? (`storage/logs/laravel.log`)
3. Coba clear cache: `php artisan cache:clear`

---

## 📝 Summary

### **Alur Lengkap:**

```
1. User klik download di halaman berita
   ↓
2. Controller ambil foto PERTAMA dari post
   ↓
3. Track ke photo_downloads (photo_id, user_id, session_id, ip, user_agent, downloaded_at)
   ↓
4. Increment downloads_count di posts_new
   ↓
5. Return file download
   ↓
6. User dapat file foto
   ↓
7. Foto muncul di tab "Downloads" profil user
```

### **Key Points:**

✅ Download **foto spesifik** dari berita (foto pertama)  
✅ Track **semua field** ke `photo_downloads`  
✅ Support **guest & registered users**  
✅ Counter **otomatis bertambah**  
✅ Muncul di **profil user**  
✅ **Error handling** tidak menghentikan download  

---

**Dibuat untuk:** Web Galeri Sekolah SMKN 4 Bogor  
**Tanggal:** 10 November 2025  
**Framework:** Laravel 12  
**Fitur:** Download Foto Berita dengan Tracking
