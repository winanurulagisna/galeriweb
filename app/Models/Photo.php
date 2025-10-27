<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Photo extends Model
{
    use HasFactory;

    protected $table = 'foto';

    protected $fillable = [
        'galery_id',
        'file',
        'judul',
        'related_type',
        'related_id',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function gallery()
    {
        return $this->belongsTo(Gallery::class, 'galery_id');
    }

    public function likes()
    {
        return $this->hasMany(PhotoLike::class, 'photo_id');
    }

    public function comments()
    {
        return $this->hasMany(PhotoComment::class, 'photo_id');
    }

    public function downloads()
    {
        return $this->hasMany(PhotoDownload::class, 'photo_id');
    }
}


