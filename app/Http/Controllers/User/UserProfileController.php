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
        // Likes are tracked by session_id only
        $likesCount = \DB::table('photo_likes')
            ->where('session_id', session()->getId())
            ->count();
            
        // Comments are stored in JSON file
        $commentsCount = 0;
        try {
            $path = storage_path('app/komentar_temp.json');
            if (File::exists($path)) {
                $raw = File::get($path);
                $comments = json_decode($raw, true) ?: [];
                // Count comments by this user that are approved
                $commentsCount = collect($comments)->filter(function($comment) use ($user) {
                    return isset($comment['user_id']) && 
                           $comment['user_id'] == $user->id && 
                           ($comment['status'] ?? '') === 'approved';
                })->count();
            }
        } catch (\Exception $e) {
            $commentsCount = 0;
        }
            
        // Downloads are stored in JSON file
        $downloadsCount = 0;
        try {
            $path = storage_path('app/photo_downloads.json');
            if (File::exists($path)) {
                $raw = File::get($path);
                $downloads = json_decode($raw, true) ?: [];
                // Count downloads by this user
                $downloadsCount = collect($downloads)->filter(function($download) use ($user) {
                    return isset($download['user_id']) && $download['user_id'] == $user->id;
                })->count();
            }
        } catch (\Exception $e) {
            $downloadsCount = 0;
        }
        
        return view('user.profile.show', [
            'user' => $user,
            'likesCount' => $likesCount,
            'commentsCount' => $commentsCount,
            'downloadsCount' => $downloadsCount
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
        ]);

        // Only update name for now (until migration is run)
        $user->update([
            'name' => $validated['name']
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
