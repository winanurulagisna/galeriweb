<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PhotoLike extends Model
{
    use HasFactory;

    protected $table = 'photo_likes';

    protected $fillable = [
        'photo_id',
        'user_id',
        'session_id',
        'ip',
        'user_agent',
    ];

    public function photo()
    {
        return $this->belongsTo(Photo::class);
    }
}
