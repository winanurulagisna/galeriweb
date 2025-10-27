# Perbaikan Count Komentar di Halaman Profil User

## Masalah
❌ Jumlah komentar di halaman profil user menunjukkan **0**
❌ Padahal user sudah punya komentar yang disetujui admin
❌ `UserProfileController` hanya menghitung dari database, bukan JSON

## Solusi
✅ Update `UserProfileController` untuk menghitung dari **kedua sumber**:
- Database comments (dengan status 'approved')  
- JSON comments (dengan status 'Disetujui')

## Perubahan yang Dilakukan

### UserProfileController.php
```php
// Sebelum: Hanya database
$commentsCount = DB::table('photo_comments')
    ->where('user_id', $user->id)
    ->count();

// Sesudah: Database + JSON
$commentsCount = 0;

// Count from database
$commentsCount += DB::table('photo_comments')
    ->where('user_id', $user->id)
    ->where('status', 'approved')
    ->count();

// Count from JSON file (approved comments)
$path = storage_path('app/komentar_temp.json');
$comments = json_decode(File::get($path), true) ?: [];
$jsonCommentsCount = collect($comments)->filter(function($comment) use ($user) {
    return $comment['user_id'] == $user->id && 
           $comment['status'] === 'Disetujui';
})->count();
$commentsCount += $jsonCommentsCount;
```

## Testing Result
✅ User wina (ID: 6) memiliki:
- **2 komentar** yang sudah disetujui di JSON
- **0 komentar** di database
- **Total: 2 komentar** (seharusnya muncul di profil)

## Status
🟢 **SELESAI** - Sekarang jumlah komentar di profil user akan menampilkan total yang benar!

Refresh halaman profil untuk melihat perubahan.
