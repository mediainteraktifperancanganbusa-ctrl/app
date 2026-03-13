<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Quiz;
use App\Models\YouTubeVideo;
use App\Models\Path;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'youtube_id',
        'youtube_url',
        'quiz_id',
    ];

    public function quiz()
    {
        return $this->belongsTo(Quiz::class);
    }

    public function youtubeVideo()
    {
        return $this->belongsTo(YouTubeVideo::class, 'youtube_id');
    }

    public function paths()
    {
        return $this->belongsToMany(Path::class, 'path_course')
            ->withPivot('order')
            ->orderBy('path_course.order');
    }

    public function progress()
    {
        return $this->hasOne(UserProgress::class)
                    ->where('user_id', auth()->id());
    }

}
