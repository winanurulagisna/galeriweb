# Dukungan Format HEIC

Sistem galeri sekarang mendukung format HEIC/HEIF dengan konversi otomatis ke JPEG untuk kompatibilitas browser.

## Fitur yang Ditambahkan

### 1. Upload HEIC di Admin Panel
- Admin dapat mengupload foto format HEIC/HEIF
- Sistem otomatis mengkonversi ke JPEG saat upload
- File asli HEIC dihapus setelah konversi berhasil

### 2. Accessor di Photo Model
- `optimal_url`: URL foto yang optimal berdasarkan dukungan browser
- `is_heic`: Boolean untuk mengecek apakah foto asli adalah HEIC
- `thumbnail_url`: URL thumbnail dengan fallback ke placeholder

### 3. Frontend Handling
- Foto HEIC ditampilkan dengan fallback ke placeholder jika browser tidak mendukung
- Indikator "HEIC" pada foto yang aslinya format HEIC
- Error handling dengan placeholder SVG

### 4. API Endpoints

#### Konversi HEIC Manual
```
POST /api/photos/convert-heic
{
    "photo_id": 123
}
```

#### Pembersihan Data Orphan
```
POST /api/photos/clean-orphan-data
```

### 5. Artisan Commands

#### Konversi Batch HEIC
```bash
# Konversi semua foto HEIC yang ada
php artisan photo:convert-heic

# Force konversi meskipun JPEG sudah ada
php artisan photo:convert-heic --force
```

#### Pembersihan Data Orphan
```bash
php artisan photo:clean-orphan-data
```

## Persyaratan Sistem

### ImageMagick Extension
Untuk konversi HEIC ke JPEG, diperlukan:
- PHP ImageMagick extension (`php-imagick`)
- ImageMagick dengan dukungan HEIC

### Instalasi ImageMagick (Ubuntu/Debian)
```bash
sudo apt-get update
sudo apt-get install imagemagick php-imagick
sudo systemctl restart apache2
```

### Instalasi ImageMagick (Windows XAMPP)
1. Download ImageMagick untuk Windows
2. Install ImageMagick
3. Download php_imagick.dll untuk versi PHP yang sesuai
4. Copy ke folder ext/ dan tambahkan ke php.ini:
   ```
   extension=imagick
   ```

## Dukungan Browser

### Browser yang Mendukung HEIC
- Safari 11+ (macOS/iOS)
- iOS Safari (semua versi modern)

### Browser yang Tidak Mendukung HEIC
- Chrome (semua versi)
- Firefox (semua versi)
- Edge (semua versi)

Untuk browser yang tidak mendukung, sistem otomatis:
1. Menampilkan versi JPEG jika tersedia
2. Menampilkan placeholder jika tidak ada versi JPEG

## Troubleshooting

### Foto HEIC Tidak Muncul
1. Cek apakah ImageMagick terinstall:
   ```bash
   php -m | grep imagick
   ```

2. Jalankan konversi manual:
   ```bash
   php artisan photo:convert-heic
   ```

3. Cek log error untuk detail masalah

### Konversi Gagal
- Pastikan ImageMagick mendukung HEIC
- Cek permission folder images/
- Cek space disk yang tersedia

## File yang Dimodifikasi

### Models
- `app/Models/Photo.php` - Accessor untuk HEIC handling

### Controllers
- `app/Http/Controllers/Api/PhotosController.php` - API endpoints
- `app/Http/Controllers/User/UserActivityController.php` - AJAX responses
- `app/Http/Controllers/User/UserProfileController.php` - Profile statistics

### Helpers
- `app/Helpers/ImageHelper.php` - Utility functions untuk HEIC

### Commands
- `app/Console/Commands/ConvertHeicPhotos.php` - Batch conversion
- `app/Console/Commands/CleanOrphanPhotoData.php` - Data cleanup

### Frontend
- `resources/views/user/profile/show.blade.php` - Profile display
- `public/admin/pages/galeri.php` - Admin upload

### Assets
- `public/images/placeholder.svg` - Fallback image

## Monitoring

### Log Files
- Konversi HEIC: Check error_log untuk pesan konversi
- Upload errors: Check Laravel logs

### Database
- Foto HEIC yang belum dikonversi:
  ```sql
  SELECT * FROM foto WHERE file LIKE '%.heic' OR file LIKE '%.heif';
  ```

### Performance
- Konversi HEIC membutuhkan CPU dan memory
- Pertimbangkan menjalankan konversi batch di off-peak hours
- Monitor disk space untuk file hasil konversi
