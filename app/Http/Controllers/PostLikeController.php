<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\PostLike;
use Illuminate\Http\Request;

class PostLikeController extends Controller
{
    public function toggle(Request $request, Post $post)
    {
        $sessionId = session()->getId();
        $userId = auth()->id();
        
        // Find existing like (using photo_id column)
        $like = PostLike::where('photo_id', $post->id)
            ->where('session_id', $sessionId)
            ->first();

        if ($like) {
            // Unlike
            $like->delete();
            $liked = false;
        } else {
            // Like (using photo_id column to store post_id)
            PostLike::create([
                'photo_id' => $post->id,
                'user_id' => $userId,
                'session_id' => $sessionId,
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
            $liked = true;
        }

        // Get total likes count
        $totalLikes = PostLike::where('photo_id', $post->id)->count();

        // Check if request is AJAX
        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'liked' => $liked,
                'total_likes' => $totalLikes,
            ]);
        }

        // Redirect back for regular form submission
        return redirect()->back();
    }

    public function count(Post $post)
    {
        $totalLikes = PostLike::where('photo_id', $post->id)->count();
        $sessionId = session()->getId();
        $isLiked = PostLike::where('photo_id', $post->id)
            ->where('session_id', $sessionId)
            ->exists();

        return response()->json([
            'total_likes' => $totalLikes,
            'is_liked' => $isLiked,
        ]);
    }
}
