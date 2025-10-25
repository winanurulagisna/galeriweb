# Profile Feature - User Guide

## Fitur yang Sudah Tersedia

Halaman profil pengguna telah dibuat dengan desain modern seperti yang diminta. Saat ini fitur yang sudah berfungsi:

### ✅ Halaman Profile Utama
- Tampilan avatar dengan inisial nama
- Nama pengguna dan role (Buyer)
- Menu navigasi:
  - **Edit Profile** - Edit nama pengguna
  - **Notification** - Halaman notifikasi (coming soon)
  - **Shipping Address** - Halaman alamat pengiriman (coming soon)
  - **Change Password** - Ubah password
  - **Sign Out** - Keluar dari akun

### ✅ Halaman Edit Profile
- Edit nama pengguna (aktif)
- Username (disabled - akan aktif setelah migration)
- Gender (disabled - akan aktif setelah migration)
- Phone Number (disabled - akan aktif setelah migration)
- Email (read-only)

### ✅ Halaman Change Password
- Ubah password dengan validasi current password

### ✅ Halaman Notification & Shipping Address
- Tampilan placeholder untuk fitur yang akan datang

## Cara Mengakses

1. Login ke website
2. Klik avatar/nama Anda di header
3. Pilih menu "Profile" dari dropdown
4. Atau akses langsung: `/user/profile`

## Mengaktifkan Fitur Lengkap (Username, Gender, Phone)

Jika Anda ingin mengaktifkan fitur username, gender, dan phone number, jalankan perintah berikut:

```bash
php artisan migrate
```

Migration akan menambahkan kolom berikut ke tabel `users`:
- `username` (string, nullable, unique)
- `gender` (enum: male/female, nullable)
- `phone` (string, nullable)

Setelah migration berhasil, Anda perlu:

1. Update `app/Models/User.php` - tambahkan ke fillable:
```php
protected $fillable = [
    'name',
    'email',
    'password',
    'username',
    'gender',
    'phone',
    'otp_code',
    'otp_expires_at',
];
```

2. Update `app/Http/Controllers/User/UserProfileController.php` - method update:
```php
public function update(Request $request)
{
    $user = Auth::user();

    $validated = $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'username' => ['nullable', 'string', 'max:255', 'unique:users,username,' . $user->id],
        'gender' => ['nullable', 'in:male,female'],
        'phone' => ['nullable', 'string', 'max:20'],
    ]);

    $user->update($validated);

    return redirect()->route('user.profile.show')->with('success', 'Profil berhasil diperbarui!');
}
```

3. Update `resources/views/user/profile/edit.blade.php` - hapus atribut `disabled` dan ubah menjadi field aktif.

## Routes yang Tersedia

```php
// Profile routes (Auth & Verified required)
GET  /user/profile                    - Halaman profil utama
GET  /user/profile/edit               - Form edit profil
PUT  /user/profile                    - Update profil
GET  /user/profile/change-password    - Form ubah password
PUT  /user/profile/password           - Update password
GET  /user/profile/notification       - Halaman notifikasi
GET  /user/profile/shipping-address   - Halaman alamat pengiriman
```

## File yang Dibuat/Dimodifikasi

### Controllers
- `app/Http/Controllers/User/UserProfileController.php` (NEW)

### Views
- `resources/views/user/profile/show.blade.php` (NEW)
- `resources/views/user/profile/edit.blade.php` (NEW)
- `resources/views/user/profile/change-password.blade.php` (NEW)
- `resources/views/user/profile/notification.blade.php` (NEW)
- `resources/views/user/profile/shipping-address.blade.php` (NEW)
- `resources/views/components/user-dropdown.blade.php` (MODIFIED)

### Routes
- `routes/web.php` (MODIFIED)

### Migrations
- `database/migrations/2025_10_24_000000_add_profile_fields_to_users_table.php` (NEW)

## Desain

Halaman profil menggunakan:
- Tailwind CSS untuk styling
- Gradient teal/cyan untuk warna tema
- Rounded corners dan shadows untuk modern look
- Responsive design untuk mobile dan desktop
- Smooth transitions dan hover effects

## Catatan

- Saat ini hanya field `name` yang bisa diupdate
- Field lain (username, gender, phone) akan aktif setelah migration dijalankan
- Semua halaman profil memerlukan autentikasi dan email terverifikasi
- Password lama diperlukan untuk mengubah password
