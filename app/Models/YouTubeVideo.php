<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Course;

class YouTubeVideo extends Model
{
    use HasFactory;

    protected $table = 'youtube_videos';

    protected $fillable = [
        'title',
        'youtube_id',
        'description',
        'duration',
        'thumbnail',
        'channel_id',
        'channel_title',
        'category_id',
        'view_count',
        'like_count',
        'dislike_count',
        'comment_count',
        'tags',
        'published_at',
        'is_used',
    ];

    public function course()
    {
        return $this->hasOne(Course::class, 'youtube_id');
    }
}
