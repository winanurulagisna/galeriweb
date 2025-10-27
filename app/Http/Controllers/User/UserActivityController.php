<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Photo;
use App\Models\PhotoLike;
use App\Models\PhotoDownload;
use App\Models\PhotoComment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class UserActivityController extends Controller
{
    /**
     * Show user's comments
     */
    public function comments()
    {
        $user = Auth::user();
        
        // Get user's comments
        $comments = DB::table('photo_comments')
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
        // Get user's like and download counts
        $likeCount = PhotoLike::where('user_id', $user->id)->count();
        $downloadCount = PhotoDownload::where('user_id', $user->id)->count();
        
        return view('user.comments', compact('comments', 'likeCount', 'downloadCount'));
    }

    /**
     * Show user's downloads
     */
    public function downloads()
    {
        $user = Auth::user();
        
        // Get user's downloads
        $downloads = DB::table('photo_downloads')
            ->where('user_id', $user->id)
            ->join('foto', 'photo_downloads.photo_id', '=', 'foto.id')
            ->select('photo_downloads.*', 'foto.judul as photo_title', 'foto.file as photo_file')
            ->orderBy('photo_downloads.created_at', 'desc')
            ->paginate(10);
        
        // Get user's like and comment counts
        $likeCount = PhotoLike::where('user_id', $user->id)->count();
        $commentCount = DB::table('photo_comments')
            ->where('user_id', $user->id)
            ->count();
        
        return view('user.downloads', compact('downloads', 'likeCount', 'commentCount'));
    }

    /**
     * Get user's liked photos
     */
    public function getLikedPhotos(Request $request)
    {
        $user = Auth::user();
        $page = $request->get('page', 1);
        $perPage = 12;
        
        $likedPhotos = PhotoLike::where('user_id', $user->id)
            ->with(['photo' => function($q) {
                $q->with('gallery');
            }])
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
        
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'photos' => $likedPhotos->items(),
                'hasMore' => $likedPhotos->hasMorePages()
            ]);
        }
        
        return $likedPhotos;
    }

    /**
     * Get user's commented photos
     */
    public function getCommentedPhotos(Request $request)
    {
        $user = Auth::user();
        $page = $request->get('page', 1);
        $perPage = 12;
        
        // Get from database
        $dbComments = PhotoComment::where('user_id', $user->id)
            ->where('status', 'approved')
            ->with(['photo' => function($q) {
                $q->with('gallery');
            }])
            ->orderBy('created_at', 'desc')
            ->get()
            ->unique('photo_id');
        
        // Get from JSON file
        $jsonPhotos = collect();
        try {
            $path = storage_path('app/komentar_temp.json');
            if (File::exists($path)) {
                $raw = File::get($path);
                $comments = json_decode($raw, true) ?: [];
                
                $userComments = collect($comments)->filter(function($comment) use ($user) {
                    return isset($comment['user_id']) && 
                           $comment['user_id'] == $user->id && 
                           ($comment['status'] ?? '') === 'Disetujui';
                });
                
                $photoIds = $userComments->pluck('photo_id')->unique();
                $jsonPhotos = Photo::whereIn('id', $photoIds)->with('gallery')->get();
            }
        } catch (\Exception $e) {
            // Ignore errors
        }
        
        // Combine and paginate
        $allPhotos = $dbComments->merge($jsonPhotos)->unique('id')->values();
        
        if ($request->ajax()) {
            $offset = ($page - 1) * $perPage;
            $photos = $allPhotos->slice($offset, $perPage);
            
            return response()->json([
                'success' => true,
                'photos' => $photos->values(),
                'hasMore' => $allPhotos->count() > ($offset + $perPage)
            ]);
        }
        
        return $allPhotos;
    }

    /**
     * Get user's downloaded photos
     */
    public function getDownloadedPhotos(Request $request)
    {
        $user = Auth::user();
        $page = $request->get('page', 1);
        $perPage = 12;
        
        $downloadedPhotos = PhotoDownload::where('user_id', $user->id)
            ->with(['photo' => function($q) {
                $q->with('gallery');
            }])
            ->orderBy('created_at', 'desc')
            ->get()
            ->unique('photo_id')
            ->values();
        
        if ($request->ajax()) {
            $offset = ($page - 1) * $perPage;
            $photos = $downloadedPhotos->slice($offset, $perPage);
            
            return response()->json([
                'success' => true,
                'photos' => $photos->values(),
                'hasMore' => $downloadedPhotos->count() > ($offset + $perPage)
            ]);
        }
        
        return $downloadedPhotos;
    }
}
