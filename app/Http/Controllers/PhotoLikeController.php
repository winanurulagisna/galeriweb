<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Photo;
use App\Models\PhotoLike;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Auth;

class PhotoLikeController extends Controller
{
    public function toggle(Photo $photo, Request $request)
    {
        try {
            $user = Auth::user();
            $sessionId = $request->session()->getId();
            $ip = $request->ip();
            $ua = $request->userAgent();

            // Cari like yang sudah ada
            $query = PhotoLike::where('photo_id', $photo->id);

            if ($user) {
                // Jika user login, cari berdasarkan user_id
                $query->where('user_id', $user->id);
            } else {
                // Jika guest, cari berdasarkan session_id
                $query->where('session_id', $sessionId);
            }

            $existing = $query->first();
            
            // Mulai database transaction
            \DB::beginTransaction();

            if ($existing) {
                // Hapus like yang ada
                $existing->delete();
                $liked = false;
            } else {
                // Buat like baru
                PhotoLike::create([
                    'photo_id' => $photo->id,
                    'user_id' => $user ? $user->id : null,
                    'session_id' => $sessionId,
                    'ip' => $ip,
                    'user_agent' => $ua,
                ]);
                $liked = true;
            }

            // Hitung total like untuk foto ini
            $count = PhotoLike::where('photo_id', $photo->id)->count();
            
            // Commit transaction
            \DB::commit();

            return response()->json([
                'success' => true,
                'liked' => $liked,
                'count' => $count,
                'photo_id' => $photo->id,
            ]);
            
        } catch (\Exception $e) {
            // Rollback transaction jika terjadi error
            \DB::rollBack();
            \Log::error('Like error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat memproses like',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
