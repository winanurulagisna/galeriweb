<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\Rules\Password;

class UserProfileController extends Controller
{
    /**
     * Display the user's profile.
     */
    public function show()
    {
        $user = Auth::user();
        
        // Get statistics
        // Likes are tracked by user_id for logged in users
        $likesCount = \DB::table('photo_likes')
            ->where('user_id', $user->id)
            ->count();
            
        // Comments are tracked in both database and JSON file
        $commentsCount = 0;
        
        // Count from database
        try {
            if (\Schema::hasTable('photo_comments')) {
                $commentsCount += \DB::table('photo_comments')
                    ->where('user_id', $user->id)
                    ->where('status', 'approved')
                    ->count();
            }
        } catch (\Exception $e) {
            // Ignore database errors
        }
        
        // Count from JSON file (approved comments)
        try {
            $path = storage_path('app/komentar_temp.json');
            if (File::exists($path)) {
                $raw = File::get($path);
                $comments = json_decode($raw, true) ?: [];
                $jsonCommentsCount = collect($comments)->filter(function($comment) use ($user) {
                    return isset($comment['user_id']) && 
                           $comment['user_id'] == $user->id && 
                           ($comment['status'] ?? '') === 'Disetujui';
                })->count();
                $commentsCount += $jsonCommentsCount;
            }
        } catch (\Exception $e) {
            // Ignore JSON errors
        }
            
        // Downloads are tracked in database
        // Count only photos from gallery + berita with images
        $downloadsCount = 0;
        try {
            if (\Schema::hasTable('photo_downloads')) {
                // Count photo gallery downloads
                $photoDownloads = \DB::table('photo_downloads')
                    ->where('user_id', $user->id)
                    ->get();
                
                foreach ($photoDownloads as $download) {
                    // Check if it's a photo from gallery
                    $isPhoto = \DB::table('foto')
                        ->where('id', $download->photo_id)
                        ->whereNull('related_type')
                        ->exists();
                    
                    if ($isPhoto) {
                        $downloadsCount++;
                    } else {
                        // Check if it's a berita with kategori_id = 1 and has photo
                        $post = \App\Models\Post::with('photos')->find($download->photo_id);
                        if ($post && $post->kategori_id == 1 && $post->image) {
                            $downloadsCount++;
                        }
                    }
                }
            }
        } catch (\Exception $e) {
            $downloadsCount = 0;
        }
        
        // Get recent activity photos (preview)
        $recentLikes = \App\Models\PhotoLike::where('user_id', $user->id)
            ->with(['photo' => function($q) {
                $q->with('gallery');
            }])
            ->orderBy('created_at', 'desc')
            ->limit(6)
            ->get();

        $recentDownloads = \App\Models\PhotoDownload::where('user_id', $user->id)
            ->with(['photo' => function($q) {
                $q->with('gallery');
            }])
            ->orderBy('created_at', 'desc')
            ->limit(6)
            ->get()
            ->unique('photo_id')
            ->values();
        
        // Get liked posts (berita) - hanya kategori "Berita Terkini" (kategori_id = 1)
        $likedPosts = \App\Models\PostLike::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->limit(6)
            ->get()
            ->map(function($like) {
                $post = \App\Models\Post::with('photos')->find($like->photo_id);
                // Filter hanya Berita Terkini (kategori_id = 1)
                return ($post && $post->kategori_id == 1) ? $post : null;
            })
            ->filter(); // Remove nulls
        
        // Get commented posts (berita) - hanya kategori "Berita Terkini"
        $commentedPosts = \App\Models\PostComment::where('user_id', $user->id)
            ->where('status', 'approved')
            ->orderBy('created_at', 'desc')
            ->limit(6)
            ->get()
            ->map(function($comment) {
                $post = \App\Models\Post::with('photos')->find($comment->photo_id);
                return ($post && $post->kategori_id == 1) ? $post : null;
            })
            ->filter()
            ->unique('id')
            ->values();
        
        // Get downloaded posts (berita) - hanya kategori "Berita Terkini"
        $downloadedPosts = \App\Models\PhotoDownload::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function($download) {
                $post = \App\Models\Post::with('photos')->find($download->photo_id);
                return ($post && $post->kategori_id == 1) ? $post : null;
            })
            ->filter()
            ->unique('id')
            ->take(6)
            ->values();

        return view('user.profile.show', [
            'user' => $user,
            'likesCount' => $likesCount,
            'commentsCount' => $commentsCount,
            'downloadsCount' => $downloadsCount,
            'recentLikes' => $recentLikes,
            'recentDownloads' => $recentDownloads,
            'likedPosts' => $likedPosts,
            'commentedPosts' => $commentedPosts,
            'downloadedPosts' => $downloadedPosts,
        ]);
    }

    /**
     * Show the form for editing the user's profile.
     */
    public function edit()
    {
        return view('user.profile.edit', [
            'user' => Auth::user()
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['nullable', 'string', 'max:50'],
            'gender' => ['nullable', 'in:male,female,other'],
            // allow +, digits, spaces, dashes, parentheses; 7-20 chars total
            'phone' => ['nullable', 'string', 'max:20', 'regex:/^[+0-9][0-9\s\-()]{6,19}$/'],
        ], [
            'phone.regex' => 'Format nomor telepon tidak valid.',
        ]);

        $user->update([
            'name' => $validated['name'],
            'username' => $validated['username'] ?? null,
            'gender' => $validated['gender'] ?? null,
            'phone' => $validated['phone'] ?? null,
        ]);

        return redirect()->route('user.profile.show')->with('success', 'Profil berhasil diperbarui!');
    }

    /**
     * Show the form for changing password.
     */
    public function editPassword()
    {
        return view('user.profile.change-password');
    }

    /**
     * Update the user's password.
     */
    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', Password::defaults(), 'confirmed'],
        ]);

        Auth::user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('user.profile.show')->with('success', 'Password berhasil diubah!');
    }

    /**
     * Show notification settings.
     */
    public function notification()
    {
        return view('user.profile.notification', [
            'user' => Auth::user()
        ]);
    }

    /**
     * Show shipping address.
     */
    public function shippingAddress()
    {
        return view('user.profile.shipping-address', [
            'user' => Auth::user()
        ]);
    }
}
