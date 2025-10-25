<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Photo;
use App\Models\PhotoLike;
use App\Models\PhotoDownload;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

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
}
